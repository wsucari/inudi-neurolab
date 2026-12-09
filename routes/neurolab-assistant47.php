<?php
// Acceso exclusivo a docentes activos.
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\EnsureUserIsActive;
use App\Http\Middleware\RoleMiddleware;
Route::middleware(['auth',EnsureUserIsActive::class,RoleMiddleware::class.':teacher'])->get('/teacher/asistente-cientifico',fn()=>view('research_stats.assistant47'))->name('teacher.assistant47.index');
