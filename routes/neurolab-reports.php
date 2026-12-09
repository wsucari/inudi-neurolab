<?php
use App\Http\Controllers\Laboratory\{AcademicReportController,AutoevaluationController,ScientificReportController,StudentReportController};
use App\Http\Middleware\EnsureUserIsActive;
use App\Http\Middleware\RoleMiddleware;
use Illuminate\Support\Facades\Route;
Route::middleware(['auth',EnsureUserIsActive::class,RoleMiddleware::class.':teacher'])->prefix('teacher/reportes')->name('teacher.reports.')->group(function(){
    Route::get('/',[AcademicReportController::class,'index'])->name('index');
    Route::get('/academico/csv',[AcademicReportController::class,'export'])->middleware('throttle:exports')->name('academic.export');
    Route::get('/cientifico',[ScientificReportController::class,'index'])->name('scientific.index');
    Route::get('/cientifico/{id}',[ScientificReportController::class,'show'])->whereNumber('id')->name('scientific.show');
});
Route::middleware(['auth',EnsureUserIsActive::class,RoleMiddleware::class.':student'])->group(function(){
    Route::get('/student/reportes',[StudentReportController::class,'index'])->name('student.reports.index');
    Route::post('/student/autoevaluaciones',[AutoevaluationController::class,'store'])->middleware('throttle:evidence')->name('student.autoevaluations.store');
    Route::get('/student/autoevaluaciones/{result}/pdf',[AutoevaluationController::class,'pdf'])->whereNumber('result')->middleware('throttle:exports')->name('student.autoevaluations.pdf');
});
Route::get('/verificar/autoevaluacion/{code}',[AutoevaluationController::class,'verify'])->where('code','NL-[A-Z0-9-]+')->middleware('throttle:verification-public')->name('autoevaluations.verify');
