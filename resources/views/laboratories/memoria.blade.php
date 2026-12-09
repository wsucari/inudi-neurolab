@extends('layouts.app')
@section('title','Memoria y aprendizaje - INUDI NeuroLab')
@push('styles')
<link rel="stylesheet" href="{{ asset('neurolab/memory.css') }}">
@endpush
@section('content')
<main class="container" id="memory-lab">
<a href="{{ route('labs.index') }}">← Biblioteca científica</a>
<p class="accent">NEUROCIENCIA COGNITIVA · 35 MIN</p><h1>Memoria y aprendizaje</h1>
<p>Prácticas educativas originales. No son instrumentos clínicos ni pruebas psicométricas validadas. Los datos permanecen en esta página hasta que se exporten o se cierre.</p>
<section class="card"><h2>Fundamentos</h2><p>La memoria de trabajo permite mantener y manipular información durante una tarea. El reconocimiento exige distinguir estímulos estudiados de nuevos. La recuperación repetida y la retroalimentación permiten observar cambios en el rendimiento, sin demostrar por sí solos cambios neuronales.</p></section>
<section class="card"><h2>1. Seleccionar práctica</h2><label for="mem-mode">Modalidad</label><select id="mem-mode"><option value="direct">Dígitos directos</option><option value="reverse">Dígitos inversos</option><option value="visual">Reconocimiento visual</option><option value="pairs">Aprendizaje asociativo y retención</option></select><p id="mem-instructions"></p><button class="btn" id="mem-start" type="button">Iniciar práctica</button> <button class="btn" id="mem-cancel" type="button" disabled>Cancelar</button></section>
<section class="card mem-stage"><h2 id="mem-phase">Preparado</h2><div id="mem-stimulus" aria-live="polite">—</div><form id="mem-answer" hidden><label for="mem-input">Respuesta</label><input id="mem-input" autocomplete="off" maxlength="30"><button class="btn" type="submit">Responder</button></form><div id="mem-choices"></div><p id="mem-status" role="status"></p></section>
<section class="card"><h2>2. Resultados de la sesión</h2><p id="mem-summary" role="status">Sin ensayos registrados.</p><svg id="mem-chart" viewBox="0 0 600 240" role="img" aria-label="Curva de aciertos en aprendizaje asociativo"></svg><div class="table-wrapper"><table><thead><tr><th>Práctica</th><th>Bloque</th><th>Ensayo</th><th>Acierto</th><th>Tiempo (ms)</th></tr></thead><tbody id="mem-results"></tbody></table></div><button class="btn" id="mem-export" type="button" disabled>Exportar CSV</button> <button class="btn" id="mem-clear" type="button">Borrar resultados</button><p class="muted">Sin nombres ni identificadores personales. Los tiempos dependen del dispositivo y navegador. Exportación voluntaria; no se envían datos al servidor.</p></section>
<section class="card"><h2>3. Interpretación y reflexión</h2><p>Compare aciertos directos e inversos bajo condiciones equivalentes. Observe la curva de aprendizaje y contraste el último bloque con el recuerdo diferido. No interprete las diferencias como diagnóstico ni como evidencia causal sin diseño apropiado.</p><h3>Lecturas científicas</h3><p>Baddeley, A. (2012). Working memory: theories, models, and controversies. <a href="https://doi.org/10.1146/annurev-psych-120710-100422">Annual Review of Psychology, 63, 1–29.</a></p><p>Roediger, H. L. y Karpicke, J. D. (2006). Test-enhanced learning. <a href="https://doi.org/10.1111/j.1467-9280.2006.01693.x">Psychological Science, 17, 249–255.</a></p></section>
@include('laboratories.partials.visual366', ['visual366Id' => 'memoria'])
</main>
@endsection
@push('scripts')
<script src="{{ asset('neurolab/memory.js') }}" defer></script>
@endpush
