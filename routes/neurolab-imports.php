<?php
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\{EnsureUserIsActive,RoleMiddleware};
use App\Http\Controllers\StudentImportController as Imports;
Route::middleware(['auth',EnsureUserIsActive::class])->group(function(){
 Route::prefix('teacher/importaciones')->name('teacher.imports.')->middleware(RoleMiddleware::class.':teacher')->group(function(){
  Route::get('/',[Imports::class,'index'])->name('index');
  Route::get('/plantilla',[Imports::class,'template'])->middleware('throttle:exports')->name('template');
  Route::post('/',[Imports::class,'upload'])->middleware('throttle:student-import')->name('upload');
  Route::get('/{id}',[Imports::class,'show'])->whereNumber('id')->name('show');
  Route::post('/{id}/enviar',[Imports::class,'submit'])->whereNumber('id')->name('submit');
 });
 Route::prefix('admin/importaciones')->name('admin.imports.')->middleware(RoleMiddleware::class.':admin')->group(function(){
  Route::get('/',[Imports::class,'index'])->name('index');
  Route::get('/{id}',[Imports::class,'show'])->whereNumber('id')->name('show');
  Route::post('/{id}/revision',[Imports::class,'review'])->whereNumber('id')->name('review');
 });
});
