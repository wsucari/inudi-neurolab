<?php
use App\Http\Controllers\Laboratory\GradeController;
use App\Http\Middleware\EnsureUserIsActive;
use App\Http\Middleware\RoleMiddleware;
use Illuminate\Support\Facades\Route;
Route::middleware(['auth',EnsureUserIsActive::class,RoleMiddleware::class.':teacher'])->prefix('teacher/calificaciones')->name('teacher.grades.')->group(function(){
 Route::get('/',[GradeController::class,'teacher'])->name('index');
 Route::get('/{attempt}',[GradeController::class,'review'])->whereNumber('attempt')->name('review');
 Route::post('/{attempt}',[GradeController::class,'publish'])->whereNumber('attempt')->name('publish');
});
Route::middleware(['auth',EnsureUserIsActive::class,RoleMiddleware::class.':student'])->get('/student/calificaciones',[GradeController::class,'student'])->name('student.grades.index');
