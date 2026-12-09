<?php

namespace Tests\Feature\Neurolab;

use App\Models\User;
use App\Services\Security\RequestLimits;
use Illuminate\Cache\RateLimiter;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Session\EncryptedStore;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\RateLimiter as RateLimiterFacade;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

class PersistentSessionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['session.driver' => 'database', 'session.encrypt' => true]);
        app('session')->forgetDrivers();
        app()->forgetInstance('session.store');
        $this->app->instance(RateLimiter::class, new RateLimiter(Cache::store('database')));
        RateLimiterFacade::clearResolvedInstance(RateLimiter::class);
        RequestLimits::register();
    }

    private function nextRequest(TestResponse $response): void
    {
        foreach ($response->headers->getCookies() as $cookie) {
            if ($cookie->getName() === config('session.cookie')) {
                $this->withUnencryptedCookie($cookie->getName(), $cookie->getValue());
            }
        }
        Auth::forgetGuards();
        app('session')->forgetDrivers();
        app()->forgetInstance('session.store');
    }

    public function test_login_persists_as_encrypted_json_and_logout_invalidates_the_session(): void
    {
        $password = 'ClaveSeguraDePrueba123';
        $user = User::factory()->create(['role' => 'teacher', 'status' => 'active', 'password' => $password]);
        $this->nextRequest($this->get(route('login'))->assertOk());
        $response = $this->post(route('login.store'), ['login' => $user->email, 'password' => $password])->assertRedirect(route('dashboard'));
        $session = app('session')->driver();
        $this->assertInstanceOf(EncryptedStore::class, $session);
        $id = $session->getId();
        $record = DB::table('sessions')->find($id);
        $this->assertNotNull($record);
        $data = json_decode(app('encrypter')->decrypt(base64_decode($record->payload)), true, 512, JSON_THROW_ON_ERROR);
        $this->assertSame($user->id, $data[Auth::guard()->getName()]);
        $this->assertStringNotContainsString($password, $record->payload);
        $this->nextRequest($response);
        $this->nextRequest($this->get(route('teacher.dashboard'))->assertOk()->assertSee($user->name));
        $this->nextRequest($this->post(route('logout'))->assertRedirect(route('login')));
        $this->assertDatabaseMissing('sessions', ['id' => $id]);
        $this->get(route('teacher.dashboard'))->assertRedirect(route('login'));
    }

    public function test_validation_errors_and_old_input_survive_a_new_request_without_executing_markup(): void
    {
        $this->nextRequest($this->get(route('register'))->assertOk());
        $response = $this->from(route('register'))->post(route('register.store'), ['first_names' => '<svg/onload=alert(1)>']);
        $response->assertSessionHasErrors('email');
        $this->nextRequest($response);
        $this->get(route('register'))->assertOk()
            ->assertViewHas('errors', fn ($errors) => $errors->has('email'))
            ->assertSee('&lt;svg/onload=alert(1)&gt;', false)
            ->assertDontSee('<svg/onload=alert(1)>', false);
    }

    public function test_legacy_php_sessions_cannot_restore_a_user_or_instantiate_objects(): void
    {
        $user = User::factory()->create(['role' => 'admin', 'status' => 'active']);
        $id = str_repeat('s', 40);
        $legacy = serialize([Auth::guard()->getName() => $user->id, 'probe' => new SessionObjectProbe]);
        SessionObjectProbe::$awakened = false;
        DB::table('sessions')->insert(['id' => $id, 'user_id' => $user->id, 'payload' => base64_encode(app('encrypter')->encrypt($legacy)), 'last_activity' => time()]);
        $this->withCookie(config('session.cookie'), $id)->get(route('admin.dashboard'))->assertRedirect(route('login'));
        $this->assertFalse(SessionObjectProbe::$awakened);
    }

    public function test_login_throttling_uses_persistent_database_counters(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->nextRequest($this->post(route('login.store'), ['login' => 'sin-cuenta@example.test', 'password' => 'incorrecta'])->assertRedirect());
        }
        $this->assertGreaterThan(0, DB::table('cache')->count());
        $this->post(route('login.store'), ['login' => 'sin-cuenta@example.test', 'password' => 'incorrecta'])->assertTooManyRequests()->assertHeader('Retry-After');
    }
}

class SessionObjectProbe
{
    public static bool $awakened = false;

    public function __wakeup(): void
    {
        self::$awakened = true;
    }
}
