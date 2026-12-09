<?php
use App\Http\Controllers\Laboratory\QuestionImportController;
use App\Http\Middleware\EnsureUserIsActive;
use App\Http\Middleware\RoleMiddleware;
use Illuminate\Support\Facades\Route;
Route::middleware(['auth',EnsureUserIsActive::class,RoleMiddleware::class.':teacher'])->prefix('teacher/importar-preguntas')->name('teacher.question-import.')->group(function(){
Route::get('/',[QuestionImportController::class,'index'])->name('index');
Route::get('/plantilla',[QuestionImportController::class,'template'])->middleware('throttle:exports')->name('template');
Route::post('/validar',[QuestionImportController::class,'preview'])->middleware('throttle:question-import')->name('preview');
Route::post('/confirmar',[QuestionImportController::class,'confirm'])->middleware('throttle:question-import-confirm')->name('confirm');
});
