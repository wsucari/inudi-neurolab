@extends('layouts.app')
@section('title','Neurona 3D - INUDI NeuroLab')
@push('styles')
<link rel="stylesheet" href="{{ asset('neurolab/neuron3d.css') }}">
@endpush
@section('content')
@include('laboratories.partials.visual3631', ['visualIds' => array (
  0 => 'neurona',
)] )
<main class="container" id="neuron3d">
<a href="{{ route('labs.index') }}">← Biblioteca científica</a>
<p class="accent">NEUROFISIOLOGÍA · 25 MIN</p>
<h1>Neurona tridimensional avanzada</h1>
<p class="muted">Modelo multipolar didáctico, no a escala. La animación representa la secuencia de activación axónica, no el movimiento de una partícula ni una medición fisiológica.</p>
@include('laboratories.partials.visual361', ['visualMode' => 'neuron'])
<div class="n3-grid"><section class="card">
<div class="n3-tools"><button class="btn" id="n3-reset" type="button">Restablecer vista</button><button class="btn" id="n3-play" type="button">Iniciar impulso</button><button class="btn" id="n3-stop" type="button">Detener</button></div>
<div id="n3-canvas" aria-label="Modelo neuronal 3D"></div><p id="n3-status" role="status">Cargando modelo…</p>
<label for="n3-speed">Velocidad de reproducción (no fisiológica): <output id="n3-rate">1×</output></label><input id="n3-speed" type="range" min="0.25" max="2" step="0.25" value="1">
<label><input id="n3-myelin" type="checkbox" checked> Mostrar mielina</label>
<p class="muted">Arrastre para rotar, rueda para acercar. Seleccione una estructura en el modelo o en el panel.</p>
</section><aside class="card"><h2>Explorar estructuras</h2><div id="n3-parts"></div><h2 id="n3-name">Seleccione una estructura</h2><p id="n3-desc"></p><p class="muted" id="n3-extra"></p></aside></div>
<section class="card n3-section"><h2>Actividad guiada</h2><ol><li>Identifique soma, dendritas y segmento inicial.</li><li>Oculte la mielina y observe la continuidad del axón.</li><li>Inicie la animación y observe la secuencia hacia las terminales.</li><li>Explique por qué los nodos de Ranvier contribuyen a la conducción saltatoria.</li></ol><p>En los axones mielinizados la corriente local se propaga bajo la mielina y los potenciales de acción se regeneran en los nodos. La simulación no calcula voltajes ni velocidades biológicas.</p></section>
<section class="card n3-section"><h2>Autoevaluación formativa</h2><form id="n3-quiz">
@foreach([['¿Dónde se encuentra el núcleo?', ['Soma','Nodo de Ranvier','Terminal axónica']], ['¿Qué estructura aísla eléctricamente segmentos del axón?', ['Dendrita','Mielina','Núcleo']], ['¿Dónde se regenera típicamente el potencial de acción en el axón mielinizado?', ['Vaina de mielina','Soma','Nodos de Ranvier']], ['¿Qué estructura comunica con células diana?', ['Terminales axónicas','Núcleo','Mielina']]] as $i => $q)
<fieldset><legend>{{ $i+1 }}. {{ $q[0] }}</legend>@foreach($q[1] as $j => $option)<label><input type="radio" name="q{{ $i }}" value="{{ $j }}" required> {{ $option }}</label>@endforeach<p class="n3-feedback" id="n3-feedback-{{ $i }}" aria-live="polite"></p></fieldset>
@endforeach
<button class="btn" type="submit">Comprobar</button> <button class="btn" type="reset">Reiniciar</button><p id="n3-score" role="status"></p></form><p class="muted">Práctica local; no guarda calificaciones oficiales.</p></section>
<section class="card n3-section"><h2>Lectura científica</h2><p>OpenStax, Anatomy and Physiology 2e, <a href="https://openstax.org/books/anatomy-and-physiology-2e/pages/12-2-nervous-tissue" target="_blank" rel="noopener noreferrer">12.2 Nervous Tissue</a> y <a href="https://openstax.org/books/anatomy-and-physiology-2e/pages/12-4-the-action-potential" target="_blank" rel="noopener noreferrer">12.4 The Action Potential</a>.</p></section>
</main>
@include('laboratories.partials.evidence362', ['evidenceIds' => array (
  0 => 'neurona',
)] )
@endsection
@push('scripts')
@vite('resources/js/app.js')
@endpush
