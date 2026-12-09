<?php
use App\Http\Controllers\Laboratory\AnalyticsController;
use App\Http\Middleware\EnsureUserIsActive;
use App\Http\Middleware\RoleMiddleware;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', EnsureUserIsActive::class, RoleMiddleware::class.':teacher'])
    ->get('/teacher/seguimiento', [AnalyticsController::class, 'index'])->name('teacher.analytics.index');
