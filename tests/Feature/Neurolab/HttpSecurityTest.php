<?php

namespace Tests\Feature\Neurolab;

use App\Models\User;
use App\Notifications\VerifyEmailNotification;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class HttpSecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_limits_normalized_identifiers_and_ignores_untrusted_forwarded_ips(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->postJson(route('login.store'), ['login' => ' PERSONA@example.test ', 'password' => 'incorrecta'])->assertRedirect();
        }
        $this->withHeader('X-Forwarded-For', '203.0.113.50')
            ->postJson(route('login.store'), ['login' => 'persona@EXAMPLE.test', 'password' => 'incorrecta'])
            ->assertTooManyRequests()->assertHeader('Retry-After');
        $this->get(route('login'))->assertOk();
        $this->travel(61)->seconds();
        $this->postJson(route('login.store'), ['login' => 'persona@example.test', 'password' => 'incorrecta'])->assertRedirect();
    }

    public function test_login_also_limits_attempts_from_multiple_ips_against_one_account(): void
    {
        for ($i = 1; $i <= 30; $i++) {
            $this->withServerVariables(['REMOTE_ADDR' => '198.51.100.'.$i])
                ->postJson(route('login.store'), ['login' => 'persona@example.test', 'password' => 'incorrecta'])->assertRedirect();
        }
        $this->withServerVariables(['REMOTE_ADDR' => '198.51.100.31'])
            ->postJson(route('login.store'), ['login' => 'persona@example.test', 'password' => 'incorrecta'])
            ->assertTooManyRequests()->assertHeader('Retry-After');
    }

    public function test_recovery_and_verification_have_independent_quotas_and_do_not_send_unknown_account_mail(): void
    {
        Notification::fake();
        for ($i = 0; $i < 5; $i++) {
            $this->postJson(route('password.email'), ['email' => 'desconocida@example.test'])->assertRedirect();
        }
        $this->postJson(route('password.email'), ['email' => 'desconocida@example.test'])->assertTooManyRequests();
        $this->postJson(route('verification.send'), ['email' => 'desconocida@example.test'])->assertRedirect();
        Notification::assertNothingSent();
    }

    public function test_general_write_limit_covers_routes_without_specific_throttles(): void
    {
        Route::post('/__security/write', fn () => response()->noContent())->middleware('web');
        for ($i = 0; $i < 30; $i++) {
            $this->postJson('/__security/write')->assertNoContent();
        }
        $this->postJson('/__security/write')->assertTooManyRequests()->assertHeader('Retry-After');
        $this->get('/')->assertOk();
    }

    public function test_authenticated_verification_quotas_use_each_users_email(): void
    {
        Notification::fake();
        for ($i = 1; $i <= 6; $i++) {
            $user = User::factory()->create(['role' => 'teacher', 'status' => 'active', 'email_verified_at' => null]);
            $this->withServerVariables(['REMOTE_ADDR' => '198.51.100.'.$i])->actingAs($user)
                ->postJson(route('verification.send'))->assertRedirect();
            Notification::assertSentTo($user, VerifyEmailNotification::class);
        }
    }

    public function test_import_limits_are_separate_from_each_other_and_from_navigation(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'teacher', 'status' => 'active']));
        for ($i = 0; $i < 6; $i++) {
            $this->postJson(route('teacher.imports.upload'))->assertUnprocessable();
        }
        $this->postJson(route('teacher.imports.upload'))->assertTooManyRequests();
        $this->postJson(route('teacher.question-import.preview'))->assertUnprocessable();
        $this->get(route('teacher.imports.index'))->assertOk();
    }

    public function test_activation_mail_is_limited_per_recipient_even_when_administrators_change(): void
    {
        Mail::fake();
        $student = User::factory()->create(['role' => 'student', 'status' => 'pending', 'email_verified_at' => null]);
        $this->actingAs(User::factory()->create(['role' => 'admin', 'status' => 'active']))
            ->post(route('admin.students.activation', $student))->assertRedirect();
        $this->actingAs(User::factory()->create(['role' => 'admin', 'status' => 'active']))
            ->post(route('admin.students.activation', $student))->assertTooManyRequests()->assertHeader('Retry-After');
        Mail::assertSentCount(1);
    }

    public function test_security_headers_and_sensitive_page_cache_policy(): void
    {
        $this->get('/')->assertOk()
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
            ->assertHeader('Content-Security-Policy', "base-uri 'self'; object-src 'none'; frame-ancestors 'self'; form-action 'self'");
        $this->get(route('login'))->assertHeader('Cache-Control', 'no-store, private');
        $this->postJson(route('login.store'))->assertUnprocessable()->assertHeader('Cache-Control', 'no-store, private');
        $this->postJson(route('register.store'))->assertUnprocessable()->assertHeader('Cache-Control', 'no-store, private');
        $this->get(route('password.reset', ['token' => 'token', 'email' => 'persona@example.test']))
            ->assertOk()->assertHeader('Referrer-Policy', 'no-referrer')->assertHeader('Cache-Control', 'no-store, private');
        $this->actingAs(User::factory()->create(['role' => 'teacher', 'status' => 'active']))
            ->get(route('teacher.imports.index'))->assertOk()->assertHeader('Cache-Control', 'no-store, private');
    }

    public function test_stricter_content_security_policies_are_preserved(): void
    {
        $policy = "default-src 'none'; sandbox";
        Route::get('/__security/restricted', fn () => response('Documento')->header('Content-Security-Policy', $policy));
        $this->get('/__security/restricted')->assertOk()->assertHeader('Content-Security-Policy', $policy);
    }

    public function test_unused_private_storage_endpoints_are_not_registered(): void
    {
        $this->assertFalse(Route::has('storage.local'));
        $this->assertFalse(Route::has('storage.local.upload'));
        $this->get('/storage/archivo-privado.txt')->assertNotFound();
        $this->put('/storage/archivo-privado.txt', ['contenido' => 'rechazado'])->assertNotFound();
    }

    public function test_csrf_rejects_missing_and_cross_site_tokens_and_accepts_valid_session_tokens(): void
    {
        // Laravel omite CSRF en PHPUnit; se reactiva solo en esta aplicación de prueba.
        $this->app->bind(PreventRequestForgery::class, fn ($app) => new class($app, $app['encrypter']) extends PreventRequestForgery
        {
            protected function runningUnitTests()
            {
                return false;
            }
        });
        $this->postJson(route('login.store'))->assertStatus(419);
        $this->withHeader('Sec-Fetch-Site', 'cross-site')->postJson(route('login.store'), ['_token' => 'falso'])->assertStatus(419);
        $this->withSession(['_token' => 'token-de-sesion-seguro'])
            ->postJson(route('login.store'), ['_token' => 'token-de-sesion-seguro'])->assertUnprocessable();
    }

    public function test_production_rejects_foreign_hosts_and_sets_hsts_for_the_app_url(): void
    {
        config(['app.url' => 'https://neurolab.example.test']);
        $this->app->instance('env', 'production');
        try {
            $this->get('https://neurolab.example.test/up')->assertOk()->assertHeader('Strict-Transport-Security', 'max-age=31536000');
            $this->get('https://attacker.example.test/')->assertStatus(400);
        } finally {
            Request::setTrustedHosts([]);
            $this->app->instance('env', 'testing');
        }
    }

    public function test_malformed_arrays_and_oversized_bcrypt_passwords_return_validation_errors(): void
    {
        $this->postJson(route('register.store'), ['email' => ['invalido'], 'document_number' => ['invalido'], 'password' => ['invalido']])
            ->assertUnprocessable()->assertJsonValidationErrors(['email', 'document_number', 'password']);
        $this->postJson(route('password.update'), ['token' => 'token', 'email' => 'persona@example.test', 'password' => ['invalido']])
            ->assertUnprocessable()->assertJsonValidationErrors('password');
        $this->postJson(route('activation.store', 'token'), ['password' => ['invalido']])
            ->assertUnprocessable()->assertJsonValidationErrors('password');
        $this->getJson(route('password.reset', 'token').'?email[]=invalido')->assertUnprocessable();
        $long = str_repeat('á', 40);
        $this->postJson(route('register.store'), ['password' => $long, 'password_confirmation' => $long])
            ->assertUnprocessable()->assertJsonValidationErrors('password');
        $this->assertDatabaseCount('users', 0);
        $this->actingAs(User::factory()->create(['role' => 'admin', 'status' => 'active']))
            ->getJson(route('admin.students.index').'?search[]=invalido')->assertUnprocessable();
        $this->actingAs(User::factory()->create(['role' => 'teacher', 'status' => 'active']))
            ->getJson(route('teacher.questions.index').'?lab[]=invalido&type[]=invalido')->assertUnprocessable();
    }
}
