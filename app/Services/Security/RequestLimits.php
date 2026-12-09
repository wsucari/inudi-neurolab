<?php

namespace App\Services\Security;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;

final class RequestLimits
{
    private static function identity(Request $request, string $field, bool $useAuthenticatedEmail = false): string
    {
        $value = $useAuthenticatedEmail && $request->user() ? $request->user()->email : $request->input($field);

        return hash('sha256', is_string($value) ? mb_strtolower(trim(mb_substr($value, 0, 255))) : 'invalid');
    }

    private static function actor(Request $request): string
    {
        return $request->user() ? 'user:'.$request->user()->getAuthIdentifier() : 'ip:'.$request->ip();
    }

    private static function routeKey(Request $request, string $name): string
    {
        $value = $request->route($name);

        return (string) ($value instanceof Model ? $value->getKey() : $value);
    }

    public static function register(): void
    {
        RateLimiter::for('web-requests', fn (Request $r) => Limit::perMinute($r->user() ? 360 : 120)->by(self::actor($r)));
        RateLimiter::for('write-requests', fn (Request $r) => Limit::perMinute($r->user() ? 240 : 30)->by(self::actor($r)));
        RateLimiter::for('login', fn (Request $r) => [
            Limit::perMinute(60)->by('ip:'.$r->ip()),
            Limit::perMinute(5)->by('login-ip:'.self::identity($r, 'login').'|'.$r->ip()),
            Limit::perMinute(30)->by('login:'.self::identity($r, 'login')),
        ]);
        RateLimiter::for('registration', fn (Request $r) => Limit::perMinute(5)->by('ip:'.$r->ip()));
        foreach (['password-email', 'verification-email'] as $name) {
            RateLimiter::for($name, fn (Request $r) => [
                Limit::perMinute(5)->by('ip:'.$r->ip()),
                Limit::perMinute(5)->by('email:'.self::identity($r, 'email', $name === 'verification-email')),
            ]);
        }
        RateLimiter::for('password-reset', fn (Request $r) => Limit::perMinute(5)->by('ip:'.$r->ip()));
        RateLimiter::for('account-link', fn (Request $r) => Limit::perMinute(30)->by('ip:'.$r->ip()));
        RateLimiter::for('activation-read', fn (Request $r) => Limit::perMinute(60)->by('ip:'.$r->ip()));
        RateLimiter::for('activation-submit', fn (Request $r) => Limit::perMinute(10)->by('ip:'.$r->ip()));
        RateLimiter::for('activation-email', fn (Request $r) => [
            Limit::perMinute(10)->by(self::actor($r)),
            Limit::perMinute(1)->by('recipient:'.hash('sha256', self::routeKey($r, 'user'))),
        ]);
        foreach (['student-import', 'question-import', 'question-import-confirm'] as $name) {
            RateLimiter::for($name, fn (Request $r) => Limit::perMinute(6)->by(self::actor($r)));
        }
        RateLimiter::for('evidence', fn (Request $r) => Limit::perMinute(30)->by(self::actor($r)));
        RateLimiter::for('exam-save', fn (Request $r) => Limit::perMinute(120)->by(self::actor($r)));
        RateLimiter::for('exam-submit', fn (Request $r) => Limit::perMinute(10)->by(self::actor($r)));
        RateLimiter::for('exports', fn (Request $r) => Limit::perMinute(10)->by(self::actor($r)));
        RateLimiter::for('verification-public', fn (Request $r) => Limit::perMinute(30)->by('ip:'.$r->ip()));
    }
}
