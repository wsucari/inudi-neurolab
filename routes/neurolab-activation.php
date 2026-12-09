<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\ActivationController;
use App\Http\Controllers\Admin\StudentController;
use App\Http\Middleware\EnsureUserIsActive;
use App\Http\Middleware\RoleMiddleware;

/*
|--------------------------------------------------------------------------
| INUDI NeuroLab - Activación de estudiantes
|--------------------------------------------------------------------------
|
| Rutas públicas de activación y rutas protegidas
| para la administración de cuentas estudiantiles.
|
*/

// Rutas públicas de activación.
Route::middleware(['guest'])
    ->group(function () {

        Route::get('/activar/{token}', [
            ActivationController::class,
            'show'
        ])->middleware('throttle:activation-read')->name('activation.show');

        Route::post('/activar/{token}', [
            ActivationController::class,
            'store'
        ])->middleware('throttle:activation-submit')->name('activation.store');

    });

// Rutas exclusivas del administrador.
Route::middleware([
    'auth',
    EnsureUserIsActive::class,
    RoleMiddleware::class.':admin',
])
    ->prefix('admin')
    ->name('admin.students.')
    ->group(function () {

        Route::get('/estudiantes', [
            StudentController::class,
            'index'
        ])->name('index');

        Route::post('/estudiantes/{user}/activacion', [
            StudentController::class,
            'sendActivation'
        ])->middleware('throttle:activation-email')
            ->name('activation');

        Route::patch('/estudiantes/{user}/estado', [
            StudentController::class,
            'updateStatus'
        ])->name('status');

        Route::patch('/estudiantes/{user}/restaurar', [
            StudentController::class,
            'restorePending'
        ])->name('restore');

    });
