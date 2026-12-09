@extends('layouts.app')
@section('title','Funciones ejecutivas - INUDI NeuroLab')
@push('styles')
<link rel="stylesheet" href="{{ asset('neurolab/executive.css') }}">
@endpush
@section('content')
<main class="container" id="executive-lab">
<a href="{{ route('labs.index') }}">← Biblioteca científica</a>
<p class="accent">COGNICIÓN · 35 MIN</p><h1>Funciones ejecutivas</h1>
<p>Prácticas educativas originales de planificación, flexibilidad, actualización e inhibición. No son pruebas clínicas ni instrumentos estandarizados. Los resultados se mantienen en esta página; exporte antes de salir.</p>
<section class="card"><h2>1. Torre de Hanoi</h2><p>Traslade todos los discos de A a C. Solo puede mover el disco superior y nunca colocar uno mayor sobre uno menor. Seleccione la torre de origen y luego la de destino.</p><label for="ex-disks">Discos</label><select id="ex-disks"><option>3</option><option>4</option><option>5</option></select> <button class="btn" id="ex-h-start">Iniciar / reiniciar</button><div id="ex-towers" class="ex-towers"></div><p id="ex-h-status" role="status">Seleccione iniciar.</p></section>
<section class="card"><h2>2. Cambio de reglas</h2><p>Clasifique cada número según la regla visible: paridad o magnitud (menor o mayor que 5). Se comparan ensayos de repetición y cambio. El primer ensayo no pertenece a estas condiciones.</p><button class="btn" id="ex-switch">Iniciar 32 ensayos</button></section>
<section class="card"><h2>3. Memoria de trabajo N-back</h2><p>Indique si la letra coincide con la presentada N posiciones antes. Las primeras N letras se presentan sin puntuación. No se muestra el historial durante la tarea.</p><label for="ex-n">Nivel</label><select id="ex-n"><option value="1">1-back</option><option value="2" selected>2-back</option><option value="3">3-back</option></select> <button class="btn" id="ex-back">Iniciar 30 ensayos puntuables</button></section>
<section class="card"><h2>4. Interferencia Flanker</h2><p>Indique la dirección de la flecha central, ignorando las flechas laterales. Se comparan condiciones congruentes e incongruentes.</p><button class="btn" id="ex-flanker">Iniciar 32 ensayos</button></section>
<section class="card" id="ex-task"><h2 id="ex-task-title">Área de experimentación</h2><p id="ex-progress" role="status">Seleccione una tarea.</p><p id="ex-rule"></p><div id="ex-stim" aria-live="off">—</div><div id="ex-options"></div><button class="btn" id="ex-stop" disabled>Interrumpir sesión</button><p id="ex-feedback" role="status"></p></section>
<section class="card"><h2>5. Resultados locales</h2><p id="ex-summary" role="status"></p><div class="table-wrapper"><table><thead><tr><th>Sesión</th><th>Tarea</th><th>Condición</th><th>Ensayos</th><th>Aciertos</th><th>Mediana correcta (ms)</th><th>Estado</th></tr></thead><tbody id="ex-results"></tbody></table></div><button class="btn" id="ex-export" disabled>Exportar CSV</button> <button class="btn" id="ex-clear">Borrar resultados</button></section>
<section class="card"><h2>6. Reflexión formativa</h2><p>¿Qué diferencia existe entre cambiar una regla e inhibir un distractor? ¿Cómo afectan la práctica y la complejidad a los resultados? Compare precisión y latencia sin asumir que una sola tarea mide exclusivamente una función.</p><p>Referencia conceptual: Diamond, A. (2013). Executive functions. <i>Annual Review of Psychology, 64</i>, 135–168. <a href="https://doi.org/10.1146/annurev-psych-113011-143750">DOI</a>.</p><p>Las latencias dependen del dispositivo y navegador. Las tareas no proporcionan normas clínicas ni calificaciones oficiales.</p></section>
@include('laboratories.partials.visual366', ['visual366Id' => 'ejecutivas'])
</main>
@endsection
@push('scripts')
<script src="{{ asset('neurolab/executive.js') }}" defer></script>
@endpush
