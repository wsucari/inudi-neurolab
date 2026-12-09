<?php
namespace Tests\Feature\Neurolab;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Ejecutar solo sobre SQLite en memoria, nunca contra los datos de trabajo. */
class LibraryTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_library(): void
    {
        $this->get('/laboratorios')->assertRedirect(route('login'));
    }

    public function test_active_roles_can_access_library(): void
    {
        foreach (['admin','teacher','student'] as $role) {
            $user = User::factory()->create(['role'=>$role,'status'=>'active']);
            $this->actingAs($user)->get('/laboratorios')->assertOk()->assertSee('Biblioteca científica');
        }
    }

    public function test_pending_user_cannot_access_library(): void
    {
        $user = User::factory()->create(['role'=>'student','status'=>'pending']);
        $this->actingAs($user)->get('/laboratorios')->assertRedirect(route('login'));
    }

    public function test_only_published_activity_is_accessible(): void
    {
        $user = User::factory()->create(['role'=>'student','status'=>'active']);
        $this->actingAs($user)->get('/laboratorios/neurona-intro')->assertOk();
        $this->get('/laboratorios/atlas-cerebral')->assertOk();
        $this->get('/laboratorios?availability=available')->assertSee('Introducción a la neurona')->assertSee('Atlas cerebral tridimensional avanzado');
        config(['neurolab_labs.labs.neurona-intro.published'=>false]);
        $this->get('/laboratorios/neurona-intro')->assertNotFound();
    }
}
