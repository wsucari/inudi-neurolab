@extends('layouts.app')
@section('title', 'Emoción y consolidación de la memoria')
@push('styles')
<link rel="stylesheet" href="{{ asset('neurolab/ne5658/lab.css') }}">
@endpush
@section('content')
@php($d=json_decode(file_get_contents(public_path('neurolab/images/58/catalog.json')),true,512,JSON_THROW_ON_ERROR))
<article class="nf-lab" data-module="58">
<a href="{{ route('labs.index') }}">← Biblioteca científica</a><header><p>{{ $d['code'] }} · NEUROCIENCIAS AFECTIVAS Y CONDUCTUALES · 45 min</p><h1>{{ $d['title'] }}</h1><p>Formule una predicción, varíe un parámetro por vez y explique el resultado. Compare las limitaciones del modelo con la fisiología.</p></header>
<section><h2>01 · Atlas científico</h2><a href="{{ asset('neurolab/images/58/lamina.webp') }}"><img src="{{ asset('neurolab/images/58/lamina.webp') }}" alt="Lámina conceptual de {{ $d['title'] }}. Las funciones se explican en las fichas siguientes."></a><p>Ilustración generada por IA, no a escala, pendiente de revisión anatómica.</p><p>{{ $d['note'] }}</p>@foreach($d['parts'] as $s)<details><summary>{{ $s[0] }}</summary><p>{{ $s[1] }}</p></details>@endforeach</section>
<section><h2>02 · Laboratorio interactivo</h2><div class="nf-controls"></div><svg class="nf-graph" viewBox="0 0 640 260" role="img" aria-label="Gráfico de datos simulados"></svg><p class="nf-result" role="status"></p><button type="button" class="nf-export">Exportar CSV sintético</button><p>Modelo didáctico, no medición biológica ni diagnóstico.</p></section>
<section><h2>03 · Autoevaluación</h2><form class="nf-quiz">@foreach($d['quiz'] as $i=>$q)<fieldset data-answer="{{ $q[3] }}"><legend>{{ $q[0] }}</legend>@foreach([$q[1],$q[2]] as $o)<label><input required type="radio" name="q{{ $i }}" value="{{ $o }}"> {{ $o }}</label>@endforeach<output></output></fieldset>@endforeach<button>Comprobar respuestas</button><p class="nf-score" role="status"></p></form></section><section><h2>04 · Referencia</h2><a href="{{ $d['reference'] }}" rel="noopener" target="_blank">Consultar fundamento científico</a></section></article>
@endsection
@push('scripts')
<script defer src="{{ asset('neurolab/ne5658/model.js') }}"></script><script defer src="{{ asset('neurolab/ne5658/ui.js') }}"></script>
@endpush
