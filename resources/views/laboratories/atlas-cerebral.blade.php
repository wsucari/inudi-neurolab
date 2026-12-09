@extends('layouts.app')
@section('title','Atlas cerebral 3D - INUDI NeuroLab')
@push('styles')
<link rel="stylesheet" href="{{ asset('neurolab/atlas.css') }}">
@endpush
@section('content')
<main class="container" id="atlas-neurolab">
<a href="{{ route('labs.index') }}">← Biblioteca científica</a>
<p class="accent">LAB-002 · NEUROANATOMÍA · 25 MIN</p>
<h1>Atlas cerebral interactivo 3D</h1>
<p class="muted">Modelo geométrico didáctico, no a escala ni derivado de imágenes médicas. Los límites y pliegues son aproximados.</p>
<div class="atlas-grid"><section class="card">
<div class="atlas-tools"><button type="button" class="btn" data-view="left">Lateral izquierda</button><button type="button" class="btn" data-view="right">Lateral derecha</button><button type="button" class="btn" data-view="top">Superior</button><button type="button" class="btn" data-view="front">Anterior</button><button type="button" class="btn" data-view="reset">Restablecer</button></div>
<div id="atlas-canvas" aria-label="Modelo cerebral tridimensional" role="img"></div><p id="atlas-status" role="status">Cargando modelo 3D…</p>
<div class="atlas-tools"><button class="btn" type="button" data-hemi="both">Ambos hemisferios</button><button class="btn" type="button" data-hemi="left">Solo izquierdo</button><button class="btn" type="button" data-hemi="right">Solo derecho</button><button class="btn" type="button" id="atlas-zoom-in">Acercar +</button><button class="btn" type="button" id="atlas-zoom-out">Alejar −</button></div>
<p class="muted">Arrastre para rotar; rueda para acercar. Seleccione una región en el modelo o mediante los botones.</p>
</section><aside class="card"><h2>Explorar regiones</h2><div id="atlas-regions" class="atlas-regions"></div><h2 id="atlas-name">Seleccione una región</h2><p id="atlas-location"></p><p id="atlas-function"></p><p id="atlas-learning" class="muted"></p><p class="muted">Las funciones complejas dependen de redes distribuidas; ningún lóbulo aprende de manera aislada.</p></aside></div>
<section class="card atlas-quiz"><h2>Autoevaluación formativa</h2><form id="atlas-quiz">
<fieldset><legend>1. ¿Qué lóbulo contiene la corteza visual primaria?</legend><label><input type="radio" name="q1" value="frontal" required> Frontal</label><label><input type="radio" name="q1" value="occipital"> Occipital</label><label><input type="radio" name="q1" value="temporal"> Temporal</label></fieldset>
<fieldset><legend>2. ¿Qué estructura contribuye a la coordinación y ajuste del movimiento?</legend><label><input type="radio" name="q2" value="cerebelo" required> Cerebelo</label><label><input type="radio" name="q2" value="parietal"> Parietal</label></fieldset>
<fieldset><legend>3. ¿Qué región contiene centros importantes para la regulación respiratoria?</legend><label><input type="radio" name="q3" value="frontal" required> Frontal</label><label><input type="radio" name="q3" value="tronco"> Tronco encefálico</label></fieldset>
<button class="btn" type="submit">Comprobar respuestas</button> <button class="btn" type="reset">Reiniciar</button><p id="atlas-score" role="status"></p></form><p class="muted">No genera calificaciones oficiales. Las respuestas se pueden registrar como evidencia formativa.</p></section>
<section class="card atlas-quiz"><h2>Referencia científica</h2><p>OpenStax. Anatomy and Physiology 2e, sección 13.2: <a href="https://openstax.org/books/anatomy-and-physiology-2e/pages/13-2-the-central-nervous-system" rel="noopener noreferrer" target="_blank">The Central Nervous System</a>. Modelo original simplificado de INUDI NeuroLab.</p></section>
</main>
@endsection
@push('scripts')
@vite('resources/js/app.js')
@endpush
