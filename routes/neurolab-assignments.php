<?php
use App\Http\Controllers\Laboratory\AssignmentController;
use App\Http\Middleware\EnsureUserIsActive;
use App\Http\Middleware\RoleMiddleware;
use Illuminate\Support\Facades\Route;

// Las autorizaciones se verifican tanto en rutas como en consultas.
Route::middleware(['auth', EnsureUserIsActive::class])->group(function () {
    Route::middleware(RoleMiddleware::class.':teacher')->prefix('teacher/asignaciones')->name('teacher.assignments.')->group(function () {
        Route::get('/', [AssignmentController::class,'teacherIndex'])->name('index');
        Route::post('/', [AssignmentController::class,'store'])->name('store');
        Route::patch('/{assignment}/retirar', [AssignmentController::class,'withdraw'])->whereNumber('assignment')->name('withdraw');
    });
    Route::middleware(RoleMiddleware::class.':student')->prefix('student/asignaciones')->name('student.assignments.')->group(function () {
        Route::get('/', [AssignmentController::class,'studentIndex'])->name('index');
        Route::get('/{assignment}/abrir', [AssignmentController::class,'launch'])->whereNumber('assignment')->name('launch');
    });
});
