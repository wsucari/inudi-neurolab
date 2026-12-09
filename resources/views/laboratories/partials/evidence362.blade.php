@push('styles')
<link rel="stylesheet" href="{{ asset('neurolab/evidence362/evidence.css') }}">
@endpush
<section class="ev362" aria-label="Evidencia neurobiológica">
<h2>Evidencia neurobiológica · Observación guiada</h2>
<p>Recursos originales de fuentes documentadas. Las imágenes no sustituyen los modelos funcionales ni constituyen pruebas diagnósticas.</p>
@php
$evCatalog = json_decode(file_get_contents(public_path('neurolab/evidence362/catalog.json')), true, 512, JSON_THROW_ON_ERROR);
@endphp
<div class="ev362-grid">
@foreach($evCatalog as $ev)
@if(in_array($ev['id'], $evidenceIds, true))
<article class="ev362-card">
<p class="ev362-kind">{{ $ev['kind'] }}</p><h3>{{ $ev['title'] }}</h3>
@if(is_file(public_path('neurolab/evidence362/'.$ev['id'].'.jpg')))
<a href="{{ asset('neurolab/evidence362/'.$ev['id'].'.jpg') }}" target="_blank" rel="noopener noreferrer"><img loading="lazy" src="{{ asset('neurolab/evidence362/'.$ev['id'].'.jpg') }}" alt="{{ $ev['title'] }}"></a>
<p>Seleccione la imagen para abrirla en resolución original.</p>
@else
<p>Imagen local pendiente de instalación. <a href="{{ $ev['source'] }}" target="_blank" rel="noopener noreferrer">Consultar fuente original</a>.</p>
@endif
<p>{{ $ev['description'] }}</p>
<details><summary>{{ $ev['question'] }}</summary><p>{{ $ev['answer'] }}</p></details>
<p class="ev362-credit">{{ $ev['author'] }} · <a href="{{ $ev['license_url'] }}" target="_blank" rel="noopener noreferrer">{{ $ev['license'] }}</a> · <a href="{{ $ev['source'] }}" target="_blank" rel="noopener noreferrer">Fuente</a>. Sin modificación del archivo descargado.</p>
</article>
@endif
@endforeach
</div></section>
