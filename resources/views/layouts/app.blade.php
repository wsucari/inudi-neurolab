<!DOCTYPE html>
<html lang="es">

<head>

    {{-- ======================================================
         CONFIGURACIÓN GENERAL DEL DOCUMENTO
         ====================================================== --}}

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <meta name="description"
          content="INUDI NeuroLab - Laboratorio universitario virtual de neuroeducación">

    <meta name="theme-color" content="#07111f">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @php
        $nlModule = \App\Services\Neurolab\LabCatalog::currentSlug(request());
    @endphp
    @if($nlModule && ($nlContract = \App\Services\Neurolab\AutoevaluationQuestions::contract($nlModule)))
        <script type="application/json" id="nl-evidence-contract">{!! json_encode($nlContract, JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_THROW_ON_ERROR) !!}</script>
        <meta name="neurolab-attempt" content="{{ request()->integer('attempt') ?: '' }}">
    @endif
    @auth
        @if(auth()->user()->role === 'student' && Route::has('student.autoevaluations.store'))
            <meta name="neurolab-autoevaluation-url" content="{{ route('student.autoevaluations.store') }}">
        @endif
    @endauth

    <script>
        (() => {
            const themes = ['light', 'dark', 'tech'];
            let theme = 'tech';
            try {
                const saved = localStorage.getItem('inudi-neurolab-theme');
                if (themes.includes(saved)) theme = saved;
            } catch (_) {}
            document.documentElement.dataset.theme = theme;
        })();
    </script>

    {{-- Título dinámico de cada módulo --}}
    <title>@yield('title', 'INUDI NeuroLab')</title>

    {{-- Hoja de estilos general del sistema --}}
    <link rel="stylesheet"
          href="{{ \App\Services\Neurolab\Assets::url('neurolab/neurolab.css') }}">

    {{-- Estilos adicionales de cada módulo científico --}}
    <link rel="stylesheet" href="{{ \App\Services\Neurolab\Assets::url('neurolab/shell.css') }}">
    @stack('styles')
    <link rel="stylesheet" href="{{ \App\Services\Neurolab\Assets::url('neurolab/themes.css') }}">
    <link rel="stylesheet" href="{{ \App\Services\Neurolab\Assets::url('neurolab/workspace.css') }}">

</head>

<body>

@php
    // Navegación declarativa por rol; la autorización permanece en las rutas.
    $nlUser = auth()->user();
    $nlRole = $nlUser?->role;
    $nlGroups = [
        'admin' => [
            'Inicio' => [
                'admin.dashboard' => 'Administración',
            ],
            'Gestión institucional' => [
                'admin.academic.index' => 'Catálogo académico',
                'admin.imports.index' => 'Solicitudes de matrícula',
                'admin.students.index' => 'Estudiantes',
            ],
            'Seguridad' => [
                'admin.audit.index' => 'Auditoría institucional',
                'admin.scientific-reviews.index' => 'Revisión científica',
            ],
        ],
        'teacher' => [
            'Inicio' => [
                'teacher.dashboard' => 'Panel docente',
            ],
            'Gestión académica' => [
                'teacher.classrooms.index' => 'Mis aulas',
                'teacher.imports.index' => 'Importar estudiantes',
                'teacher.analytics.index' => 'Seguimiento académico',
            ],
            'Laboratorios' => [
                'teacher.assignments.index' => 'Asignar laboratorios',
                'teacher.attempts.index' => 'Resultados de prácticas',
            ],
            'Evaluación' => [
                'teacher.questions.index' => 'Banco de preguntas',
                'teacher.question-import.index' => 'Importar preguntas',
                'teacher.exams.index' => 'Evaluaciones',
                'teacher.grades.index' => 'Calificaciones',
            ],
            'Investigación y reportes' => [
                'teacher.research.index' => 'Investigación científica',
                'teacher.research-stats.index' => 'Estadística científica',
                'teacher.reports.index' => 'Reportes académicos y científicos',
            ],
        ],
        'student' => [
            'Inicio' => [
                'student.dashboard' => 'Mi laboratorio',
            ],
            'Mi aprendizaje' => [
                'student.classrooms.index' => 'Mis aulas',
                'student.assignments.index' => 'Mis prácticas',
                'student.attempts.index' => 'Mis resultados',
                'student.progress.index' => 'Mi progreso',
            ],
            'Evaluación' => [
                'student.exams.index' => 'Mis evaluaciones',
                'student.grades.index' => 'Mis calificaciones',
                'student.reports.index' => 'Mi reporte académico',
            ],
        ],
    ];
    $nlRoleLabels = ['admin' => 'Administrador', 'teacher' => 'Docente', 'student' => 'Estudiante'];
@endphp

<a class="nl-skip" href="#nl-content">Ir al contenido principal</a>
<header class="nl-header">
    <a href="{{ route('home') }}" class="nl-brand" aria-label="INUDI NeuroLab, inicio">
        <span class="nl-mark" aria-hidden="true"><svg viewBox="0 0 32 32" width="30" height="30" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M7 8l9 8 9-8M7 24l9-8 9 8"/><circle cx="7" cy="8" r="3"/><circle cx="25" cy="8" r="3"/><circle cx="7" cy="24" r="3"/><circle cx="25" cy="24" r="3"/><circle cx="16" cy="16" r="4"/></svg></span>
        <span>INUDI <strong>NeuroLab</strong><small>Laboratorio universitario</small></span>
    </a>
    <label class="nl-theme-control" for="nl-theme">
        <span>Tema</span>
        <select id="nl-theme" aria-label="Tema visual">
            <option value="light">Claro</option>
            <option value="dark">Oscuro</option>
            <option value="tech">Azul tecnológico</option>
        </select>
    </label>
    @auth
        <div class="nl-account">
            <a href="{{ route($nlUser->hasVerifiedEmail() ? 'dashboard' : 'verification.notice') }}" class="nl-user">{{ $nlUser->name }}<small>{{ $nlRoleLabels[$nlRole] ?? 'Usuario' }}</small></a>
            <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit" class="nl-logout">Cerrar sesión</button></form>
        </div>
        <button type="button" class="nl-toggle" aria-controls="nl-sidebar" aria-expanded="true" hidden>Menú</button>
    @else
        <div class="nl-account"><a href="{{ route('login') }}">Ingresar</a><a href="{{ route('register') }}" class="btn">Registro docente</a></div>
    @endauth
</header>
<div class="nl-shell {{ $nlUser ? 'nl-authenticated' : 'nl-guest' }}">
    @auth
        <aside id="nl-sidebar" class="nl-sidebar">
            <nav class="nl-nav" aria-label="Menú principal">
                @if($nlUser->status === 'active' && $nlUser->hasVerifiedEmail())
                    @foreach($nlGroups[$nlRole] ?? [] as $nlGroup => $nlLinks)
                        @php
                            // Solo se muestran rutas instaladas.
                            $nlAvailable = array_filter($nlLinks, fn($label, $name) => Route::has($name), ARRAY_FILTER_USE_BOTH);
                        @endphp
                        @if($nlAvailable)
                            <section class="nl-nav-group">
                                <h2>{{ $nlGroup }}</h2>
                                @foreach($nlAvailable as $nlRoute => $nlLabel)
                                    @php
                                        $nlPattern = str_ends_with($nlRoute, '.index') ? substr($nlRoute, 0, -5).'*' : $nlRoute;
                                        $nlCurrent = request()->routeIs($nlPattern);
                                    @endphp
                                    <a href="{{ route($nlRoute) }}" @if($nlCurrent) aria-current="page" @endif><span class="nl-dot" aria-hidden="true"></span>{{ $nlLabel }}</a>
                                @endforeach
                            </section>
                        @endif
                    @endforeach
                    @if(isset($nlGroups[$nlRole]) && Route::has('labs.index'))
                        <section class="nl-nav-group"><h2>Recursos científicos</h2><a href="{{ route('labs.index') }}" @if(request()->routeIs('labs.*')) aria-current="page" @endif><span class="nl-dot" aria-hidden="true"></span>Biblioteca científica</a>@if(Route::has('atlas.advanced.index'))<a href="{{ route('atlas.advanced.index') }}" @if(request()->routeIs('atlas.advanced.*')) aria-current="page" @endif><span class="nl-dot" aria-hidden="true"></span>Atlas cerebral avanzado</a>@endif</section>
                    @endif
                @elseif($nlUser->status === 'active')
                    <p class="nl-status">Confirme su correo para acceder.</p>
                    <a href="{{ route('verification.notice') }}">Verificar correo</a>
                @else
                    <p class="nl-status">Cuenta sin acceso activo.</p>
                @endif
            </nav>
        </aside>
    @endauth
    <div class="nl-workspace" id="nl-content" tabindex="-1" role="region" aria-label="Contenido principal">



    {{-- ======================================================
         09. MENSAJES DE CONFIRMACIÓN
         ====================================================== --}}

    @if(session('success'))

        <div class="container alert success" role="status">

            {{ session('success') }}

        </div>

    @endif


    {{-- ======================================================
         10. MENSAJES DE ADVERTENCIA
         ====================================================== --}}

    @if(session('warning'))

        <div class="container alert" role="alert">

            {{ session('warning') }}

        </div>

    @endif


    {{-- ======================================================
         11. MENSAJES DE ERROR
         ====================================================== --}}

    @if(session('error'))

        <div class="container alert error" role="alert">

            {{ session('error') }}

        </div>

    @endif


    {{-- ======================================================
         12. ERRORES DE VALIDACIÓN DE FORMULARIOS
         ====================================================== --}}

    @if($errors->any())

        <div class="container alert error" role="alert">

            <strong>
                Verifique la información ingresada:
            </strong>

            <ul>

                @foreach($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

    @endif


    {{-- ======================================================
         13. CONTENIDO DINÁMICO DE LOS MÓDULOS
         ======================================================

         Cada vista Blade incorpora aquí su contenido
         mediante una sección denominada content.

         Secciones principales:

         - Administración.
         - Gestión académica.
         - Gestión de aulas.
         - Importación de estudiantes.
         - Biblioteca científica.
         - Atlas cerebral.
         - Simulaciones neurofisiológicas.
         - Experimentos cognitivos.
         - Asignación de laboratorios.
         - Prácticas estudiantiles.
         - Registro institucional de intentos y resultados.
         - Seguimiento individual del estudiante.
         - Banco de preguntas.
         - Importación de preguntas mediante Excel.
         - Evaluaciones.
         - Calificaciones.
         - Seguimiento académico por aula.
         - Protocolos de investigación científica.
         - Procesamiento estadístico y exportación de datos científicos.

         ====================================================== --}}

    @yield('content')
    @if($nlModule)
        @php
            $nlReview = \App\Services\Neurolab\ScientificReview::state($nlModule);
        @endphp
        <aside class="nl-supplement" aria-label="Estado de revisión del contenido"><strong>{{ $nlReview['status']==='reviewed' ? 'Revisión especializada documentada' : 'Revisión científica pendiente' }}</strong><p>Versión {{ substr($nlReview['version'],0,12) }}.@if($nlReview['review']?->reviewer_name) Responsable: {{ $nlReview['review']->reviewer_name }}.@endif Material educativo; no constituye diagnóstico ni instrumento validado por esta plataforma.</p></aside>
    @endif


    {{-- ======================================================
         14. PIE DE PÁGINA INSTITUCIONAL
         ====================================================== --}}

    <footer>

        <strong>INUDI NeuroLab</strong>

        <br>

        Laboratorio universitario de neuroeducación

        <br>

        INUDI Perú &copy; {{ date('Y') }}.
        Todos los derechos reservados.

    </footer>


    {{-- ======================================================
         15. SCRIPTS ESPECÍFICOS DE CADA MÓDULO
         ======================================================

         Permite incorporar JavaScript especializado:

         - Three.js.
         - WebGL.
         - Gráficos SVG interactivos.
         - Atlas cerebral tridimensional.
         - Simulaciones neuronales.
         - Experimentos cognitivos.
         - Evaluaciones interactivas.
         - Gráficos estadísticos.
         - Gestión de prácticas académicas.

         Cada módulo puede incorporar sus propios scripts
         mediante la pila de scripts de Blade.

         ====================================================== --}}

    </div> {{-- Fin del espacio de trabajo --}}
</div> {{-- Fin de la estructura general --}}
<script src="{{ \App\Services\Neurolab\Assets::url('neurolab/shell.js') }}" defer></script>
<script src="{{ \App\Services\Neurolab\Assets::url('neurolab/evidence.js') }}" defer></script>
    @stack('scripts')

</body>

</html>
