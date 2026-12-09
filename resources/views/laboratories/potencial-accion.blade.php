@extends('layouts.app')
@section('title','Potencial de acción - INUDI NeuroLab')
@push('styles')
<link rel="stylesheet" href="{{ asset('neurolab/action-potential.css') }}">
@endpush
@section('content')
<main class="container" id="ap-lab">
<a href="{{ route('labs.index') }}">← Biblioteca científica</a>
<p class="accent">NEUROFISIOLOGÍA · 20 MIN</p><h1>Potencial de acción interactivo</h1>
<p class="muted">Modelo educativo fenomenológico: voltajes y tiempos ilustrativos, no una simulación biofísica calibrada ni una medición clínica.</p>
<div class="ap-grid"><section class="card"><h2>Potencial de membrana</h2><svg id="ap-graph" viewBox="0 0 720 330" role="img" aria-label="Gráfico de voltaje de membrana en función del tiempo"></svg><p id="ap-summary" role="status"></p><button class="btn" id="ap-play" type="button">Reproducir</button> <button class="btn" id="ap-pause" type="button">Pausar</button> <button class="btn" id="ap-reset" type="button">Reiniciar</button><label for="ap-time">Tiempo de exploración: <output id="ap-t"></output></label><input type="range" id="ap-time" min="0" max="20" step="0.05" value="0"></section>
<aside class="card"><h2>Estímulos</h2><label for="ap-strength">Intensidad relativa: <output id="ap-s"></output></label><input id="ap-strength" type="range" min="0" max="100" value="70"><label for="ap-second"><input id="ap-second" type="checkbox"> Aplicar segundo estímulo</label><label for="ap-delay">Intervalo entre estímulos: <output id="ap-d"></output></label><input id="ap-delay" type="range" min="0.5" max="10" step="0.5" value="2"><p class="muted">Umbral didáctico: 50 unidades; durante el periodo relativo: 80 unidades. No son intensidades físicas.</p><h2 id="ap-phase"></h2><div class="metric" id="ap-v"></div><p id="ap-explain"></p><p id="ap-outcome"></p></aside></div>
<section class="card ap-section"><h2>Actividad guiada</h2><ol><li>Compare un estímulo de 30 con uno de 70 unidades. ¿Cuál alcanza el umbral?</li><li>Compare 70 y 100 unidades: observe que el pico del potencial de acción no aumenta.</li><li>Active el segundo estímulo y compare intervalos de 1, 3 y 7 ms.</li><li>Compare intensidades de 70 y 90 a un intervalo de 3 ms. Explique la diferencia.</li></ol><p>El periodo refractario absoluto impide otro potencial de acción; durante el relativo puede requerirse un estímulo más intenso. Los intervalos dependen del tipo de célula.</p></section>
<section class="card ap-section"><h2>Autoevaluación formativa</h2><form id="ap-quiz">
@foreach([['¿Qué ocurre con un estímulo subumbral?', ['Siempre genera un potencial de acción','Puede generar una respuesta graduada sin potencial de acción','El potencial alcanza siempre +30 mV']], ['¿Qué flujo predomina en la despolarización rápida típica?', ['Entrada de Na+','Salida de Na+','Entrada de K+']], ['¿Qué contribuye a la repolarización?', ['Entrada de Na+ sostenida','Salida de K+ e inactivación de canales de Na+','Cierre de todos los canales']], ['¿Puede un estímulo intenso generar otro potencial durante el periodo absoluto?', ['Sí, siempre','Solo si dura más','No']]] as $i=>$q)
<fieldset><legend>{{ $i+1 }}. {{ $q[0] }}</legend>@foreach($q[1] as $j=>$option)<label><input type="radio" name="q{{ $i }}" value="{{ $j }}" required> {{ $option }}</label>@endforeach<p id="ap-feedback-{{ $i }}" aria-live="polite"></p></fieldset>
@endforeach
<button class="btn" type="submit">Comprobar respuestas</button> <button class="btn" type="reset">Reiniciar</button><p id="ap-score" role="status"></p></form><p class="muted">No registra calificaciones oficiales.</p></section>
<section class="card ap-section"><h2>Lectura científica</h2><p>OpenStax. Anatomy and Physiology 2e. <a href="https://openstax.org/books/anatomy-and-physiology-2e/pages/12-4-the-action-potential" target="_blank" rel="noopener noreferrer">12.4 The Action Potential</a>.</p></section>
@include('laboratories.partials.visual365', ['visual365Id' => 'potencial'])
</main>
@endsection
@push('scripts')
<script src="{{ asset('neurolab/action-potential.js') }}" defer></script>
@endpush
