<?php
use App\Http\Controllers\Admin\AuditController;
use App\Http\Middleware\EnsureUserIsActive;
use App\Http\Middleware\RoleMiddleware;
use Illuminate\Support\Facades\Route;
Route::middleware(['auth',EnsureUserIsActive::class,RoleMiddleware::class.':admin'])->get('/admin/auditoria',[AuditController::class,'index'])->name('admin.audit.index');
