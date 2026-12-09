@extends('layouts.app')
@section('title','Nervios craneales')
@push('styles')
<link rel="stylesheet" href="{{ asset('neurolab/na623/lab.css') }}">
@endpush
@section('content')
@php($data=json_decode(file_get_contents(public_path('neurolab/na623/catalog.json')),true,512,JSON_THROW_ON_ERROR))
<article class="na623"><a href="{{ route('labs.index') }}">← Biblioteca científica</a><section><p>NA-07 · NEUROANATOMÍA · 45 minutos</p><h1>Nervios craneales</h1><p>Identifique los doce pares, clasifique sus modalidades y relacione sus funciones con su territorio anatómico.</p></section>
<section><h2>01 · Vista inferior conceptual</h2><a href="{{ asset('neurolab/na623/atlas.webp') }}" target="_blank" rel="noopener"><img src="{{ asset('neurolab/na623/atlas.webp') }}" alt="Vista inferior conceptual del encéfalo y raíces nerviosas; no es una representación exacta de cada par."></a><p>Ilustración generada por IA, no a escala ni validada anatómicamente. Pulse para ampliar. No se utilizan marcadores sobre raíces no verificadas. El IV emerge dorsalmente y el XI tiene origen medular cervical.</p></section>
<section><h2>02 · Explorador de los doce pares</h2><label for="na-filter">Modalidad</label><select id="na-filter"><option value="">Todos</option><option>Sensitivo</option><option>Motor</option><option>Mixto</option></select><div class="na-grid">@foreach($data['nerves'] as $n)<details data-type="{{ $n['type'] }}"><summary>{{ $n['id'] }} · {{ $n['name'] }} — {{ $n['type'] }}</summary><dl><dt>Origen o conexión anatómica</dt><dd>{{ $n['origin'] }}</dd><dt>Función</dt><dd>{{ $n['function'] }}</dd><dt>Paso óseo</dt><dd>{{ $n['passage'] }}</dd></dl></details>@endforeach</div></section>
<section><h2>03 · Identificación funcional</h2><p>Seleccione el par que corresponde a la función. Doce preguntas; sin finalidad diagnóstica.</p><form id="na-quiz">@foreach($data['nerves'] as $n)<fieldset data-answer="{{ $n['id'] }}"><legend>{{ $n['function'] }}</legend><label>Par craneal <select name="q{{ $loop->index }}" required><option value="">Seleccione</option>@foreach($data['nerves'] as $o)<option value="{{ $o['id'] }}">{{ $o['id'] }} · {{ $o['name'] }}</option>@endforeach</select></label><output></output></fieldset>@endforeach<button type="submit">Comprobar respuestas</button><button type="reset">Reiniciar</button><p id="na-score" role="status"></p></form></section>
<section><h2>04 · Circuitos funcionales</h2><details><summary>Reflejo fotomotor</summary><p>Retina → II → región pretectal → núcleos de Edinger-Westphal bilaterales → III → ganglio ciliar → esfínter pupilar.</p></details><details><summary>Reflejo corneal</summary><p>Aferencia V1; integración troncoencefálica; eferencia VII hacia el orbicular del ojo.</p></details><p>Esquemas conceptuales, no instrucciones de examen clínico.</p></section>
<section><h2>05 · Referencias</h2><p><a href="https://www.ncbi.nlm.nih.gov/books/NBK470353/" rel="noopener" target="_blank">Sonne, Omole y Lopez-Ojeda (2025). Neuroanatomy, Cranial Nerve.</a></p><p><a href="https://www.ncbi.nlm.nih.gov/books/NBK544297/" rel="noopener" target="_blank">Neuroanatomy, Brainstem.</a></p><p><a href="https://www.ncbi.nlm.nih.gov/books/NBK499834/" rel="noopener" target="_blank">Anatomy, Head and Neck, Skull.</a></p></section></article>
@endsection
@push('scripts')
<script defer src="{{ asset('neurolab/na623/lab.js') }}"></script>
@endpush
