<?php
namespace Tests\Feature\Neurolab;

use App\Models\Institution;
use App\Models\User;
use App\Notifications\ResetPasswordNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class AccountFlowsTest extends TestCase
{
    use RefreshDatabase;

    public function test_reset_link_is_single_use_and_request_does_not_disclose_accounts(): void
    {
        Notification::fake();
        $user=User::factory()->create(['role'=>'teacher','status'=>'active','remember_token'=>'previous']);
        $this->post(route('password.email'),['email'=>$user->email])->assertSessionHas('success');
        $this->post(route('password.email'),['email'=>'nonexistent@example.test'])->assertSessionHas('success');
        $token=null;
        Notification::assertSentTo($user,ResetPasswordNotification::class,function($notification)use(&$token){$token=$notification->token;return true;});
        $this->assertNotNull($token);
        $data=['token'=>$token,'email'=>$user->email,'password'=>'NuevaClaveSegura123','password_confirmation'=>'NuevaClaveSegura123'];
        $this->post(route('password.update'),$data)->assertRedirect(route('login'));
        $this->assertTrue(Hash::check($data['password'],$user->fresh()->password));
        $this->assertNotSame('previous',$user->fresh()->remember_token);
        $this->post(route('password.update'),$data)->assertSessionHasErrors('email');
    }

    public function test_registration_uses_the_institution_id(): void
    {
        Notification::fake();
        $institution=Institution::create(['name'=>'Universidad con nombre exacto']);
        $data=['first_names'=>'Docente','last_names'=>'Prueba','document_type'=>'ID','document_number'=>'TEST-001','email'=>'docente@example.test','institution_id'=>$institution->id,'password'=>'ClaveDePrueba123','password_confirmation'=>'ClaveDePrueba123'];
        $this->post(route('register.store'),$data)->assertRedirect(route('verification.notice'));
        $this->assertDatabaseHas('users',['email'=>$data['email'],'institution_id'=>$institution->id,'institution'=>$institution->name,'role'=>'teacher','status'=>'pending']);
        $data['email']='otra@example.test';$data['document_number']='TEST-002';$data['institution_id']=999999;
        $this->post(route('register.store'),$data)->assertSessionHasErrors('institution_id');
    }
}
