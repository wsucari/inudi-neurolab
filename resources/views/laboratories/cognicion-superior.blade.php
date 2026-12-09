@extends('layouts.app')
@section('title','Funciones cognitivas superiores')
@push('styles')
<link rel="stylesheet" href="{{ asset('neurolab/images/43/cog.css') }}">
@endpush
@section('content')
@php($data=json_decode(file_get_contents(public_path('neurolab/images/43/catalog.json')),true,512,JSON_THROW_ON_ERROR))
<article id="cog43"><a href="{{ route('labs.index') }}">← Biblioteca científica</a><header><p>NC-05 · NC-06 · NC-08 · NC-10 · 50 MIN</p><h1>Funciones cognitivas superiores</h1><p>Analice inferencias, decisiones y confianza en sus respuestas.</p></header>
<section><h2>01 · Atlas funcional</h2><figure><a href="{{ asset('neurolab/images/43/cognicion.webp') }}" target="_blank" rel="noopener"><img src="{{ asset('neurolab/images/43/cognicion.webp') }}" alt="Ilustración conceptual de regiones prefrontales, parietales y temporoparietales"></a><figcaption>IA, no a escala; pendiente de revisión anatómica. Los colores no indican actividad medida. Clic para ampliar.</figcaption></figure>@foreach($data['structures'] as $s)<details><summary>{{ $s[0] }}</summary><p>{{ $s[1] }}</p></details>@endforeach</section>
<section><h2>02 · Fundamentos</h2>@foreach($data['units'] as $u)<details><summary>{{ $u[0] }}</summary><p>{{ $u[1] }}</p></details>@endforeach</section>
<section><h2>03 · Decisiones bajo incertidumbre</h2><p>Opción A: 4 puntos seguros. Opción B: premio hipotético o cero. Compare valores esperados, sin dinero real.</p><label>Probabilidad del premio (0–100 %)<input id="c43-p" type="number" min="0" max="100" value="50"></label><label>Premio (0–20 puntos)<input id="c43-r" type="number" min="0" max="20" value="8"></label><button type="button" id="c43-run">Comparar</button><p id="c43-result" aria-live="polite"></p></section>
<section><h2>04 · Razonamiento y calibración metacognitiva</h2><p>Responda y estime su probabilidad de acierto antes de ver la retroalimentación.</p><form id="c43-quiz">@foreach($data['quiz'] as $i=>$q)<fieldset data-correct="{{ $q[2] }}" data-why="{{ $q[3] }}"><legend>{{ $i+1 }}. {{ $q[0] }}</legend>@foreach($q[1] as $j=>$o)<label><input type="radio" name="c43q{{ $i }}" value="{{ $j }}" required> {{ $o }}</label>@endforeach<label>Confianza (0–100 %)<input type="number" min="0" max="100" required value="50" class="confidence"></label><output></output></fieldset>@endforeach<button type="submit">Comprobar respuestas</button> <button type="button" id="c43-csv" disabled>Exportar CSV</button><p id="c43-score" aria-live="polite"></p></form><p>Actividad formativa local; no mide inteligencia ni diagnostica dificultades. Seis ensayos no permiten estimar una capacidad estable.</p></section>
<section><h2>05 · Referencias</h2>@foreach($data['references'] as $r)<p><a href="{{ $r[1] }}" target="_blank" rel="noopener">{{ $r[0] }}</a></p>@endforeach</section></article>
@endsection
@push('scripts')
<script defer src="{{ asset('neurolab/images/43/cog.js') }}"></script>
@endpush
