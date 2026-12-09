<?php
use App\Http\Controllers\Laboratory\ResearchStatisticsController;
use App\Http\Middleware\EnsureUserIsActive;
use App\Http\Middleware\RoleMiddleware;
use Illuminate\Support\Facades\Route;
Route::middleware(['auth',EnsureUserIsActive::class,RoleMiddleware::class.':teacher'])->prefix('teacher/estadistica')->name('teacher.research-stats.')->group(function(){
    Route::get('/',[ResearchStatisticsController::class,'index'])->name('index');
    Route::get('/{id}',[ResearchStatisticsController::class,'show'])->whereNumber('id')->name('show');
    Route::get('/{id}/csv',[ResearchStatisticsController::class,'export'])->whereNumber('id')->middleware('throttle:exports')->name('export');
});
