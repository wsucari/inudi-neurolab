<section class="v361" data-visual361="{{ $visualMode }}">
    <div class="v361-head"><div><p>INUDI NeuroLab · Exploración biológica</p><h2>{{ $visualMode === 'neuron' ? 'Morfología neuronal tridimensional' : 'Microarquitectura de una sinapsis química' }}</h2></div><span>Modelo ilustrativo 3D</span></div>
    <p>Representación original con superficies orgánicas, materiales e iluminación tridimensional. No es una micrografía, reconstrucción anatómica individual ni modelo a escala.</p>
    <div class="v361-tools"><button type="button" data-reset>Restablecer cámara</button><button type="button" data-front>Vista frontal</button><label><input type="checkbox" data-labels checked> Nombres de estructuras</label></div>
    <div class="v361-host" aria-label="Modelo tridimensional interactivo"></div>
    <p data-status role="status">Cargando visualización. El laboratorio original permanece disponible debajo.</p>
    <div class="v361-parts" data-parts aria-label="Seleccionar estructura"></div><p class="v361-info" data-info aria-live="polite"></p>
    @if($visualMode === 'synapse')<p>La escena refleja los controles del simulador original. La cantidad de partículas es simbólica; no representa moléculas individuales. En el laboratorio de neurotransmisores se ilustra únicamente la ocupación del modelo genérico, no la liberación ni la cinética específica de un receptor.</p>@endif
    <p>Compare con <a href="https://openstax.org/books/anatomy-and-physiology-2e/pages/12-5-communication-between-neurons" target="_blank" rel="noopener noreferrer">OpenStax, sección 12.5</a> y <a href="https://openstax.org/books/psychology-2e/pages/3-2-cells-of-the-nervous-system" target="_blank" rel="noopener noreferrer">micrografía de referencia, figura 3.9</a>. Referencias externas, no incluidas en el paquete.</p>
</section>
@push('styles')<link rel="stylesheet" href="{{ \App\Services\Neurolab\Assets::url('neurolab/visual361.css') }}">@endpush
