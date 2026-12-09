<?php

use App\Http\Controllers\Laboratory\LibraryController;
use App\Http\Middleware\EnsureUserIsActive;
use App\Http\Middleware\RoleMiddleware;
use Illuminate\Support\Facades\Route;

// Acceso compartido, únicamente para cuentas activas con un rol reconocido.
Route::middleware(['auth', EnsureUserIsActive::class, RoleMiddleware::class.':admin,teacher,student'])
    ->prefix('laboratorios')->name('labs.')->group(function () {
        Route::get('/', [LibraryController::class, 'index'])->name('index');
        Route::get('/{slug}', [LibraryController::class, 'show'])->name('show');
    });
