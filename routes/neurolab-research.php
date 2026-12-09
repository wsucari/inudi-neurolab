<?php
use App\Http\Controllers\Laboratory\ResearchController;
use App\Http\Middleware\EnsureUserIsActive;
use App\Http\Middleware\RoleMiddleware;
use Illuminate\Support\Facades\Route;
Route::middleware(['auth',EnsureUserIsActive::class,RoleMiddleware::class.':teacher'])->prefix('teacher/investigacion')->name('teacher.research.')->group(function(){
    Route::get('/',[ResearchController::class,'index'])->name('index');
    Route::post('/',[ResearchController::class,'store'])->name('store');
    Route::get('/{id}',[ResearchController::class,'show'])->whereNumber('id')->name('show');
    Route::post('/{id}/grupos',[ResearchController::class,'group'])->whereNumber('id')->name('group');
    Route::post('/{id}/activar',[ResearchController::class,'activate'])->whereNumber('id')->name('activate');
    Route::post('/{id}/participantes',[ResearchController::class,'participant'])->whereNumber('id')->name('participant');
    Route::post('/{id}/participantes/{participant}/medicion',[ResearchController::class,'measure'])->whereNumber('id')->whereNumber('participant')->name('measure');
    Route::post('/{id}/participantes/{participant}/retiro',[ResearchController::class,'withdraw'])->whereNumber('id')->whereNumber('participant')->name('withdraw');
    Route::post('/{id}/cerrar',[ResearchController::class,'close'])->whereNumber('id')->name('close');
});
