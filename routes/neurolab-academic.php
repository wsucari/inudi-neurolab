<?php
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\{EnsureUserIsActive, RoleMiddleware};
use App\Http\Controllers\Admin\AcademicCatalogController;
use App\Http\Controllers\Teacher\ClassroomController;
Route::middleware(['auth',EnsureUserIsActive::class])->group(function () {
    Route::middleware(RoleMiddleware::class.':admin')->group(function () {
        Route::get('/admin/catalogo-academico',[AcademicCatalogController::class,'index'])->name('admin.academic.index');
        Route::post('/admin/catalogo-academico',[AcademicCatalogController::class,'store'])->name('admin.academic.store');
    });
    Route::middleware(RoleMiddleware::class.':teacher')->group(function () {
        Route::get('/teacher/aulas',[ClassroomController::class,'index'])->name('teacher.classrooms.index');
        Route::post('/teacher/aulas',[ClassroomController::class,'store'])->name('teacher.classrooms.store');
    });
});
