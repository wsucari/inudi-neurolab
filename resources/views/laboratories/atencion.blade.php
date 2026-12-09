@extends('layouts.app')
@section('title','Atención y percepción - INUDI NeuroLab')
@push('styles')
<link rel="stylesheet" href="{{ asset('neurolab/attention.css') }}">
@endpush
@section('content')
<main class="container" id="attention-lab">
<a href="{{ route('labs.index') }}">← Biblioteca científica</a>
<p class="accent">NEUROCIENCIA COGNITIVA · 30 MIN</p><h1>Atención y percepción</h1>
<p>Prácticas originales de aprendizaje, no instrumentos diagnósticos ni psicométricos validados. Los resultados permanecen en esta página y se exportan voluntariamente.</p>
<section class="card"><h2>1. Seleccionar tarea</h2><label for="att-mode">Modalidad</label><select id="att-mode"><option value="stroop">Stroop: color de tinta</option><option value="search">Búsqueda visual</option><option value="sustain">Atención sostenida (Go/No-Go)</option><option value="reaction">Reacción simple</option></select><p id="att-help"></p><button class="btn" id="att-start">Iniciar</button> <button class="btn" id="att-stop" disabled>Cancelar</button></section>
<section class="card"><h2 id="att-phase">Preparado</h2><div id="att-stim" aria-label="Área de estímulos"></div><div id="att-actions"></div><p id="att-status" role="status"></p></section>
<section class="card"><h2>2. Resultados</h2><div id="att-summary"></div><div class="table-wrapper"><table><thead><tr><th>Sesión</th><th>Tarea</th><th>Condición</th><th>Ensayo</th><th>Respuesta</th><th>Resultado</th><th>Latencia (ms)</th></tr></thead><tbody id="att-results"></tbody></table></div><button class="btn" id="att-export" disabled>Exportar CSV</button> <button class="btn" id="att-clear">Borrar resultados</button><p>Compare medianas de latencias correctas por condición, no mezcle tareas. Los tiempos dependen del dispositivo; perder la visibilidad de la página cancela la sesión. Los ensayos ya completados se conservan.</p></section>
<section class="card"><h2>3. Ilusión de Müller-Lyer</h2><p>Compare los segmentos horizontales. ¿Cuál parece más largo?</p><svg viewBox="0 0 400 180" width="100%" role="img" aria-label="Dos segmentos con terminaciones angulares"><g fill="none" stroke="currentColor" stroke-width="3"><path d="M100 50H300 M75 25L100 50L75 75 M325 25L300 50L325 75 M100 130H300 M125 105L100 130L125 155 M275 105L300 130L275 155"/></g><g id="att-guides" stroke="#2dd4bf" stroke-dasharray="5 4" visibility="hidden"><path d="M100 20V160 M300 20V160"/></g></svg><button class="btn" id="att-reveal">Mostrar guías de comparación</button><p id="att-illusion" role="status"></p></section>
<section class="card"><h2>4. Reflexión científica</h2><p>La interferencia Stroop puede afectar la rapidez y precisión al nombrar colores. La búsqueda visual permite comparar tamaños del conjunto. Go/No-Go combina atención e inhibición; la reacción simple mide latencia sensoriomotora, no inteligencia. Una ilusión muestra que el contexto puede modificar la percepción.</p><p>Lectura: Stroop, J. R. (1935). Studies of interference in serial verbal reactions. <a href="https://doi.org/10.1037/h0054651">Journal of Experimental Psychology, 18, 643–662.</a></p></section>
@include('laboratories.partials.visual366', ['visual366Id' => 'atencion'])
</main>
@endsection
@push('scripts')
<script src="{{ asset('neurolab/attention.js') }}" defer></script>
@endpush
