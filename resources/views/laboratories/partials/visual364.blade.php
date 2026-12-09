@once
@push('styles')
<link rel="stylesheet" href="{{ asset('neurolab/images/364/atlas.css') }}">
@endpush
@endonce
@php($nl364 = json_decode(file_get_contents(public_path('neurolab/images/364/catalog.json')),true)[$visual364Id])
<section class="nl364" aria-label="Atlas sensorial ilustrado">
<h2>{{ $nl364['title'] }} · Anatomía y función</h2>
<p>{{ $nl364['origin'] }} Las fichas precisan las etiquetas y añaden estructuras no señaladas en la lámina.</p>
<div class="nl364-grid"><figure><img src="{{ asset('neurolab/images/364/'.$nl364['file']) }}" alt="Ilustración anatómica de {{ $nl364['title'] }} con etiquetas en español" width="{{ $nl364['width'] }}" height="{{ $nl364['height'] }}"><figcaption><a href="{{ asset('neurolab/images/364/'.$nl364['file']) }}" target="_blank" rel="noopener">Ampliar lámina original</a></figcaption></figure>
<div><h3>Estructuras y funciones</h3>
@foreach($nl364['parts'] as $nl364part)
<details><summary>{{ $nl364part[0] }}</summary><p>{{ $nl364part[1] }}</p></details>
@endforeach
<h3>Comprueba tu comprensión</h3>
@if($visual364Id === 'ojo')
<p>¿Qué diferencia existe entre el iris y la pupila?</p><details><summary>Ver respuesta</summary><p>El iris es tejido muscular pigmentado que regula el tamaño de la pupila, una abertura.</p></details>
@else
<p>¿Los canales semicirculares detectan sonidos?</p><details><summary>Ver respuesta</summary><p>No. Participan en el equilibrio y detectan aceleración angular; la cóclea participa en la audición.</p></details>
@endif
</div></div></section>
