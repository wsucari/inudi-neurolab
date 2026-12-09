@extends('layouts.app')
@section('title','Neuroeducación inclusiva y DUA')
@push('styles')
<link rel="stylesheet" href="{{ asset('neurolab/images/44/dua.css') }}">
@endpush
@section('content')
@php($data=json_decode(file_get_contents(public_path('neurolab/images/44/catalog.json')),true,512,JSON_THROW_ON_ERROR))
<article id="dua44"><a href="{{ route('labs.index') }}">← Biblioteca científica</a><header><p>ED-06 · ED-07 · ED-08 · 50 MIN</p><h1>Neuroeducación inclusiva y DUA</h1><p>Identifique barreras y diseñe alternativas sin reducir las expectativas de aprendizaje.</p></header>
<section><h2>01 · Los tres principios</h2><figure><a href="{{ asset('neurolab/images/44/dua.webp') }}"><img src="{{ asset('neurolab/images/44/dua.webp') }}" alt="Aula universitaria diversa: implicación, representación y acción y expresión."></a><figcaption>Ilustración generada por IA; no es evidencia fotográfica. Seleccione para ampliar.</figcaption></figure>@foreach($data['units'] as $u)<details><summary>{{ $u[0] }}</summary><p>{{ $u[1] }}</p></details>@endforeach</section>
<section><h2>02 · Fundamentos neurocognitivos</h2>@foreach($data['structures'] as $s)<details><summary>{{ $s[0] }}</summary><p>{{ $s[1] }}</p></details>@endforeach<p>No existe una correspondencia exclusiva entre regiones cerebrales y principios DUA.</p></section>
<section><h2>03 · Casos de aula</h2>@foreach($data['cases'] as $c)<details><summary>{{ $c[0] }}</summary><p>Objetivo: {{ $c[1] }}</p><p>Alternativa: {{ $c[2] }}</p><p>Principio: {{ $c[3] }}</p></details>@endforeach</section>
<section><h2>04 · Planificador de accesibilidad</h2><form id="d44-plan"><label>Objetivo de aprendizaje<textarea required name="objetivo" maxlength="600"></textarea></label><label>Barrera observable<textarea required name="barrera" maxlength="600"></textarea></label><label>Implicación<textarea name="implicacion" maxlength="600"></textarea></label><label>Representación<textarea name="representacion" maxlength="600"></textarea></label><label>Acción y expresión<textarea name="expresion" maxlength="600"></textarea></label><label>Criterio de evaluación común<textarea required name="criterio" maxlength="600"></textarea></label><fieldset><legend>Lista de revisión</legend>@foreach(['Objetivo explícito','Material con alternativa accesible','Navegación por teclado','Opciones de participación','Criterios de evaluación claros','Retroalimentación prevista'] as $i=>$item)<label><input type="checkbox" name="revision" value="{{ $i }}"> {{ $item }}</label>@endforeach</fieldset><button type="submit">Revisar y exportar plan</button><p id="d44-result" role="status"></p></form><p>Lista orientativa, no certificación de accesibilidad. No ingrese datos personales.</p></section>
<section><h2>05 · Evaluación formativa</h2><form id="d44-quiz">@foreach($data['quiz'] as $i=>$q)<fieldset data-correct="{{ $q[2] }}" data-why="{{ $q[3] }}"><legend>{{ $i+1 }}. {{ $q[0] }}</legend>@foreach($q[1] as $j=>$o)<label><input type="radio" name="d44q{{ $i }}" value="{{ $j }}" required> {{ $o }}</label>@endforeach<output></output></fieldset>@endforeach<button type="submit">Comprobar respuestas</button><p id="d44-score" role="status"></p></form></section>
<section><h2>06 · Referencias</h2>@foreach($data['references'] as $r)<p><a href="{{ $r[1] }}" target="_blank" rel="noopener">{{ $r[0] }}</a></p>@endforeach</section></article>
@endsection
@push('scripts')
<script defer src="{{ asset('neurolab/images/44/dua.js') }}"></script>
@endpush
