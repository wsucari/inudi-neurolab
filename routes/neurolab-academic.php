<?php
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\{EnsureUserIsActive, RoleMiddleware};
use App\Http\Controllers\Admin\AcademicCatalogController;
use App\Http\Controllers\Teacher\ClassroomController;
Route::middleware(['auth',EnsureUserIsActive::class])->group(function () {
    Route::get('/student/aulas',[\App\Http\Controllers\Student\DashboardController::class,'classrooms'])->middleware(RoleMiddleware::class.':student')->name('student.classrooms.index');
    Route::middleware(RoleMiddleware::class.':admin')->group(function () {
        Route::get('/admin/revision-cientifica',[\App\Http\Controllers\Admin\ScientificReviewController::class,'index'])->name('admin.scientific-reviews.index');
        Route::post('/admin/revision-cientifica/{module}',[\App\Http\Controllers\Admin\ScientificReviewController::class,'store'])->where('module','[a-z0-9-]+')->name('admin.scientific-reviews.store');
        Route::get('/admin/catalogo-academico',[AcademicCatalogController::class,'index'])->name('admin.academic.index');
        Route::post('/admin/catalogo-academico',[AcademicCatalogController::class,'store'])->name('admin.academic.store');
    });
    Route::middleware(RoleMiddleware::class.':teacher')->group(function () {
        Route::get('/teacher/aulas',[ClassroomController::class,'index'])->name('teacher.classrooms.index');
        Route::post('/teacher/aulas',[ClassroomController::class,'store'])->name('teacher.classrooms.store');
    });
});
