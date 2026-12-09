<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Teacher\DashboardController as TeacherDashboard;
use App\Http\Controllers\Student\DashboardController as StudentDashboard;
use App\Http\Middleware\EnsureUserIsActive;
use App\Http\Middleware\RoleMiddleware;

Route::view('/', 'welcome')->name('home');

Route::get('/verificar-correo', [\App\Http\Controllers\Auth\EmailVerificationController::class,'notice'])->name('verification.notice');
Route::post('/verificar-correo/reenviar', [\App\Http\Controllers\Auth\EmailVerificationController::class,'send'])->middleware('throttle:verification-email')->name('verification.send');
Route::get('/verificar-correo/{id}/{hash}', [\App\Http\Controllers\Auth\EmailVerificationController::class,'verify'])
    ->whereNumber('id')->where('hash','[a-f0-9]{40}')->middleware(['signed','throttle:account-link'])->name('verification.verify');

Route::middleware('guest')->group(function () {
    Route::get('/recuperar-acceso', [\App\Http\Controllers\Auth\PasswordResetController::class, 'request'])->name('password.request');
    Route::post('/recuperar-acceso', [\App\Http\Controllers\Auth\PasswordResetController::class, 'email'])->middleware('throttle:password-email')->name('password.email');
    Route::get('/restablecer-contrasena/{token}', [\App\Http\Controllers\Auth\PasswordResetController::class, 'reset'])->middleware('throttle:account-link')->name('password.reset');
    Route::post('/restablecer-contrasena', [\App\Http\Controllers\Auth\PasswordResetController::class, 'update'])->middleware('throttle:password-reset')->name('password.update');
    Route::get('/login', [LoginController::class, 'show'])->name('login');

    Route::post('/login', [LoginController::class, 'login'])
        ->middleware('throttle:login')->name('login.store');

    Route::get('/registro-docente', [RegisterController::class, 'show'])
        ->name('register');

    Route::post('/registro-docente', [RegisterController::class, 'store'])
        ->middleware('throttle:registration')->name('register.store');
});

Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')->name('logout');

Route::middleware(['auth', EnsureUserIsActive::class])->group(function () {
    Route::get('/dashboard', function () {
        return match (auth()->user()->role) {
            'admin' => redirect()->route('admin.dashboard'),
            'teacher' => redirect()->route('teacher.dashboard'),
            'student' => redirect()->route('student.dashboard'),
            default => abort(403),
        };
    })->name('dashboard');

    Route::middleware(RoleMiddleware::class.':admin')
        ->prefix('admin')->name('admin.')->group(function () {
            Route::get('/dashboard', [AdminDashboard::class, 'index'])
                ->name('dashboard');

            Route::patch('/teachers/{user}/status',
                [AdminDashboard::class, 'updateStatus'])
                ->name('teachers.status');
        });

    Route::get('/teacher/dashboard', [TeacherDashboard::class, 'index'])
        ->middleware(RoleMiddleware::class.':teacher')
        ->name('teacher.dashboard');

    Route::get('/student/dashboard', [StudentDashboard::class, 'index'])
        ->middleware(RoleMiddleware::class.':student')
        ->name('student.dashboard');
});
require __DIR__.'/neurolab-academic.php';

require __DIR__.'/neurolab-imports.php';

// Módulo de activación y administración estudiantil.
require __DIR__.'/neurolab-activation.php';

/*
|--------------------------------------------------------------------------
| Módulo 05. Biblioteca científica de laboratorios
|--------------------------------------------------------------------------
|
| Rutas de exploración científica, actividades interactivas
| y recursos de aprendizaje neuroeducativo.
|
*/

require __DIR__.'/neurolab-library.php'; 

/*
|--------------------------------------------------------------------------
| Módulo 19. Asignación de laboratorios científicos
|--------------------------------------------------------------------------
|
| Permite a los docentes asignar laboratorios a sus aulas
| y a los estudiantes consultar sus actividades académicas.
|
*/

require __DIR__.'/neurolab-assignments.php';

/*
|--------------------------------------------------------------------------
| Módulo 20. Registro institucional de prácticas y resultados
|--------------------------------------------------------------------------
|
| Gestiona los intentos académicos, las entregas de evidencias,
| el historial estudiantil y la consulta de resultados por
| parte de los docentes responsables de cada aula.
|
*/

require __DIR__.'/neurolab-attempts.php';

/*
|--------------------------------------------------------------------------
| Módulo 21. Seguimiento individual del estudiante
|--------------------------------------------------------------------------
|
| Permite consultar indicadores de progreso académico,
| actividades entregadas, pendientes y control de intentos.
|
*/

require __DIR__.'/neurolab-progress.php';

/*
|--------------------------------------------------------------------------
| Módulo 22. Banco de preguntas
|--------------------------------------------------------------------------
|
| Permite a los docentes crear, editar, consultar y archivar
| preguntas asociadas con los laboratorios científicos.
|
*/

require __DIR__.'/neurolab-questions.php';  

/*
|--------------------------------------------------------------------------
| Módulo 23. Importación masiva de preguntas mediante Excel
|--------------------------------------------------------------------------
|
| Permite descargar plantillas, validar archivos Excel,
| previsualizar preguntas y confirmar su incorporación
| al banco personal del docente.
|
*/

require __DIR__.'/neurolab-question-import.php';

/*
|--------------------------------------------------------------------------
| Módulo 24. Motor de evaluaciones automatizadas
|--------------------------------------------------------------------------
|
| Permite crear evaluaciones, seleccionar preguntas,
| controlar intentos, registrar respuestas y calcular
| los puntajes de las preguntas objetivas.
|
*/

require __DIR__.'/neurolab-exams.php';

/*
|--------------------------------------------------------------------------
| Módulo 25. Calificaciones y retroalimentación académica
|--------------------------------------------------------------------------
|
| Permite revisar respuestas abiertas, consolidar puntajes,
| calcular calificaciones vigesimales y publicar resultados
| para su consulta individual por los estudiantes.
|
*/

require __DIR__.'/neurolab-grades.php';

/*
|--------------------------------------------------------------------------
| Módulo 26. Panel de seguimiento docente
|--------------------------------------------------------------------------
|
| Permite consultar indicadores académicos por aula,
| prácticas entregadas, evaluaciones, calificaciones
| y seguimiento individual de los estudiantes.
|
*/

require __DIR__.'/neurolab-analytics.php';

/*
|--------------------------------------------------------------------------
| Módulo 27. Protocolos de investigación científica
|--------------------------------------------------------------------------
|
| Gestiona protocolos, diseños metodológicos, grupos,
| participantes seudonimizados, consentimiento informado
| y mediciones cuantitativas de investigación.
|
*/

require __DIR__.'/neurolab-research.php';

/*
|--------------------------------------------------------------------------
| Módulo 28. Procesamiento estadístico científico
|--------------------------------------------------------------------------
|
| Permite analizar los datos registrados en los protocolos
| de investigación, calcular estadísticos descriptivos,
| pruebas inferenciales y exportar bases de datos.
|
*/

require __DIR__.'/neurolab-research-stats.php';

/*
|--------------------------------------------------------------------------
| Módulo 29. Reportes académicos y científicos
|--------------------------------------------------------------------------
|
| Permite generar reportes académicos por aula, informes
| científicos de investigación, reportes individuales,
| exportaciones CSV y documentos imprimibles.
|
*/

require __DIR__.'/neurolab-reports.php';

/*
|--------------------------------------------------------------------------
| Módulo 30. Auditoría institucional y seguridad
|--------------------------------------------------------------------------
|
| Permite consultar los registros de solicitudes,
| operaciones académicas y eventos institucionales.
|
*/

require __DIR__.'/neurolab-audit.php';
// Modulo 33: atlas avanzado.
require __DIR__.'/neurolab-atlas-advanced.php';
require __DIR__.'/neurolab-stats46.php';
require __DIR__.'/neurolab-assistant47.php';

require __DIR__.'/neurolab-atlas331.php';

require __DIR__.'/neurolab-atlas332.php';
