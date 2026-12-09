@php
    $a363 = json_decode(file_get_contents(public_path('neurolab/anatomia363/catalog.json')), true);
@endphp
@push('styles')
<link rel="stylesheet" href="{{ asset('neurolab/anatomia363/atlas.css') }}">
@endpush
<section class="a363" id="anatomia363">
<header><p>NEUROANATOMÍA · ATLAS DE OBSERVACIÓN</p><h2>Del cuerpo humano al tejido nervioso</h2><p>Compare una ilustración de orientación con fotografías anatómicas auténticas. Las fotografías de disección pueden mostrar tejido humano preservado.</p></header>
@foreach($a363 as $r)
<details @if($loop->first) open @endif>
<summary>{{ $r['title'] }} · {{ $r['kind'] }}</summary>
<div class="a363-grid">
<figure>
@if(is_file(public_path('neurolab/anatomia363/'.$r['id'].'.jpg')))
<div class="a363-image"><img loading="lazy" src="{{ asset('neurolab/anatomia363/'.$r['id'].'.jpg') }}" alt="{{ $r['title'] }}" width="{{ $r['width'] }}" height="{{ $r['height'] }}"></div>
<label>Ampliación <input type="range" min="100" max="300" value="100" data-zoom aria-label="Ampliar imagen"></label>
<a href="{{ asset('neurolab/anatomia363/'.$r['id'].'.jpg') }}" target="_blank" rel="noopener">Abrir original</a>
@else
<p>Imagen pendiente de descarga. Consulte la fuente original.</p>
@endif
<figcaption>{{ $r['author'] }} · <a href="{{ $r['license_url'] }}">{{ $r['license'] }}</a> · <a href="{{ $r['source'] }}">Fuente original</a>. Imagen sin modificaciones.</figcaption>
</figure>
<div><h3>{{ $r['title'] }}</h3><p>{{ $r['detail'] }}</p><h4>Actividad de observación</h4><p>{{ $r['task'] }}</p><label>Notas personales (no se guardan)<textarea rows="4"></textarea></label></div>
</div>
</details>
@endforeach
<p>Las imágenes no constituyen un atlas 3D ni permiten diagnosticar lesiones. Consulte también el atlas cerebral avanzado y las simulaciones de este laboratorio.</p>
</section>
@push('scripts')
<script src="{{ asset('neurolab/anatomia363/atlas.js') }}" defer></script>
@endpush
