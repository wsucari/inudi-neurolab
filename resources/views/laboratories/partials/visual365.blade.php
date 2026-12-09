@php
    $visual365 = json_decode(file_get_contents(public_path('neurolab/images/365/catalog.json')), true, 512, JSON_THROW_ON_ERROR)[$visual365Id];
@endphp
<section class="card" aria-label="Atlas funcional">
    <h2>Atlas funcional: {{ $visual365['title'] }}</h2>
    <p>Ilustración generada mediante IA, no micrografía ni reconstrucción biológica. Pendiente de revisión especializada. Las funciones de las fichas precisan el contenido de la lámina.</p>
    <a href="{{ asset('neurolab/images/365/'.$visual365['file']) }}" target="_blank" rel="noopener noreferrer" aria-label="Abrir ilustración ampliada">
        <img src="{{ asset('neurolab/images/365/'.$visual365['file']) }}" alt="{{ $visual365['title'] }}; consulte las fichas de funciones debajo" width="{{ $visual365['width'] }}" height="{{ $visual365['height'] }}" style="width:100%;height:auto;display:block;border-radius:8px" loading="lazy">
    </a>
    <p>Seleccione la imagen para ampliarla o abra una ficha:</p>
    @foreach($visual365['parts'] as $part)
        <details style="padding:.6rem 0;border-bottom:1px solid #365365"><summary style="cursor:pointer;font-weight:600">{{ $part[0] }}</summary><p>{{ $part[1] }}</p></details>
    @endforeach
    <h3>Actividad de observación</h3><p>{{ $visual365['activity'] }}</p>
    <p>Los cambios sinápticos ilustrados son posibilidades didácticas, no efectos universales del aprendizaje. Los valores de voltaje y tiempo del simulador son ilustrativos.</p>
    <p><a href="{{ $visual365['source'] }}" target="_blank" rel="noopener noreferrer">Lectura científica de referencia</a></p>
</section>
