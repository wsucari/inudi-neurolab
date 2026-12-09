@php
$visual366 = json_decode(file_get_contents(public_path('neurolab/images/366/catalog.json')), true, 512, JSON_THROW_ON_ERROR)[$visual366Id];
@endphp
<section class="card" aria-label="Redes neurocognitivas">
<h2>{{ $visual366['title'] }} — estructuras y funciones</h2>
<p>Los procesos cognitivos dependen de redes distribuidas, no de centros exclusivos. Las actividades no miden directamente actividad cerebral.</p>
@php
$visual366File = in_array($visual366Id, ['memoria','atencion'], true) ? 'redes.webp' : $visual366Id.'.webp';
@endphp
@if($visual366['image'] && is_file(public_path('neurolab/images/366/'.$visual366File)))
<p>Ilustración generada por IA: composición anatómica conceptual, no corte sagital real ni tractografía. Las líneas y colores no representan conexiones medidas. Pendiente de revisión especializada. Es una vista compuesta: la posición de las estructuras y las flechas es aproximada; no usar para localización anatómica exacta. La ínsula se encuentra profunda al surco lateral.</p>
<a href="{{ asset('neurolab/images/366/'.$visual366File) }}" target="_blank" rel="noopener noreferrer"><img src="{{ asset('neurolab/images/366/'.$visual366File) }}" alt="Ilustración conceptual de {{ $visual366['title'] }}; funciones en las fichas siguientes" style="display:block;width:100%;height:auto;border-radius:8px" loading="lazy"></a>
@else
<p>Fichas funcionales de apoyo; ilustración específica pendiente.</p>
@endif
@foreach($visual366['parts'] as $part)
<details style="padding:.65rem 0;border-bottom:1px solid #365365"><summary style="cursor:pointer;font-weight:600">{{ $part[0] }}</summary><p>{{ $part[1] }}</p></details>
@endforeach
<h3>Actividad de interpretación</h3><p>{{ $visual366['activity'] }}</p>
<p><a href="{{ $visual366['source'] }}" target="_blank" rel="noopener noreferrer">Referencia científica</a></p>
</section>
