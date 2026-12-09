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
| Configuración central de Laravel 12.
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

        // Configuración predeterminada de Laravel.

    })

    ->create();
