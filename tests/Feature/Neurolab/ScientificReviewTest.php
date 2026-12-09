<?php
namespace Tests\Feature\Neurolab;

use App\Models\User;
use App\Services\Neurolab\ScientificReview;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ScientificReviewTest extends TestCase
{
    use RefreshDatabase;

    public function test_documented_review_requires_a_reviewer_and_is_tied_to_content_version(): void
    {
        $this->actingAs(User::factory()->create(['role'=>'admin','status'=>'active']));
        $version=ScientificReview::version('neurona-intro');
        $url=route('admin.scientific-reviews.store','neurona-intro');
        $this->postJson($url,['content_hash'=>$version,'status'=>'reviewed'])->assertUnprocessable();
        $this->post($url,['content_hash'=>$version,'status'=>'pending','reviewer_name'=>'Responsable de prueba'])->assertRedirect();
        $this->assertSame('pending',ScientificReview::state('neurona-intro')['status']);
        $this->post($url,['content_hash'=>$version,'status'=>'reviewed','reviewer_name'=>'Especialista ficticio','credentials'=>'Credencial ficticia para pruebas','references'=>'Fuente ficticia de prueba','notes'=>'Registro sintético, sin aprobación real.','confirm'=>'1'])->assertRedirect();
        $this->assertSame('reviewed',ScientificReview::state('neurona-intro')['status']);
        config(['neurolab_labs.labs.neurona-intro.description'=>'Contenido modificado en esta prueba']);
        $this->assertSame('pending',ScientificReview::state('neurona-intro')['status']);
        $this->postJson($url,['content_hash'=>$version,'status'=>'pending'])->assertConflict();
    }

    public function test_students_and_teachers_cannot_record_scientific_approval(): void
    {
        foreach(['student','teacher'] as $role){
            $this->actingAs(User::factory()->create(['role'=>$role,'status'=>'active']));
            $this->get(route('admin.scientific-reviews.index'))->assertForbidden();
        }
    }
}
