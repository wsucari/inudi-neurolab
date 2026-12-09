<?php
namespace Tests\Feature\Neurolab;

use App\Models\User;
use App\Models\LabAssignment;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

// Ejecutar exclusivamente sobre SQLite en memoria.
class AssignmentTest extends TestCase {
    use RefreshDatabase;
    private function fixture(): array {
        $teacher = User::factory()->create(['role'=>'teacher','status'=>'active']);
        $other = User::factory()->create(['role'=>'teacher','status'=>'active']);
        $student = User::factory()->create(['role'=>'student','status'=>'active']);
        $outsider = User::factory()->create(['role'=>'student','status'=>'active']);
        $institution = DB::table('institutions')->insertGetId(['name'=>'Institución de prueba']);
        $faculty = DB::table('faculties')->insertGetId(['institution_id'=>$institution,'name'=>'Facultad']);
        $program = DB::table('academic_programs')->insertGetId(['faculty_id'=>$faculty,'name'=>'Programa']);
        $period = DB::table('academic_periods')->insertGetId(['name'=>'Prueba']);
        $classroom = DB::table('classrooms')->insertGetId(['teacher_id'=>$teacher->id,'academic_program_id'=>$program,'academic_period_id'=>$period,'name'=>'Aula prueba','section'=>'A','active'=>true]);
        DB::table('enrollments')->insert(['classroom_id'=>$classroom,'student_id'=>$student->id]);
        $payload = ['classroom_id'=>$classroom,'lab_slug'=>'neurona-intro','title'=>'Actividad de prueba','starts_at'=>now()->subHour()->format('Y-m-d\TH:i'),'due_at'=>now()->addDay()->format('Y-m-d\TH:i'),'max_attempts'=>3,'max_score'=>20];
        return [$teacher,$other,$student,$outsider,$payload];
    }
    public function test_teacher_publication_and_student_access(): void {
        [$teacher,$other,$student,$outsider,$payload] = $this->fixture();
        $this->actingAs($teacher)->post(route('teacher.assignments.store'),$payload)->assertRedirect(route('teacher.assignments.index'));
        $id = LabAssignment::firstOrFail()->id;
        $this->actingAs($student)->get(route('student.assignments.index'))->assertOk()->assertSee('Actividad de prueba');
        $this->get(route('student.assignments.launch',$id))->assertRedirect(route('labs.show','neurona-intro'));
        $this->actingAs($outsider)->get(route('student.assignments.launch',$id))->assertNotFound();
    }
    public function test_foreign_teacher_cannot_create_or_withdraw(): void {
        [$teacher,$other,$student,$outsider,$payload] = $this->fixture();
        $this->actingAs($other)->post(route('teacher.assignments.store'),$payload)->assertNotFound();
        $item = LabAssignment::create($payload+['status'=>'published']);
        $this->patch(route('teacher.assignments.withdraw',$item->id))->assertNotFound();
        $this->actingAs($student)->get(route('teacher.assignments.index'))->assertForbidden();
    }
    public function test_dates_and_withdrawal(): void {
        [$teacher,$other,$student,$outsider,$payload] = $this->fixture();
        $payload['starts_at'] = now()->addHours(2)->format('Y-m-d\TH:i');
        $item = LabAssignment::create($payload+['status'=>'published']);
        $this->actingAs($student)->get(route('student.assignments.launch',$item->id))->assertForbidden();
        $this->actingAs($teacher)->patch(route('teacher.assignments.withdraw',$item->id))->assertRedirect();
        $this->actingAs($student)->get(route('student.assignments.launch',$item->id))->assertNotFound();
    }
}
