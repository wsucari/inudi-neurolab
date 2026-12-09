<?php
namespace Tests\Feature\Neurolab;

use App\Models\User;
use App\Services\Neurolab\AutoevaluationQuestions;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Tests\TestCase;

class IntegrityTest extends TestCase
{
    use RefreshDatabase;

    private function payload(): array
    {
        $quiz=AutoevaluationQuestions::definition('neurona-intro');
        return ['module'=>'neurona-intro','submission_id'=>(string)Str::uuid(),'quiz_version'=>$quiz['version'],'answers'=>$quiz['answers']];
    }

    public function test_client_scores_are_rejected_and_answers_are_scored_on_server(): void
    {
        $this->actingAs(User::factory()->create(['role'=>'student','status'=>'active']));
        $this->postJson('/student/autoevaluaciones',['module'=>'neurona-intro','score'=>500,'max_score'=>500])->assertUnprocessable();
        $payload=$this->payload();$payload['answers']['q1']='b';
        $this->postJson('/student/autoevaluaciones',$payload)->assertCreated()->assertJsonPath('score',2)->assertJsonPath('max_score',3);
        $row=DB::table('autoevaluation_results')->first();
        $this->get(route('autoevaluations.verify',$row->verification_code))->assertOk()->assertViewHas('valid',true);
    }

    public function test_retries_are_idempotent_and_changed_replays_are_rejected(): void
    {
        $this->actingAs(User::factory()->create(['role'=>'student','status'=>'active']));
        $payload=$this->payload();
        $first=$this->postJson('/student/autoevaluaciones',$payload)->assertCreated()->json('code');
        $this->postJson('/student/autoevaluaciones',$payload)->assertCreated()->assertJsonPath('code',$first);
        $this->assertDatabaseCount('autoevaluation_results',1);
        $payload['answers']['q1']='b';
        $this->postJson('/student/autoevaluaciones',$payload)->assertConflict();
    }

    public function test_incomplete_and_outdated_quizzes_cannot_create_evidence(): void
    {
        $this->actingAs(User::factory()->create(['role'=>'student','status'=>'active']));
        $payload=$this->payload();unset($payload['answers']['q2']);
        $this->postJson('/student/autoevaluaciones',$payload)->assertUnprocessable();
        $payload=$this->payload();$payload['quiz_version']=str_repeat('0',64);
        $this->postJson('/student/autoevaluaciones',$payload)->assertConflict();
        $this->assertDatabaseCount('autoevaluation_results',0);
    }

    public function test_non_students_cannot_register_results(): void
    {
        $this->actingAs(User::factory()->create(['role'=>'teacher','status'=>'active']));
        $this->postJson('/student/autoevaluaciones',$this->payload())->assertForbidden();
    }

    public function test_withdrawn_expired_or_inactive_assignments_cannot_receive_evidence(): void
    {
        $teacher=User::factory()->create(['role'=>'teacher','status'=>'active']);
        $student=User::factory()->create(['role'=>'student','status'=>'active']);
        $institution=DB::table('institutions')->insertGetId(['name'=>'Prueba']);
        $faculty=DB::table('faculties')->insertGetId(['institution_id'=>$institution,'name'=>'Prueba']);
        $program=DB::table('academic_programs')->insertGetId(['faculty_id'=>$faculty,'name'=>'Prueba']);
        $period=DB::table('academic_periods')->insertGetId(['name'=>'Prueba']);
        $classroom=DB::table('classrooms')->insertGetId(['teacher_id'=>$teacher->id,'academic_program_id'=>$program,'academic_period_id'=>$period,'name'=>'Prueba','section'=>'A','active'=>true]);
        DB::table('enrollments')->insert(['classroom_id'=>$classroom,'student_id'=>$student->id]);
        $assignment=DB::table('lab_assignments')->insertGetId(['classroom_id'=>$classroom,'lab_slug'=>'neurona-intro','title'=>'Prueba','status'=>'withdrawn','starts_at'=>now()->subDays(2),'due_at'=>now()->addDay(),'max_attempts'=>1,'max_score'=>20]);
        $attempt=DB::table('lab_attempts')->insertGetId(['lab_assignment_id'=>$assignment,'student_id'=>$student->id,'attempt_number'=>1,'status'=>'started','started_at'=>now()]);
        $this->actingAs($student);
        $payload=$this->payload();$payload['lab_attempt_id']=$attempt;
        $this->postJson('/student/autoevaluaciones',$payload)->assertUnprocessable();
        DB::table('lab_assignments')->where('id',$assignment)->update(['status'=>'published','due_at'=>now()->subDay()]);
        $this->postJson('/student/autoevaluaciones',$payload)->assertUnprocessable();
        DB::table('lab_assignments')->where('id',$assignment)->update(['due_at'=>now()->addDay()]);
        DB::table('classrooms')->where('id',$classroom)->update(['active'=>false]);
        $this->postJson('/student/autoevaluaciones',$payload)->assertUnprocessable();
        $this->assertDatabaseCount('autoevaluation_results',0);
        unset($payload['lab_attempt_id']);
        $this->postJson('/student/autoevaluaciones',$payload)->assertCreated();
        $this->assertNull(DB::table('autoevaluation_results')->first()->lab_attempt_id);
    }

    public function test_tampered_evidence_is_not_valid_or_downloadable(): void
    {
        $this->actingAs(User::factory()->create(['role'=>'student','status'=>'active']));
        $this->postJson('/student/autoevaluaciones',$this->payload())->assertCreated();
        $row=DB::table('autoevaluation_results')->first();
        DB::table('autoevaluation_results')->where('id',$row->id)->update(['score'=>0]);
        $this->get(route('autoevaluations.verify',$row->verification_code))->assertOk()->assertViewHas('valid',false);
        $this->get(route('student.autoevaluations.pdf',$row->id))->assertConflict();
        $event=DB::table('neurolab_audit_events')->where('route_name','student.autoevaluations.store')->first();
        $this->assertSame(['autoevaluation'=>$row->id],json_decode($event->resource_refs,true));
    }

    public function test_valid_pdf_downloads_are_private_and_unavailable_to_other_students(): void
    {
        $student=User::factory()->create(['role'=>'student','status'=>'active','document_number'=>'PRIVADO-123']);
        $this->actingAs($student)->postJson('/student/autoevaluaciones',$this->payload())->assertCreated();
        $row=DB::table('autoevaluation_results')->first();
        $pdf=$this->get(route('student.autoevaluations.pdf',$row->id))->assertOk()->assertHeader('Content-Type','application/pdf');
        $this->assertStringStartsWith('%PDF-',$pdf->getContent());
        $this->actingAs(User::factory()->create(['role'=>'student','status'=>'active']))
            ->get(route('student.autoevaluations.pdf',$row->id))->assertNotFound();
        $this->get(route('autoevaluations.verify',$row->verification_code))->assertOk()
            ->assertDontSee($student->email)->assertDontSee($student->document_number)->assertViewHas('valid',true);
    }
}
