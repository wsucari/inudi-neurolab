<?php
namespace Tests\Feature\Neurolab;

use App\Models\User;
use App\Services\Neurolab\AutoevaluationQuestions;
use App\Services\Neurolab\LabCatalog;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RenderTest extends TestCase
{
    use RefreshDatabase;

    public function test_every_published_lab_renders_with_the_compiled_assets(): void
    {
        $this->actingAs(User::factory()->create(['role'=>'teacher','status'=>'active']));
        foreach(config('neurolab_labs.labs') as $slug=>$lab)if($lab['published']){
            $this->get(LabCatalog::url($slug))->assertOk()->assertSee('workspace.css')->assertSee('Revisión científica');
        }
    }

    public function test_every_quiz_has_a_server_scoring_contract(): void
    {
        $count=0;
        foreach(config('neurolab_labs.labs') as $slug=>$lab){
            $quiz=AutoevaluationQuestions::definition($slug);if(!$quiz)continue;
            $scored=AutoevaluationQuestions::score($slug,$quiz['version'],$quiz['answers']);
            $this->assertSame(count($quiz['answers']),$scored['score'],$slug);
            $this->assertNotEmpty(AutoevaluationQuestions::contract($slug)['fields']);$count++;
        }
        $this->assertGreaterThan(30,$count);
    }

    public function test_role_dashboards_and_student_classrooms_are_live_pages(): void
    {
        foreach(['teacher','student'] as $role){
            $this->actingAs(User::factory()->create(['role'=>$role,'status'=>'active']));
            $this->get(route($role.'.dashboard'))->assertOk()->assertDontSee('Modulo en desarrollo')->assertSee('nl-dashboard-link');
        }
        $this->get(route('student.classrooms.index'))->assertOk();
        $this->get(route('student.reports.index'))->assertOk()->assertSee('Filtrar historial');
    }
}
