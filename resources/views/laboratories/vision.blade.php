@extends('layouts.app')
@section('title','Sistema visual humano - INUDI NeuroLab')
@push('styles')
<link rel="stylesheet" href="{{ \App\Services\Neurolab\Assets::url('neurolab/vision.css') }}">
@endpush
@section('content')
<main class="container" id="vision-lab">
<a href="{{ route('labs.index') }}">← Biblioteca científica</a>
<p class="accent">SISTEMAS SENSORIALES · 30 MIN</p><h1>Sistema visual humano</h1>
<p class="muted">Modelos didácticos originales, no a escala. No constituyen una prueba clínica de visión.</p>
@include('laboratories.partials.visual364', ['visual364Id' => 'ojo'] )
<h2>1. Anatomía y óptica ocular</h2>
<div class="vis-grid"><section class="card">
<svg viewBox="0 0 640 340" role="img" aria-label="Corte esquemático del ojo y trazado de rayos">
<defs><radialGradient id="vit"><stop stop-color="#25475c"/><stop offset="1" stop-color="#14293c"/></radialGradient></defs>
<path d="M540 170 L620 150 L620 190 Z" fill="#e1b779" stroke="#b38448"/>
<path d="M235 65 C400 -5 550 48 560 170 C550 292 400 345 235 275 Q115 170 235 65Z" fill="url(#vit)" stroke="#dce4ed" stroke-width="9"/>
<path d="M235 65 Q115 170 235 275 Q177 170 235 65" fill="#69c9df" fill-opacity=".25" stroke="#69c9df" stroke-width="3"/>
<path d="M470 49 Q625 170 470 291" fill="none" stroke="#ef9c83" stroke-width="8"/>
<path d="M240 85 L240 139 M240 201 L240 255" stroke="#64a991" stroke-width="12"/>
<ellipse id="vis-lens" cx="282" cy="170" rx="22" ry="65" fill="#a1dcf5" fill-opacity=".4" stroke="#a1dcf5" stroke-width="3"/>
<g stroke="#f4cf70" stroke-width="2" fill="none" id="vis-rays"><path id="ray1"/><path id="ray2"/><path id="ray3"/></g>
<circle id="vis-focus" cy="170" r="6" fill="#f4cf70"/>
<line x1="20" y1="170" x2="590" y2="170" stroke="#8193a8" stroke-dasharray="4 6" opacity=".5"/>
<path d="M70 230V105l-12 17m12 -17 12 17" stroke="#e8edf4" stroke-width="3" fill="none"/>
<g fill="#e8edf4" font-size="14"><text x="15" y="255">Objeto</text><text x="146" y="54">Córnea</text><text x="220" y="313">Iris</text><text x="285" y="90">Cristalino</text><text x="355" y="145">Vítreo</text><text x="490" y="32">Retina</text><text x="545" y="222">Nervio óptico</text></g>
</svg><p class="muted">Rayos para un punto sobre el eje óptico; la posición del objeto en el dibujo no está a escala.</p>
<div id="vis-parts" class="vis-buttons"></div><h3 id="vis-part-title"></h3><p id="vis-part-info"></p>
</section><aside class="card"><h3>Experimento de enfoque</h3>
<label for="vis-distance">Distancia del objeto: <output id="vis-distance-out"></output></label><input id="vis-distance" type="range" min="20" max="200" value="100">
<label for="vis-power">Potencia equivalente del ojo: <output id="vis-power-out"></output></label><input id="vis-power" type="range" min="50" max="70" step="0.1" value="60">
<label for="vis-correction">Lente correctora idealizada: <output id="vis-correction-out"></output></label><input id="vis-correction" type="range" min="-8" max="8" step="0.1" value="0">
<button class="btn" id="vis-auto" type="button">Ajustar enfoque ideal</button>
<div class="vis-metric"><small>Posición del foco</small><strong id="vis-image"></strong></div><div class="vis-metric"><small>Desenfoque respecto de la retina</small><strong id="vis-error"></strong></div><p id="vis-result" role="status"></p><p class="muted">Modelo de lente delgada equivalente, retina fija a 17 mm; la corrección se suma idealmente a la potencia ocular. No representa una prescripción óptica.</p>
<button class="btn" id="vis-reset" type="button">Restablecer</button></aside></div>
<h2>2. Retina: conos y bastones</h2><section class="card"><label for="vis-light">Iluminación relativa: <output id="vis-light-out"></output></label><input id="vis-light" type="range" min="0" max="100" value="30"><div class="vis-bars"><div>Bastones <progress id="vis-rods" max="1"></progress></div><div>Conos <progress id="vis-cones" max="1"></progress></div></div><p id="vis-light-info"></p><p class="muted">Curvas cualitativas ilustrativas, no datos de sensibilidad medidos. Los bastones predominan en condiciones de baja iluminación; los conos permiten visión cromática y alta agudeza en condiciones adecuadas.</p></section>
<h2>3. Vías visuales</h2><section class="card"><label for="vis-field">Hemicampo visual estimulado</label><select id="vis-field"><option value="left">Izquierdo</option><option value="right">Derecho</option></select>
<svg viewBox="0 0 640 320" role="img" aria-label="Vías visuales esquemáticas desde ambos ojos a ambas cortezas">
<g fill="#e8edf4" font-size="15" text-anchor="middle"><text x="180" y="22">Ojo izquierdo</text><text x="460" y="22">Ojo derecho</text><text x="320" y="130">Quiasma óptico</text><text x="150" y="205">NGL izquierdo</text><text x="490" y="205">NGL derecho</text><text x="150" y="302">Corteza izquierda</text><text x="490" y="302">Corteza derecha</text></g>
<g fill="#172e42" stroke="#829db5" stroke-width="2"><ellipse cx="180" cy="65" rx="70" ry="30"/><ellipse cx="460" cy="65" rx="70" ry="30"/><rect x="100" y="220" width="100" height="48" rx="12"/><rect x="440" y="220" width="100" height="48" rx="12"/></g>
<g fill="none" stroke-width="5" stroke-linecap="round"><path data-field="left" d="M205 85L320 150L490 185V220"/><path data-field="left" d="M485 85L490 185V220"/><path data-field="right" d="M155 85L150 185V220"/><path data-field="right" d="M435 85L320 150L150 185V220"/></g></svg>
<p id="vis-field-info" role="status"></p><p class="muted">Las fibras de la retina nasal cruzan en el quiasma; las temporales permanecen ipsilaterales. NGL: núcleo geniculado lateral. Esquema de la vía principal, no de todas las proyecciones retinianas.</p></section>
<h2>4. Prácticas guiadas y autoevaluación</h2><section class="card"><ol><li>Compare el enfoque con objetos cercanos y lejanos manteniendo constante la potencia.</li><li>Ajuste la potencia hasta aproximar el foco a la retina.</li><li>Explore cómo una lente divergente o convergente cambia la posición del foco.</li><li>Compare iluminación baja y alta y alterne los hemicampos visuales.</li></ol><form id="vis-quiz"><label>¿Qué estructura contiene los fotorreceptores?</label><select name="q1" required><option value="">Seleccione</option><option value="a">Retina</option><option value="b">Iris</option></select><label>Para enfocar un objeto más cercano, ¿qué cambio necesita el ojo idealizado?</label><select name="q2" required><option value="">Seleccione</option><option value="a">Menor potencia</option><option value="b">Mayor potencia</option></select><label>¿Dónde se proyecta principalmente el hemicampo visual izquierdo?</label><select name="q3" required><option value="">Seleccione</option><option value="a">Hemisferio derecho</option><option value="b">Hemisferio izquierdo</option></select><label>¿Qué fotorreceptores predominan en iluminación baja?</label><select name="q4" required><option value="">Seleccione</option><option value="a">Conos</option><option value="b">Bastones</option></select><br><br><button class="btn" type="submit">Comprobar respuestas</button></form><div id="vis-feedback" role="status"></div><p class="muted">Autoevaluación formativa sin registro oficial de notas.</p></section>
<p>Lectura complementaria: <a href="https://openstax.org/books/anatomy-and-physiology-2e/pages/14-1-sensory-perception" rel="noopener noreferrer">OpenStax, Anatomy and Physiology 2e: Sensory Perception</a>.</p>
</main>
@endsection
@push('scripts')
<script src="{{ asset('neurolab/vision.js') }}" defer></script>
@endpush
