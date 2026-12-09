<?php
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\EnsureUserIsActive;
use App\Http\Middleware\RoleMiddleware;
Route::middleware(['auth',EnsureUserIsActive::class,RoleMiddleware::class.':teacher'])->get('/teacher/estadistica-avanzada',fn()=>view('research_stats.advanced46'))->name('teacher.stats46.index');
