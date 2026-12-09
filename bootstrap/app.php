<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use App\Http\Middleware\NeurolabAudit;

/*
|--------------------------------------------------------------------------
| CONFIGURACIÓN PRINCIPAL DE INUDI NEUROLAB
|--------------------------------------------------------------------------
|
| Laboratorio universitario virtual de neuroeducación.
| Configuración central de Laravel 13.
|
*/

return Application::configure(basePath: dirname(__DIR__))

    /*
    |--------------------------------------------------------------------------
    | 01. Configuración de rutas
    |--------------------------------------------------------------------------
    */

    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )

    /*
    |--------------------------------------------------------------------------
    | 02. Configuración de middleware
    |--------------------------------------------------------------------------
    */

    ->withMiddleware(function (Middleware $middleware): void {

        $middleware->append(\App\Http\Middleware\SecurityHeaders::class);
        // Comprobar acceso antes de consumir cuotas de operaciones privilegiadas.
        $middleware->prependToPriorityList(\Illuminate\Routing\Middleware\ThrottleRequests::class, \App\Http\Middleware\EnsureUserIsActive::class);
        $middleware->prependToPriorityList(\Illuminate\Routing\Middleware\ThrottleRequests::class, \App\Http\Middleware\RoleMiddleware::class);
        $middleware->trustHosts(at: fn () => app()->environment('production')
            ? ['^'.preg_quote((string)parse_url(config('app.url'), PHP_URL_HOST), '/').'$']
            : [], subdomains: false);

        /*
        |--------------------------------------------------------------------------
        | Módulo 30. Auditoría institucional
        |--------------------------------------------------------------------------
        |
        | Registra metadatos de las solicitudes académicas,
        | administrativas y científicas sin almacenar
        | contraseñas, tokens ni contenidos sensibles.
        |
        */

        $middleware->web(append: [
            NeurolabAudit::class,
            \App\Http\Middleware\RequestLimits::class,
        ]);

    })

    /*
    |--------------------------------------------------------------------------
    | 03. Gestión de excepciones
    |--------------------------------------------------------------------------
    |
    | Conserva el tratamiento estándar de errores y
    | excepciones proporcionado por Laravel.
    |
    */

    ->withExceptions(function (Exceptions $exceptions): void {

        $exceptions->render(function (\Illuminate\Routing\Exceptions\InvalidSignatureException $exception, \Illuminate\Http\Request $request) {
            if ($request->routeIs('verification.verify') && !$request->expectsJson()) {
                return response()->view('auth.verification-invalid', [], 403)
                    ->header('Cache-Control', 'no-store')->header('Referrer-Policy', 'no-referrer');
            }
        });

    })

    ->create();
