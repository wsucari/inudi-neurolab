@extends('layouts.app')
@section('title', 'Neurociencias de la lectura')
@push('styles')
<link rel="stylesheet" href="{{ asset('neurolab/ed5962/lab.css') }}">
@endpush
@section('content')
@php($d=json_decode(file_get_contents(public_path('neurolab/images/59/catalog.json')),true,512,JSON_THROW_ON_ERROR))
<article class="ed-lab" data-module="59">
<a href="{{ route('labs.index') }}">← Biblioteca científica</a>
<header><p>{{ $d['code'] }} · NEUROEDUCACIÓN APLICADA · 45 min</p><h1>{{ $d['title'] }}</h1><p>Explore los fundamentos, realice la práctica y formule una propuesta pedagógica basada en evidencia.</p></header>
<section><h2>01 · Atlas y fichas funcionales</h2><a href="{{ asset('neurolab/images/59/lamina.webp') }}" target="_blank" rel="noopener"><img src="{{ asset('neurolab/images/59/lamina.webp') }}" alt="Ilustración conceptual; descripción funcional en las fichas."></a><p>{{ $d['note'] }}</p><p>Ilustración generada por IA; no es neuroimagen real y requiere revisión especializada. Pulse la imagen para verla a resolución original.</p>@foreach($d['parts'] as $s)<details><summary>{{ $s[0] }}</summary><p>{{ $s[1] }}</p></details>@endforeach</section>
<section><h2>02 · Explorador de procesos</h2><div class="ed-flow">@foreach($d['steps'] as $s)<div>{{ $s }}</div>@endforeach</div><p>Organización pedagógica de procesos interrelacionados; no representa una secuencia neural rígida.</p></section>
<section><h2>Explorador de lectura</h2><div class="ed-explore"><label>Palabras del texto <output></output><input type="range" min="1" max="1000" value="150" step="1"></label><label>Tiempo de lectura (segundos) <output></output><input type="range" min="600" max="600" value="60" step="1"></label><p>Palabras por minuto: <strong class="ed-value" role="status"></strong></p><p>Indicador descriptivo de fluidez; no mide comprensión ni permite diagnosticar dificultades.</p></div></section>
<section><h2>03 · Práctica formativa</h2><form class="ed-quiz">@foreach($d['quiz'] as $i=>$q)<fieldset data-answer="{{ $q[2] }}"><legend>{{ $q[0] }}</legend>@foreach($q[1] as $j=>$o)<label><input required type="radio" name="q{{ $i }}" value="{{ $j }}"> {{ $o }}</label>@endforeach<output></output><p class="ed-feedback" hidden>{{ $q[3] }}</p></fieldset>@endforeach<button type="submit">Comprobar respuestas</button><p class="ed-score" role="status"></p></form><button class="ed-export" type="button" disabled>Exportar resultados CSV</button><p>Actividad formativa no validada; no diagnostica habilidades ni mide actividad cerebral. Los resultados de práctica pueden exportarse y las autoevaluaciones se registran para estudiantes autenticados.</p></section>
<section><h2>04 · Aplicación docente</h2><label>Objetivo de aprendizaje<textarea class="ed-goal" rows="2"></textarea></label><label>Estrategia y evidencia observable<textarea class="ed-plan" rows="3"></textarea></label><label>Criterio de evaluación y ajuste<textarea class="ed-criterion" rows="2"></textarea></label><button class="ed-save" type="button">Exportar propuesta TXT</button><p class="ed-status" role="status"></p><p>No introduzca datos personales.</p></section>
<section><h2>05 · Fundamento científico</h2><a href="{{ $d['reference'] }}" target="_blank" rel="noopener">Consultar publicación de referencia</a></section></article>
@endsection
@push('scripts')
<script defer src="{{ asset('neurolab/ed5962/model.js') }}"></script><script defer src="{{ asset('neurolab/ed5962/ui.js') }}"></script>
@endpush
