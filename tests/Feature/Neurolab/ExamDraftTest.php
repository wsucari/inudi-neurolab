<?php
namespace Tests\Feature\Neurolab;

use App\Models\User;
use App\Services\Neurolab\ExamAttempts;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ExamDraftTest extends TestCase
{
    use RefreshDatabase;

    private function fixture(): array
    {
        $teacher=User::factory()->create(['role'=>'teacher','status'=>'active']);
        $student=User::factory()->create(['role'=>'student','status'=>'active']);
        $i=DB::table('institutions')->insertGetId(['name'=>'Prueba']);
        $f=DB::table('faculties')->insertGetId(['name'=>'Prueba','institution_id'=>$i]);
        $p=DB::table('academic_programs')->insertGetId(['name'=>'Prueba','faculty_id'=>$f]);
        $period=DB::table('academic_periods')->insertGetId(['name'=>'Prueba']);
        $class=DB::table('classrooms')->insertGetId(['teacher_id'=>$teacher->id,'academic_program_id'=>$p,'academic_period_id'=>$period,'name'=>'Prueba','section'=>'A','active'=>true]);
        DB::table('enrollments')->insert(['classroom_id'=>$class,'student_id'=>$student->id]);
        $exam=DB::table('lab_exams')->insertGetId(['teacher_id'=>$teacher->id,'classroom_id'=>$class,'title'=>'Prueba','lab_slug'=>'neurona-intro','starts_at'=>now()->subHour(),'due_at'=>now()->addHour(),'minutes'=>30,'max_attempts'=>1,'pool'=>'[]','distribution'=>'{}','status'=>'published']);
        $snapshot=[['prompt'=>'Seleccione A','type'=>'single','points'=>2,'schema'=>['options'=>['A','B'],'correct'=>[0]],'map'=>['first'=>'0','second'=>'1'],'options'=>[['token'=>'first','label'=>'A'],['token'=>'second','label'=>'B']]],['prompt'=>'Explique','type'=>'open','points'=>3,'schema'=>[],'options'=>[],'map'=>[]]];
        $attempt=DB::table('lab_exam_attempts')->insertGetId(['lab_exam_id'=>$exam,'student_id'=>$student->id,'attempt_number'=>1,'status'=>'in_progress','deadline'=>now()->addMinutes(10),'snapshot'=>json_encode($snapshot),'max_points'=>5]);
        return [$student,$attempt,$class];
    }

    public function test_drafts_survive_reload_and_conflicting_updates_are_rejected(): void
    {
        [$student,$id]=$this->fixture();$this->actingAs($student);
        $url=route('student.exams.save',$id);
        $this->putJson($url,['revision'=>0,'answer'=>[['first'],'Mi explicación']])->assertOk()->assertJsonPath('revision',1);
        $this->get(route('student.exams.show',$id))->assertOk()->assertSee('Mi explicación')->assertSee('checked',false);
        $this->putJson($url,['revision'=>0,'answer'=>[['second']]])->assertConflict();
        $this->assertSame('Mi explicación',json_decode(DB::table('lab_exam_attempts')->find($id)->draft_answers,true)[1]);
    }

    public function test_expiration_submits_only_the_saved_draft_and_preserves_open_review(): void
    {
        [$student,$id]=$this->fixture();
        ExamAttempts::save($id,$student->id,0,[['first'],'Explicación guardada']);
        $this->travel(11)->minutes();
        $row=ExamAttempts::finish($id,$student->id,[['second'],'Respuesta tardía']);
        $this->assertSame('pending_review',$row->status);
        $this->assertSame(2,$row->auto_points);
        $this->assertSame('Explicación guardada',json_decode($row->answers,true)[1]);
        $this->assertEquals($row,ExamAttempts::finish($id,$student->id,[]));
    }

    public function test_other_students_cannot_read_or_overwrite_an_attempt(): void
    {
        [$student,$id]=$this->fixture();
        $this->actingAs(User::factory()->create(['role'=>'student','status'=>'active']));
        $this->get(route('student.exams.show',$id))->assertNotFound();
        $this->putJson(route('student.exams.save',$id),['revision'=>0,'answer'=>[]])->assertNotFound();
    }

    public function test_unknown_option_tokens_are_rejected(): void
    {
        [$student,$id]=$this->fixture();$this->actingAs($student);
        $this->putJson(route('student.exams.save',$id),['revision'=>0,'answer'=>[['fabricated']]])->assertUnprocessable();
    }

    public function test_scheduler_command_finishes_expired_attempts_once(): void
    {
        [$student,$id]=$this->fixture();
        ExamAttempts::save($id,$student->id,0,[['first'],'Explicación guardada']);
        $this->travel(11)->minutes();
        $this->artisan('neurolab:finalize-exams')->expectsOutput('Intentos procesados: 1')->assertSuccessful();
        $this->assertDatabaseHas('lab_exam_attempts',['id'=>$id,'status'=>'pending_review','auto_points'=>2]);
        $this->artisan('neurolab:finalize-exams')->expectsOutput('Intentos procesados: 0')->assertSuccessful();
    }
}
