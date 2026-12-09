<?php

namespace Tests\Feature\Neurolab;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Password;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class ModuleWorkflowTest extends TestCase
{
    use RefreshDatabase;

    private function classroom(): array
    {
        $admin = User::factory()->create(['role' => 'admin', 'status' => 'active']);
        $this->actingAs($admin)->post(route('admin.academic.store'), ['institution' => 'Institución ficticia', 'faculty' => 'Educación', 'program' => 'Neuroeducación', 'period' => '2026-II'])->assertRedirect();
        $teacher = User::factory()->create(['role' => 'teacher', 'status' => 'active', 'institution_id' => DB::table('institutions')->value('id')]);
        $this->actingAs($teacher)->post(route('teacher.classrooms.store'), ['academic_program_id' => DB::table('academic_programs')->value('id'), 'academic_period_id' => DB::table('academic_periods')->value('id'), 'name' => 'Aula de regresión', 'section' => 'A'])->assertRedirect();
        $classroom = DB::table('classrooms')->first();
        $student = User::factory()->create(['role' => 'student', 'status' => 'active']);
        DB::table('enrollments')->insert(['classroom_id' => $classroom->id, 'student_id' => $student->id]);

        return [$teacher, $student, $classroom];
    }

    public function test_practices_exams_manual_grading_and_reports_work_as_one_flow(): void
    {
        [$teacher,$student,$classroom] = $this->classroom();
        $this->post(route('teacher.assignments.store'), ['classroom_id' => $classroom->id, 'lab_slug' => 'neurona-intro', 'title' => 'Práctica de regresión', 'starts_at' => now()->subHour()->format('Y-m-d\TH:i'), 'due_at' => now()->addDay()->format('Y-m-d\TH:i'), 'max_attempts' => 2, 'max_score' => 20])->assertRedirect();
        $assignment = DB::table('lab_assignments')->value('id');
        $this->actingAs($student)->post(route('student.attempts.start', $assignment))->assertRedirect();
        $practice = DB::table('lab_attempts')->value('id');
        $this->post(route('student.attempts.submit', $practice), ['report' => 'Informe <script>alert(1)</script>', 'csv' => "tiempo;resultado\n100;correcto"])->assertRedirect();
        $this->actingAs($teacher)->get(route('teacher.attempts.show', $practice))->assertOk()
            ->assertSee('Informe &lt;script&gt;alert(1)&lt;/script&gt;', false)->assertDontSee('<script>alert(1)</script>', false);

        $base = ['lab_slug' => 'neurona-intro', 'difficulty' => 'basic', 'feedback' => 'Comentario docente'];
        $this->post(route('teacher.questions.store'), $base + ['type' => 'single', 'prompt' => 'Seleccione la dendrita', 'points' => 2, 'answer_schema' => json_encode(['options' => ['Dendrita', 'Axón'], 'correct' => [0]])])->assertRedirect();
        $this->post(route('teacher.questions.store'), $base + ['type' => 'open', 'prompt' => 'Explique la plasticidad', 'points' => 3, 'answer_schema' => json_encode(['rubric' => 'Precisión y explicación'])])->assertRedirect();
        $this->post(route('teacher.exams.store'), ['classroom_id' => $classroom->id, 'lab_slug' => 'neurona-intro', 'title' => 'Evaluación de regresión', 'starts_at' => now()->subHour()->format('Y-m-d\TH:i'), 'due_at' => now()->addDay()->format('Y-m-d\TH:i'), 'minutes' => 30, 'max_attempts' => 1, 'basic' => 2, 'medium' => 0, 'advanced' => 0])->assertRedirect();
        $exam = DB::table('lab_exams')->value('id');
        $this->actingAs($student)->post(route('student.exams.start', $exam))->assertRedirect();
        $attempt = DB::table('lab_exam_attempts')->first();
        $snapshot = json_decode($attempt->snapshot, true);
        $answers = [];
        $manual = [];
        foreach ($snapshot as $i => $item) {
            if ($item['type'] === 'open') {
                $answers[$i] = 'Explicación de prueba';
                $manual[$i] = 3;
            } else {
                $answers[$i] = [array_search('0', $item['map'], true)];
            }
        }
        $this->putJson(route('student.exams.save', $attempt->id), ['revision' => 0, 'answer' => $answers])->assertOk();
        $this->get(route('student.exams.show', $attempt->id))->assertOk()->assertDontSee('"correct"', false)->assertDontSee('Precisión y explicación');
        $this->postJson(route('student.exams.submit', $attempt->id), ['answer' => $answers])->assertOk();
        $this->assertDatabaseHas('lab_exam_attempts', ['id' => $attempt->id, 'status' => 'pending_review', 'auto_points' => 2]);
        $this->get(route('student.grades.index'))->assertOk()->assertDontSee('20.00 / 20');
        $this->actingAs($teacher)->get(route('teacher.grades.review', $attempt->id))->assertOk();
        $this->post(route('teacher.grades.publish', $attempt->id), ['manual' => $manual, 'feedback' => 'Publicación de prueba', 'confirm' => '1'])->assertRedirect();
        $this->postJson(route('teacher.grades.publish', $attempt->id), ['manual' => $manual, 'confirm' => '1'])->assertConflict();
        $this->assertDatabaseHas('lab_exam_grades', ['lab_exam_attempt_id' => $attempt->id, 'total_points' => 5, 'max_points' => 5, 'grade' => 20]);
        $csv = $this->get(route('teacher.reports.academic.export', ['classroom_id' => $classroom->id]))->assertOk()->streamedContent();
        $this->assertStringContainsString($student->name, $csv);
        $this->get(route('teacher.analytics.index', ['classroom_id' => $classroom->id]))->assertOk();
        $this->actingAs($student)->get(route('student.grades.index'))->assertOk()->assertSee('20.00 / 20');
        $this->get(route('student.reports.index'))->assertOk()->assertSee('Evaluación de regresión');

        $outsider = User::factory()->create(['role' => 'teacher', 'status' => 'active']);
        $this->actingAs($outsider)->get(route('teacher.grades.review', $attempt->id))->assertNotFound();
        $this->get(route('teacher.exams.results', $exam))->assertNotFound();
        $this->get(route('teacher.attempts.show', $practice))->assertNotFound();
        $this->get(route('teacher.reports.academic.export', ['classroom_id' => $classroom->id]))->assertNotFound();
        $this->get(route('teacher.questions.edit', DB::table('lab_questions')->value('id')))->assertNotFound();
    }

    public function test_research_measurements_statistics_exports_and_withdrawal_respect_ownership(): void
    {
        $teacher = User::factory()->create(['role' => 'teacher', 'status' => 'active']);
        $this->actingAs($teacher)->post(route('teacher.research.store'), ['title' => 'Protocolo de regresión', 'design' => 'preexperimental', 'objective' => 'Comprobar el flujo', 'outcome' => 'Puntaje', 'unit' => 'puntos', 'procedure' => 'Mediciones con datos ficticios'])->assertRedirect();
        $id = DB::table('research_protocols')->value('id');
        $this->post(route('teacher.research.group', $id), ['name' => 'Grupo de prueba'])->assertRedirect();
        $group = DB::table('research_groups')->value('id');
        $this->post(route('teacher.research.activate', $id), ['ethics_reference' => 'Referencia ficticia de prueba', 'consent_version' => 'v1', 'ethics_confirm' => '1', 'adults_only' => '1'])->assertRedirect();
        $participants = [];
        foreach ([[10, 15], [14, 18]] as [$pre,$post]) {
            $this->post(route('teacher.research.participant', $id), ['group_id' => $group, 'consent_date' => now()->toDateString(), 'consent_confirm' => '1', 'adult_confirm' => '1'])->assertRedirect();
            $person = DB::table('research_participants')->latest('id')->first();
            $participants[] = $person;
            foreach (['pre' => $pre, 'post' => $post] as $phase => $value) {
                $this->post(route('teacher.research.measure', [$id, $person->id]), ['phase' => $phase, 'value' => $value, 'observed_on' => now()->toDateString()])->assertRedirect();
            }
        }
        $this->get(route('teacher.research.show', $id))->assertOk();
        $this->get(route('teacher.research-stats.show', $id))->assertOk()->assertSee('4.5000');
        $this->get(route('teacher.reports.scientific.show', $id))->assertOk();
        $csv = $this->get(route('teacher.research-stats.export', $id))->assertOk()->streamedContent();
        $this->assertStringContainsString($participants[0]->code, $csv);
        $this->assertStringNotContainsString($teacher->email, $csv);
        $other = User::factory()->create(['role' => 'teacher', 'status' => 'active']);
        $this->actingAs($other)->get(route('teacher.research.show', $id))->assertNotFound();
        $this->get(route('teacher.research-stats.export', $id))->assertNotFound();
        $this->postJson(route('teacher.research.measure', [$id, $participants[0]->id]), ['phase' => 'pre', 'value' => 999, 'observed_on' => now()->toDateString()])->assertNotFound();
        $this->actingAs($teacher)->post(route('teacher.research.withdraw', [$id, $participants[0]->id]), ['confirm' => '1'])->assertRedirect();
        $csv = $this->get(route('teacher.research-stats.export', $id))->assertOk()->streamedContent();
        $this->assertStringNotContainsString($participants[0]->code, $csv);
        $this->assertStringContainsString($participants[1]->code, $csv);
        $this->post(route('teacher.research.close', $id), ['confirm' => '1'])->assertRedirect();
        $this->postJson(route('teacher.research.participant', $id), ['group_id' => $group, 'consent_date' => now()->toDateString(), 'consent_confirm' => '1', 'adult_confirm' => '1'])->assertConflict();
        $this->assertDatabaseCount('research_measurements', 4);
    }

    public function test_classroom_array_parameters_are_rejected_before_unique_queries(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'teacher', 'status' => 'active']))
            ->postJson(route('teacher.classrooms.store'), ['name' => 'Aula malformada', 'academic_program_id' => [1], 'academic_period_id' => [1], 'section' => ['A']])
            ->assertUnprocessable()->assertJsonValidationErrors(['academic_program_id', 'academic_period_id', 'section']);
        $this->assertDatabaseCount('classrooms', 0);
    }

    public static function disabledAccounts(): array
    {
        return [['teacher', 'suspended'], ['teacher', 'pending'], ['teacher', 'observed'], ['teacher', 'rejected'], ['student', 'suspended']];
    }

    #[DataProvider('disabledAccounts')]
    public function test_disabling_an_account_revokes_sessions_remember_tokens_and_password_reset_links(string $role, string $status): void
    {
        $user = User::factory()->create(['role' => $role, 'status' => 'active', 'remember_token' => 'token-anterior']);
        $token = Password::createToken($user);
        DB::table('sessions')->insert(['id' => str_repeat('t', 40), 'user_id' => $user->id, 'payload' => 'fixture', 'last_activity' => time()]);
        $this->actingAs(User::factory()->create(['role' => 'admin', 'status' => 'active']))
            ->patch(route($role === 'teacher' ? 'admin.teachers.status' : 'admin.students.status', $user), ['status' => $status])->assertRedirect();
        $this->assertDatabaseMissing('sessions', ['user_id' => $user->id]);
        $this->assertNull($user->fresh()->remember_token);
        $this->assertFalse(Password::tokenExists($user,$token));
        $this->actingAs($user->fresh())->get(route($role.'.dashboard'))->assertRedirect(route('login'));
    }
}
