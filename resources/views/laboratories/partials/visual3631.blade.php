@once
@push('styles')
<link rel="stylesheet" href="{{ asset('neurolab/images/3631/atlas.css') }}">
@endpush
@endonce
@php($visualCatalog = json_decode(file_get_contents(public_path('neurolab/images/3631/catalog.json')), true))
<section class="nl3631" aria-label="Atlas ilustrado local">
<h2>Atlas ilustrado · Nombres y funciones</h2>
<p>Ilustraciones generadas mediante IA, no fotografías. Colores, proporciones y trayectorias esquemáticos; pendientes de revisión anatómica especializada. Las fichas amplían y precisan las etiquetas.</p>
@foreach($visualIds as $visualId)
@php($visualItem = $visualCatalog[$visualId])
<details class="nl3631-panel" @if($loop->first) open @endif>
<summary>{{ $visualItem['title'] }}</summary>
<div class="nl3631-grid">
<figure>
<img src="{{ asset('neurolab/images/3631/'.$visualItem['file']) }}" alt="Lámina ilustrada de {{ $visualItem['title'] }}; nombres y funciones disponibles en la ficha adjunta" width="{{ $visualItem['width'] }}" height="{{ $visualItem['height'] }}" loading="lazy">
<figcaption><a href="{{ asset('neurolab/images/3631/'.$visualItem['file']) }}" target="_blank" rel="noopener">Abrir lámina a resolución original</a> · Ilustración IA</figcaption>
</figure>
<div><h3>Estructuras y funciones</h3>
@foreach($visualItem['parts'] as $visualPart)
<details class="nl3631-part"><summary>{{ $visualPart[0] }}</summary><p>{{ $visualPart[1] }}</p></details>
@endforeach
<p class="nl3631-note">{{ $visualItem['origin'] }}</p></div>
</div></details>
@endforeach
</section>
