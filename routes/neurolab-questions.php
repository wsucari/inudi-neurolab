<?php
use App\Http\Controllers\Laboratory\QuestionController;
use App\Http\Middleware\EnsureUserIsActive;
use App\Http\Middleware\RoleMiddleware;
use Illuminate\Support\Facades\Route;
Route::middleware(['auth',EnsureUserIsActive::class,RoleMiddleware::class.':teacher'])->prefix('teacher/preguntas')->name('teacher.questions.')->group(function(){
    Route::get('/',[QuestionController::class,'index'])->name('index');
    Route::post('/',[QuestionController::class,'store'])->name('store');
    Route::get('/{question}/editar',[QuestionController::class,'edit'])->whereNumber('question')->name('edit');
    Route::patch('/{question}',[QuestionController::class,'update'])->whereNumber('question')->name('update');
    Route::patch('/{question}/archivar',[QuestionController::class,'archive'])->whereNumber('question')->name('archive');
});
