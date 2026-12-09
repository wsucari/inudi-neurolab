@extends('layouts.app')
@section('title', 'Introducción a la neurona - INUDI NeuroLab')
@push('styles')
<link rel="stylesheet" href="{{ asset('neurolab/library.css') }}">
@endpush
@section('content')
<main class="container nl-library" id="nl-neuron">
    <a href="{{ route('labs.index') }}">← Biblioteca científica</a>
    <p class="accent">NEUROFISIOLOGÍA · ACTIVIDAD INTRODUCTORIA</p>
    <h1>Introducción a la neurona</h1>
    <p>Objetivo: distinguir dendritas, soma, axón y terminales axónicas en un esquema multipolar.</p>
    <section class="card">
        <h2>Exploración interactiva</h2>
        <p class="muted">Seleccione una estructura. Esquema original simplificado, no a escala; no simula voltajes ni tiempos biológicos.</p>
        <svg class="nl-neuron" viewBox="0 0 720 270" role="img" aria-label="Neurona multipolar esquemática con dendritas a la izquierda, soma central, axón y terminales a la derecha">
            <g data-region="dendritas" fill="none" stroke="#75c7fa" stroke-width="9" stroke-linecap="round" stroke-linejoin="round"><path d="M225 135 L145 65 L75 35 M145 65 L105 100 M225 135 L105 140 L35 110 M105 140 L35 175 M225 135 L150 215 L75 245 M150 215 L100 190"/></g>
            <g data-region="soma"><ellipse cx="240" cy="135" rx="65" ry="60" fill="#5e91c8" stroke="#a6d6ff" stroke-width="3"/><circle cx="240" cy="135" r="22" fill="#203e6e"/></g>
            <g data-region="axon" fill="none" stroke="#2dd4bf" stroke-width="12" stroke-linecap="round"><path d="M305 135 C380 120 435 150 500 135 S570 135 600 135"/></g>
            <g data-region="terminales" stroke="#f4c775" stroke-width="7" fill="#f4c775" stroke-linecap="round"><path d="M600 135 L665 70 M600 135 L685 135 M600 135 L665 200" fill="none"/><circle cx="665" cy="70" r="9"/><circle cx="685" cy="135" r="9"/><circle cx="665" cy="200" r="9"/></g>
        </svg>
        <div class="nl-parts" aria-label="Seleccionar estructura">
            <button type="button" class="btn" data-part="dendritas" aria-pressed="false">Dendritas</button>
            <button type="button" class="btn" data-part="soma" aria-pressed="false">Soma</button>
            <button type="button" class="btn" data-part="axon" aria-pressed="false">Axón</button>
            <button type="button" class="btn" data-part="terminales" aria-pressed="false">Terminales</button>
        </div>
        <p id="nl-explanation" aria-live="polite">Seleccione una estructura para conocer su función.</p>
    </section>
    <section class="card nl-quiz">
        <h2>Autoevaluación formativa</h2>
        <p class="muted">Práctica sin nota oficial. Las respuestas pueden guardarse como evidencia formativa para estudiantes autenticados.</p>
        <form id="nl-quiz">
            <fieldset><legend>1. ¿Qué estructuras reciben habitualmente señales de otras neuronas?</legend><label><input type="radio" name="q1" value="a" required> Dendritas</label><label><input type="radio" name="q1" value="b"> Terminales axónicas</label></fieldset>
            <fieldset><legend>2. ¿Dónde se encuentra el núcleo celular?</legend><label><input type="radio" name="q2" value="a" required> Axón</label><label><input type="radio" name="q2" value="b"> Soma</label></fieldset>
            <fieldset><legend>3. ¿Qué estructura conduce el potencial de acción hacia las terminales?</legend><label><input type="radio" name="q3" value="a" required> Axón</label><label><input type="radio" name="q3" value="b"> Núcleo</label></fieldset>
            <button class="btn" type="submit">Comprobar respuestas</button> <button class="btn" type="reset">Reiniciar</button>
        </form>
        <p id="nl-result" role="status"></p>
        <noscript>Active JavaScript para utilizar la autoevaluación y la selección interactiva.</noscript>
    </section>
    <section class="card"><h2>Referencia científica</h2><p>OpenStax. <em>Anatomy and Physiology 2e</em>, sección 12.2: Nervous Tissue.</p><a href="https://openstax.org/books/anatomy-and-physiology-2e/pages/12-2-nervous-tissue" rel="noopener noreferrer" target="_blank">Consultar referencia</a><p class="muted">Actividad introductoria pendiente de revisión académica institucional.</p></section>
</main>
@endsection
@push('scripts')
<script src="{{ asset('neurolab/neuron-intro.js') }}" defer></script>
@endpush
