<?php
use App\Http\Controllers\Laboratory\ProgressController;
use App\Http\Middleware\EnsureUserIsActive;
use App\Http\Middleware\RoleMiddleware;
use Illuminate\Support\Facades\Route;

// El identificador del estudiante se obtiene de la sesión, nunca de la URL.
Route::middleware(['auth', EnsureUserIsActive::class, RoleMiddleware::class.':student'])
    ->get('/student/progreso', [ProgressController::class, 'index'])->name('student.progress.index');
