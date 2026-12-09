@extends('layouts.app')
@section('title','Lateralización cerebral')
@push('styles')
<link rel="stylesheet" href="{{ asset('neurolab/images/38/lat.css') }}">
@endpush
@section('content')
@php($data = json_decode(file_get_contents(public_path('neurolab/images/38/catalog.json')), true, 512, JSON_THROW_ON_ERROR))
<article id="lat38">
<a href="{{ route('labs.index') }}">← Biblioteca científica</a>
<header><p>NC-07 · NEUROCIENCIAS COGNITIVAS · 50 MIN</p><h1>Lateralización cerebral</h1><p>Diferencie especialización relativa, proyección contralateral y cooperación interhemisférica.</p></header>
<section><h2>01 · Anatomía del cuerpo calloso</h2><a href="{{ asset('neurolab/images/38/calloso.webp') }}" target="_blank" rel="noopener"><img src="{{ asset('neurolab/images/38/calloso.webp') }}" alt="Ilustración del cuerpo calloso con rostro, rodilla, cuerpo y esplenio"></a><p>Ilustración generada por IA, recortada de una lámina original. No es una resonancia ni una disección validada. Pulse para ampliar.</p>@foreach($data['structures'] as $s)<details><summary>{{ $s[0] }}</summary><p>{{ $s[1] }}</p></details>@endforeach</section>
<section><h2>02 · Exploración de hemicampos visuales</h2><p>Seleccione el lado del espacio respecto al punto de fijación. No equivale a seleccionar un ojo.</p><label for="lat-field">Hemicampo visual</label><select id="lat-field"><option value="izquierdo">Izquierdo</option><option value="derecho">Derecho</option></select><div class="lat-grid"><div class="lat-tile" data-field="izquierdo">Campo izquierdo</div><div class="lat-tile" data-field="derecho">Campo derecho</div><div class="lat-tile" data-hemi="izquierdo">Hemisferio izquierdo</div><div class="lat-tile" data-hemi="derecho">Hemisferio derecho</div></div><p id="lat-result" aria-live="polite"></p><p>Las fibras nasales cruzan en el quiasma; las temporales no. Modelo de la vía visual primaria, sin mediciones de tiempos ni diagnóstico.</p></section>
<section><h2>03 · Neuromitos y educación</h2><p>No hay evidencia de una clasificación global de personas en cerebros izquierdos o derechos. La creatividad y el razonamiento dependen de redes distribuidas. La lateralización varía con la tarea y entre individuos. No se recomienda agrupar estudiantes por supuesta dominancia hemisférica.</p><p>Actividad: explique por qué una preferencia manual no permite deducir la organización individual del lenguaje.</p></section>
<section><h2>04 · Autoevaluación</h2><form id="lat-quiz">@foreach($data['quiz'] as $i=>$q)<fieldset data-correct="{{ $q['correct'] }}" data-explanation="{{ $q['why'] }}"><legend>{{ $i+1 }}. {{ $q['q'] }}</legend>@foreach($q['options'] as $j=>$o)<label><input type="radio" name="latq{{ $i }}" value="{{ $j }}" required> {{ $o }}</label>@endforeach<output aria-live="polite"></output></fieldset>@endforeach<button type="submit">Comprobar respuestas</button><p id="lat-answer" aria-live="polite"></p></form><p>Autoevaluación formativa; el registro de evidencia no equivale a una calificación oficial.</p></section>
<section><h2>05 · Referencias científicas</h2><p><a href="https://doi.org/10.1371/journal.pbio.1001767">Corballis (2014). Left Brain, Right Brain: Facts and Fantasies.</a></p><p><a href="https://doi.org/10.1371/journal.pone.0071275">Nielsen et al. (2013). An Evaluation of the Left-Brain vs. Right-Brain Hypothesis.</a></p><p><a href="https://doi.org/10.1152/advan.00060.2012">Motz et al. (2012). The Lateralizer.</a></p></section></article>
@endsection
@push('scripts')
<script defer src="{{ asset('neurolab/images/38/lat.js') }}"></script>
@endpush
