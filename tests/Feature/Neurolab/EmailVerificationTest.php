<?php

namespace Tests\Feature\Neurolab;

use App\Mail\StudentActivationMail;
use App\Models\Institution;
use App\Models\User;
use App\Notifications\ResetPasswordNotification;
use App\Notifications\VerifyEmailNotification;
use Illuminate\Auth\Events\Verified;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\URL;
use Symfony\Component\Mailer\Exception\TransportException;
use Tests\TestCase;

class EmailVerificationTest extends TestCase
{
    use RefreshDatabase;

    private function link(User $user, int $minutes = 60): string
    {
        return URL::temporarySignedRoute('verification.verify', now()->addMinutes($minutes), [
            'id'=>$user->id, 'hash'=>sha1($user->email),
        ]);
    }

    private function registration(): array
    {
        return [
            'first_names'=>'Docente', 'last_names'=>'Prueba', 'document_type'=>'ID',
            'document_number'=>'DOC-001', 'email'=>'docente@example.test',
            'institution_id'=>Institution::create(['name'=>'Universidad de prueba'])->id,
            'password'=>'ClaveDePrueba123', 'password_confirmation'=>'ClaveDePrueba123',
        ];
    }

    public function test_registration_sends_a_signed_link_without_approving_the_teacher(): void
    {
        Notification::fake();
        $this->post(route('register.store'), $this->registration())->assertRedirect(route('verification.notice'));
        $user = User::where('email','docente@example.test')->firstOrFail();
        $this->assertFalse($user->hasVerifiedEmail());
        $link = null;
        Notification::assertSentTo($user, VerifyEmailNotification::class, function ($notification) use ($user, &$link) {
            $link = $notification->toMail($user)->actionUrl;
            return true;
        });
        $this->get($link)->assertRedirect(route('login'))->assertHeader('Referrer-Policy','no-referrer');
        $this->assertTrue($user->fresh()->hasVerifiedEmail());
        $this->assertSame('pending', $user->fresh()->status);
        $this->assertGuest();
        $this->post(route('login.store'), ['login'=>$user->email,'password'=>'ClaveDePrueba123'])->assertSessionHasErrors('login');
    }

    public function test_active_unverified_users_are_blocked_from_academic_pages_and_json(): void
    {
        $user = User::factory()->unverified()->create(['role'=>'student','status'=>'active']);
        $this->actingAs($user)->get(route('student.dashboard'))->assertRedirect(route('verification.notice'));
        $this->get(route('atlas.advanced.index'))->assertRedirect(route('verification.notice'));
        $this->getJson(route('student.dashboard'))->assertForbidden()->assertJsonPath('verification_url',route('verification.notice'));
        $this->get(route('verification.notice'))->assertOk()->assertSee($user->email)->assertDontSee('Mi laboratorio');
        $this->post(route('logout'))->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_login_requires_confirmation_and_verification_restores_the_intended_page(): void
    {
        $user = User::factory()->unverified()->create(['role'=>'teacher','status'=>'active','password'=>Hash::make('ClaveDePrueba123')]);
        $this->post(route('login.store'), ['login'=>$user->email,'password'=>'ClaveDePrueba123'])->assertRedirect(route('verification.notice'));
        $this->get(route('teacher.dashboard'))->assertRedirect(route('verification.notice'));
        $this->get($this->link($user))->assertRedirect(route('teacher.dashboard'));
        $this->get(route('teacher.dashboard'))->assertOk();
    }

    public function test_tampered_and_expired_links_cannot_verify_the_email(): void
    {
        $user = User::factory()->unverified()->create(['role'=>'admin','status'=>'active']);
        $this->get($this->link($user).'tampered')->assertForbidden()->assertViewIs('auth.verification-invalid');
        $this->get($this->link($user,-1))->assertForbidden()->assertViewIs('auth.verification-invalid');
        $this->assertFalse($user->fresh()->hasVerifiedEmail());
    }

    public function test_links_from_a_previous_email_address_are_rejected(): void
    {
        $user = User::factory()->create(['role'=>'teacher','status'=>'active']);
        $oldLink = $this->link($user);
        $user->email = 'nuevo@example.test';
        $user->save();
        $this->assertFalse($user->fresh()->hasVerifiedEmail());
        $this->get($oldLink)->assertForbidden();
        $this->assertFalse($user->fresh()->hasVerifiedEmail());
        $this->get($this->link($user))->assertRedirect(route('login'));
        $this->assertTrue($user->fresh()->hasVerifiedEmail());
    }

    public function test_a_different_authenticated_account_cannot_confirm_the_link(): void
    {
        $owner = User::factory()->unverified()->create(['role'=>'teacher','status'=>'active']);
        $other = User::factory()->create(['role'=>'admin','status'=>'active']);
        $this->actingAs($other)->get($this->link($owner))->assertForbidden()->assertSee('otra cuenta');
        $this->assertFalse($owner->fresh()->hasVerifiedEmail());
    }

    public function test_repeated_confirmation_is_idempotent(): void
    {
        Event::fake([Verified::class]);
        $user = User::factory()->unverified()->create(['role'=>'teacher','status'=>'active']);
        $link = $this->link($user);
        $this->get($link)->assertRedirect(route('login'));
        $timestamp = $user->fresh()->email_verified_at->toISOString();
        $this->travel(1)->minutes();
        $this->get($link)->assertRedirect(route('login'));
        $this->assertSame($timestamp,$user->fresh()->email_verified_at->toISOString());
        Event::assertDispatchedTimes(Verified::class,1);
    }

    public function test_guest_resend_does_not_disclose_whether_an_account_exists(): void
    {
        Notification::fake();
        $pending = User::factory()->unverified()->create(['role'=>'teacher','status'=>'pending']);
        $verified = User::factory()->create(['role'=>'teacher','status'=>'active']);
        $this->post(route('verification.send'),['email'=>strtoupper($pending->email)])->assertRedirect(route('verification.notice'));
        $message = session('success');
        foreach ([$verified->email,'unknown@example.test'] as $email) {
            $this->post(route('verification.send'),compact('email'))->assertRedirect(route('verification.notice'))->assertSessionHas('success',$message);
        }
        Notification::assertSentTo($pending,VerifyEmailNotification::class);
        Notification::assertNotSentTo($verified,VerifyEmailNotification::class);
        Notification::assertCount(1);
        $this->get(route('verification.notice'))->assertOk();
    }

    public function test_authenticated_resend_uses_only_the_current_accounts_email(): void
    {
        Notification::fake();
        $user = User::factory()->unverified()->create(['role'=>'teacher','status'=>'active']);
        $other = User::factory()->unverified()->create(['role'=>'teacher','status'=>'active']);
        $this->actingAs($user)->post(route('verification.send'),['email'=>$other->email])->assertRedirect(route('verification.notice'));
        Notification::assertSentTo($user,VerifyEmailNotification::class);
        Notification::assertNotSentTo($other,VerifyEmailNotification::class);
    }

    public function test_resend_is_rate_limited(): void
    {
        Notification::fake();
        for ($i=0; $i<5; $i++) $this->post(route('verification.send'),['email'=>'unknown@example.test'])->assertRedirect();
        $this->post(route('verification.send'),['email'=>'unknown@example.test'])->assertStatus(429);
        Notification::assertNothingSent();
    }

    public function test_repeated_resend_from_different_ips_is_limited_per_account(): void
    {
        Notification::fake();
        $user = User::factory()->unverified()->create(['role'=>'teacher','status'=>'pending']);
        $this->withServerVariables(['REMOTE_ADDR'=>'192.0.2.1'])->post(route('verification.send'),['email'=>$user->email])->assertRedirect();
        $this->withServerVariables(['REMOTE_ADDR'=>'192.0.2.2'])->post(route('verification.send'),['email'=>$user->email])->assertRedirect();
        Notification::assertSentToTimes($user,VerifyEmailNotification::class,1);
    }

    public function test_confirmation_cannot_bypass_suspension_or_student_activation(): void
    {
        Notification::fake();
        foreach ([['teacher','suspended'],['teacher','rejected'],['student','pending']] as [$role,$status]) {
            $user = User::factory()->unverified()->create(compact('role','status'));
            $this->post(route('verification.send'),['email'=>$user->email])->assertRedirect();
            $this->get($this->link($user))->assertForbidden();
            $this->assertFalse($user->fresh()->hasVerifiedEmail());
            $this->assertSame($status,$user->fresh()->status);
        }
        Notification::assertNothingSent();
    }

    public function test_registration_survives_a_temporary_mail_failure(): void
    {
        Notification::shouldReceive('send')->once()->andThrow(new TransportException('test SMTP failure'));
        $this->post(route('register.store'),$this->registration())->assertRedirect(route('verification.notice'));
        $this->assertDatabaseHas('users',['email'=>'docente@example.test','status'=>'pending','email_verified_at'=>null]);
    }

    public function test_resend_survives_a_temporary_mail_failure(): void
    {
        $user = User::factory()->unverified()->create(['role'=>'teacher','status'=>'active']);
        Notification::shouldReceive('send')->once()->andThrow(new TransportException('test SMTP failure'));
        $this->post(route('verification.send'),['email'=>$user->email])->assertRedirect(route('verification.notice'))->assertSessionHas('success');
        $this->assertFalse($user->fresh()->hasVerifiedEmail());
    }

    public function test_recovery_survives_a_temporary_mail_failure_without_exposing_accounts(): void
    {
        $user = User::factory()->create(['role'=>'teacher','status'=>'active']);
        Notification::shouldReceive('send')->once()->andThrow(new TransportException('test SMTP failure'));
        $this->from(route('password.request'))->post(route('password.email'),['email'=>$user->email])->assertRedirect(route('password.request'))->assertSessionHas('success');
    }

    public function test_password_recovery_invalidates_sessions_but_never_verifies_the_email(): void
    {
        Notification::fake();
        $user = User::factory()->unverified()->create(['role'=>'teacher','status'=>'active']);
        DB::table('sessions')->insert(['id'=>'old-session','user_id'=>$user->id,'payload'=>'test','last_activity'=>time()]);
        $this->post(route('password.email'),['email'=>$user->email])->assertSessionHas('success');
        $token = Notification::sent($user,ResetPasswordNotification::class)->first()->token;
        $this->post(route('password.update'),[
            'email'=>$user->email,'token'=>$token,'password'=>'NuevaClaveSegura123','password_confirmation'=>'NuevaClaveSegura123',
        ])->assertRedirect(route('login'));
        $this->assertFalse($user->fresh()->hasVerifiedEmail());
        $this->assertDatabaseMissing('sessions',['id'=>'old-session']);
    }

    public function test_expired_password_tokens_are_rejected_and_inactive_accounts_cannot_request_one(): void
    {
        Notification::fake();
        $active = User::factory()->create(['role'=>'teacher','status'=>'active']);
        $inactive = User::factory()->create(['role'=>'teacher','status'=>'suspended']);
        $this->post(route('password.email'),['email'=>$active->email])->assertSessionHas('success');
        $this->post(route('password.email'),['email'=>$inactive->email])->assertSessionHas('success');
        Notification::assertNotSentTo($inactive,ResetPasswordNotification::class);
        $token = Notification::sent($active,ResetPasswordNotification::class)->first()->token;
        DB::table('password_reset_tokens')->where('email',$active->email)->update(['created_at'=>now()->subMinutes(61)]);
        $this->post(route('password.update'),[
            'email'=>$active->email,'token'=>$token,'password'=>'NuevaClaveSegura123','password_confirmation'=>'NuevaClaveSegura123',
        ])->assertSessionHasErrors('email');
    }

    public function test_all_account_emails_render_with_the_shared_card_and_working_action_links(): void
    {
        $user = User::factory()->unverified()->create(['role'=>'teacher','status'=>'active']);
        foreach ([new VerifyEmailNotification(),new ResetPasswordNotification('test-token')] as $notification) {
            $message = $notification->toMail($user);
            $html = (string)$message->render();
            $this->assertStringContainsString('email-button',$html);
            $this->assertStringContainsString(e($message->actionUrl),$html);
            $this->assertStringContainsString('60 minutos',$html);
        }
        $html = (new StudentActivationMail('<Estudiante>', 'https://example.test/activar/test-token'))->render();
        $this->assertStringContainsString('email-button',$html);
        $this->assertStringContainsString('48 horas',$html);
        $this->assertStringContainsString('&lt;Estudiante&gt;',$html);
        $this->assertStringContainsString('https://example.test/activar/test-token',$html);
    }

    public function test_both_notifications_use_the_mail_channel(): void
    {
        // Se ejecuta el canal completo con transporte array, sin conexión ni entrega externa.
        Mail::mailer('array')->getSymfonyTransport()->flush();
        $user = User::factory()->unverified()->create(['role'=>'teacher','status'=>'active']);
        $user->sendEmailVerificationNotification();
        $user->sendPasswordResetNotification('test-token');
        $messages = Mail::mailer('array')->getSymfonyTransport()->messages();
        $this->assertCount(2,$messages);
    }
}
