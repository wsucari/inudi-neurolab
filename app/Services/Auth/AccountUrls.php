<?php

namespace App\Services\Auth;

use App\Models\User;
use Illuminate\Routing\UrlGenerator;

final class AccountUrls
{
    private static function generator(): UrlGenerator
    {
        // Todos los correos usan APP_URL, nunca el dominio de una solicitud.
        // El clon evita cambiar las URL del resto de la respuesta o de otros trabajos.
        $urls = clone app('url');
        // Reinicia el generador de rutas, que en un clon podría apuntar al original.
        $urls->setRequest($urls->getRequest());
        $origin = (string) config('app.url');
        $urls->useOrigin($origin);
        $urls->forceScheme(parse_url($origin, PHP_URL_SCHEME));

        return $urls;
    }

    public static function verification(User $user): string
    {
        return self::generator()->temporarySignedRoute(
            'verification.verify', now()->addMinutes(config('auth.verification.expire', 60)),
            ['id' => $user->getKey(), 'hash' => sha1($user->getEmailForVerification())]
        );
    }

    public static function resetPassword(User $user, string $token): string
    {
        return self::generator()->route('password.reset', [
            'token' => $token, 'email' => $user->getEmailForPasswordReset(),
        ]);
    }

    public static function activation(string $token): string
    {
        return self::generator()->route('activation.show', ['token' => $token]);
    }
}
