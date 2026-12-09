<?php

namespace Tests\Feature\Neurolab;

use App\Mail\StudentActivationMail;
use App\Models\User;
use App\Notifications\ResetPasswordNotification;
use App\Notifications\VerifyEmailNotification;
use App\Services\Auth\AccountUrls;
use App\Services\Auth\StudentActivationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Mail\PendingMail;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;
use Symfony\Component\Mailer\Exception\TransportException;
use Tests\TestCase;

class AccountMailDeliveryTest extends TestCase
{
    use RefreshDatabase;

    public function test_production_email_links_use_the_configured_origin_and_leave_other_urls_unchanged(): void
    {
        $this->app['env'] = 'production';
        config(['app.url' => 'https://neurolab.example.test']);
        $urls = app('url');
        $urls->setRequest(Request::create('http://untrusted.example.test:8080/recuperar-acceso'));
        $originalLogin = route('login'); // Inicializa también el generador interno de rutas.
        $user = User::factory()->unverified()->create(['role' => 'teacher', 'status' => 'active']);

        $verification = (new VerifyEmailNotification)->toMail($user)->actionUrl;
        $reset = (new ResetPasswordNotification('test-token'))->toMail($user)->actionUrl;
        $activation = AccountUrls::activation(str_repeat('a', 64));

        foreach ([$verification, $reset, $activation] as $link) {
            $this->assertStringStartsWith('https://neurolab.example.test/', $link);
            $this->assertStringNotContainsString('untrusted.example.test', $link);
        }
        $this->assertTrue(URL::hasValidSignature(Request::create($verification)));
        $this->assertFalse(URL::hasValidSignature(Request::create(str_replace('neurolab.example.test', 'untrusted.example.test', $verification))));
        $this->assertSame($originalLogin, route('login'));
        $this->assertFalse($user->fresh()->hasVerifiedEmail());
    }

    public function test_production_account_links_preserve_the_configured_port_and_subdirectory(): void
    {
        $this->app['env'] = 'production';
        config(['app.url' => 'https://neurolab.example.test:8443/campus']);
        app('url')->setRequest(Request::create('http://internal.example.test/'));
        $user = User::factory()->unverified()->create(['role' => 'teacher', 'status' => 'active']);

        $this->assertStringStartsWith('https://neurolab.example.test:8443/campus/restablecer-contrasena/', AccountUrls::resetPassword($user, 'test-token'));
        $this->assertStringStartsWith('https://neurolab.example.test:8443/campus/activar/', AccountUrls::activation('test-token'));
        $this->assertTrue(URL::hasValidSignature(Request::create(AccountUrls::verification($user))));
    }

    public function test_local_links_use_app_url_including_its_port_instead_of_the_request_origin(): void
    {
        app('url')->setRequest(Request::create('http://127.0.0.1:8000/'));
        config(['app.url' => 'http://localhost:8123/campus']);
        $user = User::factory()->unverified()->create(['role' => 'teacher', 'status' => 'active']);

        foreach ([AccountUrls::verification($user), AccountUrls::resetPassword($user, 'test-token'), AccountUrls::activation('test-token')] as $link) {
            $this->assertStringStartsWith('http://localhost:8123/campus/', $link);
        }
    }

    public function test_activation_mail_can_be_sent_and_the_token_activates_only_once(): void
    {
        Mail::fake();
        $admin = User::factory()->create(['role' => 'admin', 'status' => 'active']);
        $student = User::factory()->unverified()->create(['role' => 'student', 'status' => 'pending']);
        $token = null;

        $this->actingAs($admin)->from(route('admin.students.index'))
            ->post(route('admin.students.activation', $student))
            ->assertRedirect(route('admin.students.index'))->assertSessionHas('success');
        Mail::assertSent(StudentActivationMail::class, function ($mail) use ($student, &$token) {
            $token = basename(parse_url($mail->activationUrl, PHP_URL_PATH));

            return $mail->hasTo($student->email);
        });
        $this->assertNotNull($token);
        $this->assertNotNull(app(StudentActivationService::class)->findValid($token));
        $this->assertSame('pending', $student->fresh()->status);
        $this->assertFalse($student->fresh()->hasVerifiedEmail());

        $this->post(route('logout'));
        $this->get(route('activation.show', $token))->assertOk();
        $password = 'NuevaClaveSegura123';
        $this->post(route('activation.store', $token), ['password' => $password, 'password_confirmation' => $password])
            ->assertRedirect(route('login'));
        $this->assertSame('active', $student->fresh()->status);
        $this->assertTrue($student->fresh()->hasVerifiedEmail());
        $this->assertTrue(Hash::check($password, $student->fresh()->password));
        $this->get(route('activation.show', $token))->assertStatus(410);
        $this->post(route('activation.store', $token), ['password' => $password, 'password_confirmation' => $password])
            ->assertSessionHasErrors('token');
    }

    public function test_smtp_failure_during_activation_returns_a_message_and_keeps_the_account_pending(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'status' => 'active']);
        $student = User::factory()->unverified()->create(['role' => 'student', 'status' => 'pending']);
        $pending = \Mockery::mock(PendingMail::class);
        $pending->shouldReceive('send')->once()->andThrow(new TransportException('SMTP failure with confidential details'));
        Mail::shouldReceive('to')->with($student->email)->once()->andReturn($pending);

        $this->actingAs($admin)->from(route('admin.students.index'))
            ->post(route('admin.students.activation', $student))
            ->assertRedirect(route('admin.students.index'))->assertSessionHas('error');
        $this->assertStringNotContainsString('confidential details', session('error'));
        $this->assertSame('pending', $student->fresh()->status);
        $this->assertFalse($student->fresh()->hasVerifiedEmail());
    }

    public function test_non_admins_cannot_trigger_student_activation_mail(): void
    {
        Mail::fake();
        $student = User::factory()->unverified()->create(['role' => 'student', 'status' => 'pending']);
        foreach (['teacher', 'student'] as $role) {
            $user = User::factory()->create(['role' => $role, 'status' => 'active']);
            $this->actingAs($user)->post(route('admin.students.activation', $student))->assertForbidden();
        }
        Mail::assertNothingSent();
    }

    public function test_expired_student_activation_cannot_change_password_or_status(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'status' => 'active']);
        $student = User::factory()->unverified()->create(['role' => 'student', 'status' => 'pending']);
        $token = app(StudentActivationService::class)->generate($student, $admin->id);
        $oldPassword = $student->password;
        DB::table('student_activation_tokens')->where('user_id', $student->id)->update(['expires_at' => now()->subMinute()]);

        $this->get(route('activation.show', $token))->assertStatus(410);
        $this->post(route('activation.store', $token), ['password' => 'NuevaClaveSegura123', 'password_confirmation' => 'NuevaClaveSegura123'])
            ->assertSessionHasErrors('token');
        $this->assertSame($oldPassword, $student->fresh()->password);
        $this->assertSame('pending', $student->fresh()->status);
        $this->assertFalse($student->fresh()->hasVerifiedEmail());
    }

    public function test_production_mail_check_rejects_local_or_insecure_account_urls_without_connecting(): void
    {
        $this->app['env'] = 'production';
        config(['mail.default' => 'smtp']);
        foreach (['http://neurolab.example.test', 'https://localhost', 'https://127.0.0.1'] as $origin) {
            config(['app.url' => $origin]);
            $this->artisan('neurolab:mail-check')->assertFailed();
        }
    }

    public function test_production_mail_check_requires_tls_before_connecting(): void
    {
        $this->app['env'] = 'production';
        config([
            'app.url' => 'https://neurolab.example.test',
            'mail.default' => 'smtp',
            'mail.mailers.smtp.url' => null,
            'mail.mailers.smtp.scheme' => 'smtp',
            'mail.mailers.smtp.port' => 587,
            'mail.mailers.smtp.require_tls' => false,
        ]);

        $this->artisan('neurolab:mail-check')->assertFailed();
    }

    public function test_mail_check_does_not_expose_provider_responses_or_credentials(): void
    {
        config(['mail.default' => 'smtp']);
        Mail::shouldReceive('mailer')->once()->andThrow(new TransportException('confidential-user confidential-password confidential-provider-response'));

        $this->assertSame(1, Artisan::call('neurolab:mail-check'));
        $this->assertStringNotContainsString('confidential-', Artisan::output());
    }
}
