<?php
use App\Http\Controllers\Laboratory\AttemptController;
use App\Http\Middleware\EnsureUserIsActive;
use App\Http\Middleware\RoleMiddleware;
use Illuminate\Support\Facades\Route;
Route::middleware(['auth',EnsureUserIsActive::class,RoleMiddleware::class.':student'])->prefix('student/intentos')->name('student.attempts.')->group(function(){
    Route::get('/',[AttemptController::class,'index'])->name('index');
    Route::post('/iniciar/{assignment}',[AttemptController::class,'start'])->whereNumber('assignment')->name('start');
    Route::get('/{attempt}',[AttemptController::class,'show'])->whereNumber('attempt')->name('show');
    Route::post('/{attempt}/entregar',[AttemptController::class,'submit'])->whereNumber('attempt')->name('submit');
});
Route::middleware(['auth',EnsureUserIsActive::class,RoleMiddleware::class.':teacher'])->prefix('teacher/intentos')->name('teacher.attempts.')->group(function(){
    Route::get('/',[AttemptController::class,'teacherIndex'])->name('index');
    Route::get('/{attempt}',[AttemptController::class,'teacherShow'])->whereNumber('attempt')->name('show');
});
