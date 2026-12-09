@extends('layouts.app')
@section('title', 'Sinapsis y neurotransmisores - INUDI NeuroLab')
@push('styles')
<link rel="stylesheet" href="{{ \App\Services\Neurolab\Assets::url('neurolab/synapse.css') }}">
@endpush
@section('content')
<main class="container" id="syn-lab">
    <a href="{{ route('labs.index') }}">← Biblioteca científica</a>
    <p class="accent">NEUROFISIOLOGÍA · 25 MIN</p>
    <h1>Sinapsis y neurotransmisores</h1>
    <p class="muted">Modelo conceptual de una sinapsis química. No reproduce una célula real ni predice efectos farmacológicos.</p>
    @include('laboratories.partials.visual361', ['visualMode' => 'synapse'])
<div class="syn-grid">
        <section class="card">
            <h2>Transmisión sináptica</h2>
            <svg id="syn-diagram" viewBox="0 0 640 420" role="img" aria-label="Terminal presináptica, vesículas, hendidura y receptores postsinápticos">
                <defs><linearGradient id="syn-pre" x2="0" y2="1"><stop stop-color="#254b68"/><stop offset="1" stop-color="#183247"/></linearGradient></defs>
                <path d="M260 20H380V64Q530 100 540 220Q540 239 510 239H130Q100 239 100 220Q110 100 260 64Z" fill="url(#syn-pre)" stroke="#75c7e9" stroke-width="3"/>
                <text x="320" y="48" text-anchor="middle">Axón presináptico</text>
                <text x="320" y="105" text-anchor="middle">Terminal presináptica</text>
                <g id="syn-vesicles"></g>
                <g id="syn-calcium"></g>
                <rect x="100" y="231" width="440" height="12" rx="6" fill="#75c7e9"/>
                <text x="12" y="278">Hendidura</text>
                <g id="syn-particles"></g>
                <path d="M100 312H540V390Q320 423 100 390Z" fill="#203b54" stroke="#75c7e9" stroke-width="2"/>
                <g id="syn-receptors"></g>
                <text x="320" y="378" text-anchor="middle">Célula postsináptica</text>
                <g id="syn-signal"></g>
            </svg>
            <p class="muted">Esquema original, no a escala. Las partículas son símbolos de cantidades relativas.</p>
            <div class="syn-controls"><button class="btn" id="syn-play" type="button">Estimular / reproducir</button><button class="btn" id="syn-pause" type="button">Pausar</button><button class="btn" id="syn-reset" type="button">Reiniciar</button></div>
            <label for="syn-time">Tiempo ilustrativo: <output id="syn-t"></output></label><input id="syn-time" type="range" min="0" max="60" step="0.2" value="0">
            <h3 id="syn-phase" aria-live="polite"></h3><p id="syn-explain"></p>
        </section>
        <aside class="card">
            <h2>Variables de exploración</h2>
            <label for="syn-type">Neurotransmisor y receptor</label><select id="syn-type"><option value="glu">Glutamato · AMPA</option><option value="gaba">GABA · GABA-A</option><option value="ach">Acetilcolina · nicotínico</option></select>
            <p id="syn-type-info" class="muted"></p>
            <label for="syn-ca">Disponibilidad de canales de Ca²⁺: <output id="syn-ca-out"></output></label><input id="syn-ca" type="range" min="0" max="100" value="80">
            <label for="syn-rec">Receptores disponibles: <output id="syn-rec-out"></output></label><input id="syn-rec" type="range" min="0" max="100" value="80">
            <label for="syn-clear">Velocidad relativa de eliminación: <output id="syn-clear-out"></output></label><input id="syn-clear" type="range" min="0" max="100" value="50">
            <p class="muted">Los porcentajes son parámetros del modelo, no medidas biológicas.</p>
            <div class="syn-metrics"><div><small>Liberación relativa</small><strong id="syn-release"></strong></div><div><small>Ocupación relativa</small><strong id="syn-bound"></strong></div><div><small>Voltaje ilustrativo</small><strong id="syn-voltage"></strong></div></div>
            <p id="syn-outcome"></p>
        </aside>
    </div>
    <section class="card syn-section"><h2>Respuesta postsináptica</h2><svg id="syn-graph" viewBox="0 0 720 260" role="img" aria-label="Gráfica del potencial postsináptico en función del tiempo"></svg><p class="muted">Reposo de referencia: −70 mV. Se representa una respuesta graduada; no se simula un potencial de acción postsináptico. La inhibición también puede ocurrir sin hiperpolarización.</p></section>
    <section class="card syn-section"><h2>Práctica guiada</h2><ol><li>Compare glutamato AMPA y GABA-A manteniendo los demás controles constantes.</li><li>Reduzca los canales de calcio a cero y observe la liberación.</li><li>Reduzca los receptores a cero y observe la diferencia entre liberación y respuesta.</li><li>Compare eliminación lenta y rápida en la gráfica.</li><li>Seleccione acetilcolina nicotínica y explique por qué el efecto depende del receptor.</li></ol></section>
    <section class="card syn-section"><h2>Autoevaluación formativa</h2><form id="syn-quiz">
    @foreach([
        ['¿Qué ion desencadena la exocitosis en la terminal presináptica?', ['Ca²⁺','Cl⁻','K⁺']],
        ['Si se liberan neurotransmisores pero no existen receptores compatibles, ¿qué ocurre en este modelo?', ['Aumenta el voltaje siempre','No se produce la respuesta postsináptica modelada','Se genera siempre un potencial de acción']],
        ['¿Qué receptor se utiliza para representar una respuesta excitatoria glutamatérgica?', ['GABA-A','AMPA','Nicotínico de acetilcolina']],
        ['¿Qué efecto tiene acelerar la eliminación en este modelo?', ['Prolonga la respuesta','No cambia nada','Acorta la disponibilidad del neurotransmisor']],
        ['¿El efecto de un neurotransmisor depende del receptor?', ['Sí, también de las condiciones celulares','No, siempre es idéntico','Solo depende del tamaño de la neurona']]
    ] as $i => $q)
        <fieldset><legend>{{ $i+1 }}. {{ $q[0] }}</legend>@foreach($q[1] as $j => $option)<label><input type="radio" name="q{{ $i }}" value="{{ $j }}" required> {{ $option }}</label>@endforeach<p id="syn-feedback-{{ $i }}" aria-live="polite"></p></fieldset>
    @endforeach
    <button class="btn" type="submit">Comprobar respuestas</button> <button class="btn" type="reset">Reiniciar evaluación</button><p id="syn-score" role="status"></p></form><p class="muted">No registra calificaciones oficiales.</p></section>
    <section class="card syn-section"><h2>Fundamentación científica</h2><p>La entrada de calcio favorece la fusión vesicular; el mensajero liberado interactúa con receptores de la célula diana. La eliminación puede incluir recaptación neuronal o glial y, según el neurotransmisor, degradación enzimática.</p><p>OpenStax. Anatomy and Physiology 2e. <a href="https://openstax.org/books/anatomy-and-physiology-2e/pages/12-5-communication-between-neurons" target="_blank" rel="noopener noreferrer">12.5 Communication Between Neurons</a>.</p></section>
</main>
@include('laboratories.partials.evidence362', ['evidenceIds' => array (
  0 => 'vesiculas',
)] )
@endsection
@push('scripts')
<script src="{{ asset('neurolab/synapse.js') }}" defer></script>
@endpush

@push('scripts')
@vite('resources/js/app.js')
@endpush
