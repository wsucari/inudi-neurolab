<?php
use App\Http\Controllers\Laboratory\ExamController;
use App\Http\Middleware\EnsureUserIsActive;
use App\Http\Middleware\RoleMiddleware;
use Illuminate\Support\Facades\Route;
Route::middleware(['auth',EnsureUserIsActive::class,RoleMiddleware::class.':teacher'])->prefix('teacher/evaluaciones')->name('teacher.exams.')->group(function(){
 Route::get('/',[ExamController::class,'teacher'])->name('index');
 Route::post('/',[ExamController::class,'store'])->name('store');
 Route::get('/{exam}/resultados',[ExamController::class,'results'])->whereNumber('exam')->name('results');
});
Route::middleware(['auth',EnsureUserIsActive::class,RoleMiddleware::class.':student'])->prefix('student/evaluaciones')->name('student.exams.')->group(function(){
 Route::get('/',[ExamController::class,'student'])->name('index');
 Route::post('/{exam}/iniciar',[ExamController::class,'start'])->whereNumber('exam')->middleware('throttle:exam-submit')->name('start');
 Route::get('/intento/{attempt}',[ExamController::class,'show'])->whereNumber('attempt')->name('show');
 Route::post('/intento/{attempt}',[ExamController::class,'submit'])->whereNumber('attempt')->middleware('throttle:exam-submit')->name('submit');
 Route::put('/intento/{attempt}/avance',[ExamController::class,'save'])->whereNumber('attempt')->middleware('throttle:exam-save')->name('save');
});
