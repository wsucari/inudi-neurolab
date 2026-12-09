@extends('layouts.app')
@section('title','Centro de experimentación - INUDI NeuroLab')
@push('styles')
<link rel="stylesheet" href="{{ asset('neurolab/experiment.css') }}">
@endpush
@section('content')
<main class="container" id="experiment-lab">
<a href="{{ route('labs.index') }}">← Biblioteca científica</a>
<p class="accent">EXPERIMENTACIÓN COGNITIVA · 30 MIN</p>
<h1>Centro de experimentación neuroeducativa</h1>
<p>Compare tareas de reacción simple y elección de dos alternativas. Práctica voluntaria, no diagnóstica. Los tiempos dependen del dispositivo y navegador. No se registran datos personales ni se envían resultados al servidor.</p>
<section class="card"><h2>1. Protocolo</h2>
<div class="ex-grid"><label>Ensayos por condición<select id="ex-n"><option>12</option><option selected>20</option><option>30</option></select></label><label>Orden de bloques<select id="ex-order"><option value="AB">Simple → Elección</option><option value="BA">Elección → Simple</option></select></label><label>Ventana de respuesta (ms)<select id="ex-window"><option>1000</option><option selected>2000</option><option>3000</option></select></label><label>Modalidad<select id="ex-mode"><option value="practice">Práctica (4 ensayos por condición)</option><option value="data">Registro experimental</option></select></label></div>
<p>Intervalo previo aleatorio de 900 a 2500 ms. Mantenga la misma modalidad de respuesta y el mismo dispositivo durante ambos bloques. No mezcle prácticas con registros experimentales. Hipótesis didáctica: la elección puede aumentar la latencia.</p>
<label><input type="checkbox" id="ex-consent"> Deseo realizar esta actividad voluntaria y comprendo sus límites.</label><br><button type="button" class="btn" id="ex-start">Iniciar sesión</button></section>
<section class="card"><h2>2. Ejecución</h2><p id="ex-progress" role="status">Configure el protocolo.</p><div id="ex-stim" aria-live="polite">Preparado</div><p id="ex-instruction">En reacción simple pulse responder; en elección seleccione la dirección de la flecha.</p><div class="ex-buttons"><button type="button" class="btn" id="ex-left" disabled>← Izquierda (F)</button><button type="button" class="btn" id="ex-simple" disabled>Responder (espacio)</button><button type="button" class="btn" id="ex-right" disabled>Derecha (J) →</button></div><button type="button" class="btn" id="ex-next" hidden>Continuar al siguiente bloque</button> <button type="button" class="btn" id="ex-stop" disabled>Interrumpir sesión</button><p id="ex-status" role="status"></p></section>
<section class="card"><h2>3. Análisis descriptivo</h2><p>Solo respuestas correctas contribuyen a la mediana. Diferencia = mediana de elección menos mediana simple. Se excluyen sesiones interrumpidas del contraste.</p><div class="table-wrapper"><table><thead><tr><th>Condición</th><th>Ensayos</th><th>Aciertos</th><th>Errores</th><th>Omisiones</th><th>Anticipaciones</th><th>Mediana (ms)</th></tr></thead><tbody id="ex-summary"></tbody></table></div><p id="ex-difference"></p><svg id="ex-chart" viewBox="0 0 360 170" role="img" aria-label="Medianas por condición"></svg></section>
<section class="card"><h2>4. Exportación</h2><p>El CSV incluye protocolo, condición, estímulo, respuesta, intervalo, latencia y estado de sesión. Exporte antes de salir. No contiene nombres ni DNI. Una sesión nueva sustituye la anterior previa confirmación.</p><button class="btn" id="ex-export" disabled>Descargar CSV</button> <button class="btn" id="ex-clear" disabled>Borrar resultados</button><p id="ex-export-status" role="status"></p></section>
<section class="card"><h2>5. Laboratorios complementarios</h2><p><a href="{{ route('labs.show','memoria') }}">Memoria y aprendizaje</a> · <a href="{{ route('labs.show','atencion') }}">Atención y percepción</a> · <a href="{{ route('labs.show','ejecutivas') }}">Funciones ejecutivas</a> · <a href="{{ route('labs.show','emociones') }}">Emociones y motivación</a></p><p>Las tareas son originales y no estandarizadas. Para investigación con participantes reales se requiere protocolo, consentimiento informado, revisión ética y validación del procedimiento.</p></section>
</main>
@endsection
@push('scripts')
<script src="{{ asset('neurolab/experiment.js') }}" defer></script>
@endpush
