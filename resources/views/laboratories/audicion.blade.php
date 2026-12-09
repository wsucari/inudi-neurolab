@extends('layouts.app')
@section('title','Sistema auditivo humano - INUDI NeuroLab')
@push('styles')
<link rel="stylesheet" href="{{ asset('neurolab/hearing.css') }}">
@endpush
@section('content')
<main class="container" id="hearing-lab">
<a href="{{ route('labs.index') }}">← Biblioteca científica</a>
<p class="accent">SISTEMAS SENSORIALES · 30 MIN</p><h1>Sistema auditivo humano</h1>
<p class="muted">Exploración didáctica original, no a escala. No es una prueba audiométrica.</p>
@include('laboratories.partials.visual364', ['visual364Id' => 'oido'] )
<h2>1. Anatomía y transmisión mecánica</h2>
<div class="hear-grid"><section class="card">
<svg viewBox="0 0 640 350" role="img" aria-label="Esquema del oído externo, medio e interno">
<g fill="#94a3b8" font-size="15"><text x="30" y="30">Oído externo</text><text x="255" y="30">Oído medio</text><text x="445" y="30">Oído interno</text></g>
<path data-part="pabellon" d="M100 65C20 30 10 160 50 220Q80 260 106 190L93 157Q53 167 60 110Q65 85 100 100Z" fill="#e7a98e" stroke="#c77d64" stroke-width="3"/>
<path data-part="conducto" d="M90 125Q155 100 230 145L225 180Q155 150 90 160Z" fill="#b98166" stroke="#e7a98e" stroke-width="3"/>
<path data-part="timpano" d="M229 126L249 193" stroke="#73c9e9" stroke-width="9" stroke-linecap="round"/>
<path data-part="huesecillos" d="M244 152L272 113L298 140L326 112L352 150L381 150" fill="none" stroke="#f5ca76" stroke-width="11" stroke-linejoin="round" stroke-linecap="round"/>
<path data-part="ventana" d="M390 132V169" stroke="#77cba5" stroke-width="11" stroke-linecap="round"/>
<path data-part="coclea" d="M400 151C415 65 545 61 563 151C580 236 453 270 429 185C410 123 510 99 520 158C527 197 463 211 462 164C462 145 489 142 493 163" fill="none" stroke="#b6a0ec" stroke-width="22" stroke-linecap="round"/>
<path data-part="nervio" d="M545 209L620 262M552 198L625 247M539 220L614 278" stroke="#f3ca74" stroke-width="5" fill="none"/>
<path d="M315 195L366 290" stroke="#a98171" stroke-width="19" stroke-linecap="round"/>
<g fill="#cbd5e1" font-size="13"><text x="20" y="290">Pabellón</text><text x="125" y="200">Conducto</text><text x="205" y="225">Tímpano</text><text x="260" y="90">Huesecillos</text><text x="348" y="105">Ventana oval</text><text x="465" y="65">Cóclea</text><text x="510" y="300">Nervio coclear</text><text x="260" y="320">Trompa auditiva</text></g>
</svg><div class="hear-buttons" id="hear-parts"></div><h3 id="hear-part-title"></h3><p id="hear-part-info" aria-live="polite"></p></section>
<aside class="card"><h3>Ruta de la energía sonora</h3><ol><li>El pabellón recoge ondas acústicas.</li><li>El conducto las dirige al tímpano.</li><li>Martillo, yunque y estribo transmiten vibraciones.</li><li>La ventana oval transmite presión al líquido coclear.</li><li>El movimiento de la membrana basilar estimula células ciliadas.</li><li>El nervio coclear conduce señales al encéfalo.</li></ol><p class="muted">La cóclea se relaciona con la audición; el sistema vestibular participa en el equilibrio.</p></aside></div>
<h2>2. Frecuencia y amplitud</h2><div class="hear-grid"><section class="card">
<svg viewBox="0 0 640 220" role="img" aria-label="Onda sinusoidal en una ventana de 10 milisegundos"><g stroke="#294056"><path d="M40 20V180H620M40 100H620"/><path d="M156 20V180M272 20V180M388 20V180M504 20V180M620 20V180"/></g><g fill="#94a3b8" font-size="12"><text x="35" y="202">0</text><text x="150" y="202">2</text><text x="265" y="202">4</text><text x="381" y="202">6</text><text x="497" y="202">8</text><text x="595" y="202">10 ms</text></g><path id="hear-wave" fill="none" stroke="#2dd4bf" stroke-width="2"/></svg>
<p id="hear-wave-info" role="status"></p><p class="muted">Amplitud normalizada, no decibelios SPL. El tono puro representa una sola frecuencia.</p></section><aside class="card">
<label for="hear-freq">Frecuencia: <output id="hear-freq-out"></output></label><input id="hear-freq" type="range" min="0" max="100" value="43">
<label for="hear-amp">Amplitud gráfica: <output id="hear-amp-out"></output></label><input id="hear-amp" type="range" min="0" max="100" value="40">
<div class="hear-buttons"><button type="button" class="btn" id="hear-play">Escuchar tono (0,6 s)</button><button type="button" class="btn" id="hear-stop">Detener</button></div><p class="muted">Audio opcional de nivel digital bajo, no calibrado. Baje el volumen del dispositivo antes de reproducir; evite subirlo para intentar oír un tono. Puede realizar toda la actividad sin sonido.</p><p id="hear-audio" role="status"></p><button class="btn" type="button" id="hear-reset">Restablecer</button></aside></div>
<h2>3. Tonotopía de la cóclea</h2><section class="card"><svg viewBox="0 0 640 230" role="img" aria-label="Membrana basilar desenrollada con localización de frecuencia"><path d="M40 90L600 45L600 155L40 110Z" fill="#22354b" stroke="#94a3b8"/><path id="hear-envelope" fill="none" stroke="#b6a0ec" stroke-width="3"/><line id="hear-place" y1="28" y2="175" stroke="#f5ca76" stroke-width="3" stroke-dasharray="5 4"/><g font-size="14" fill="#cbd5e1"><text x="40" y="200">Base · agudos</text><text x="600" y="200" text-anchor="end">Ápice · graves</text></g></svg><p id="hear-place-info" role="status"></p><p class="muted">Mapa logarítmico conceptual y perfil de respuesta ilustrativo, no una medición de la membrana basilar. Las frecuencias altas se representan cerca de la base y las bajas cerca del ápice.</p><h3>Transducción</h3><p>La deflexión de los estereocilios modula canales mecanosensibles. Las células ciliadas internas transmiten información a fibras aferentes; las externas contribuyen a la amplificación y selectividad coclear.</p></section>
<h2>4. Vía auditiva central</h2><section class="card"><div class="hear-buttons" id="hear-path"></div><p id="hear-path-info" role="status"></p><p class="muted">Esquema de estaciones principales, con proyecciones bilaterales desde el tronco encefálico; no es una cadena exclusivamente unilateral.</p></section>
<h2>5. Prácticas guiadas y autoevaluación</h2><section class="card"><ol><li>Compare 200 y 2000 Hz: observe el número de ciclos y la posición coclear.</li><li>Mantenga la frecuencia y cambie la amplitud: compruebe que la posición de máxima respuesta no cambia en el modelo.</li><li>Seleccione cada estructura y explique su función.</li></ol><div id="hear-quiz"></div><button class="btn" type="button" id="hear-grade">Comprobar respuestas</button><p id="hear-feedback" role="status"></p><p class="muted">Evaluación formativa sin registro de notas.</p></section>
<section class="card"><h2>Referencias científicas</h2><p>OpenStax. Anatomy and Physiology 2e. <a href="https://openstax.org/books/anatomy-and-physiology-2e/pages/14-1-sensory-perception" rel="noreferrer">14.1 Sensory Perception</a> y <a href="https://openstax.org/books/anatomy-and-physiology-2e/pages/14-2-central-processing" rel="noreferrer">14.2 Central Processing</a>.</p></section>
</main>
@endsection
@push('scripts')
<script src="{{ asset('neurolab/hearing.js') }}" defer></script>
@endpush
