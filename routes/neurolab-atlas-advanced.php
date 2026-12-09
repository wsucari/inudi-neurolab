<?php
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\EnsureUserIsActive;
use App\Http\Middleware\RoleMiddleware;
use App\Http\Controllers\Laboratory\AdvancedAtlasController;
// Dos segmentos tras laboratorios: evita colision con /laboratorios/{slug}.
Route::middleware(['auth', EnsureUserIsActive::class, RoleMiddleware::class.':admin,teacher,student'])
    ->get('/laboratorios/atlas-cerebral/avanzado', [AdvancedAtlasController::class, 'index'])
    ->name('atlas.advanced.index');
