@extends('layouts.app')
@section('title', 'Atlas cerebral avanzado | INUDI NeuroLab')
@push('styles')
<link rel="stylesheet" href="{{ asset('neurolab/atlas-advanced.css') }}">
@endpush
@section('content')
<div id="atlas-advanced" class="aa" data-model="{{ $modelUrl ?? '' }}">
    <header class="aa-heading"><div><p class="aa-kicker">NEUROANATOMÍA / LABORATORIO 33</p><h1>Atlas cerebral tridimensional</h1><p>Exploración de superficies reconstruidas a partir de resonancia magnética.</p></div><a class="aa-button" href="{{ route('labs.index') }}">Biblioteca científica</a></header>
    <details class="aa-notice"><summary>Alcance educativo y limitaciones</summary><p>Modelo educativo de un individuo, no atlas poblacional ni herramienta diagnóstica. Las agrupaciones corticales son aproximaciones de la segmentación original; los recortes 3D no son imágenes de resonancia.</p></details>
    <p class="nl-page-actions"><a class="aa-button" href="{{ route('atlas.precision.index') }}" aria-label="Explorar giros, surcos y cortes T1">Cortes T1 y parcelas →</a><a class="aa-button" href="{{ route('atlas.deep.index') }}" aria-label="Explorar estructuras profundas">Interior 3D →</a></p>
    @unless($verified)<p class="aa-warning" role="alert">Modelo anatómico ausente o no verificado. Ejecute el instalador de modelo. Las fichas científicas están disponibles; no se mostrará geometría ficticia.</p>@endunless
    <div class="aa-layout">
        <section class="aa-panel"><h2>Explorar estructuras</h2><label for="aa-search">Buscar</label><input id="aa-search" type="search" placeholder="Ej. hipocampo"><label for="aa-category">Grupo</label><select id="aa-category"><option value="">Todos</option><option>Corteza</option><option>Infratentorial</option><option>Profunda</option></select><div id="aa-list" class="aa-list">
        @foreach($atlas['structures'] as $s)
            <button type="button" class="aa-structure" data-id="{{ $s['id'] }}" data-category="{{ $s['category'] }}" aria-pressed="false"><span class="aa-dot" style="background:{{ $s['color'] }}"></span><span>{{ $s['name'] }}<small>{{ $s['category'] }}</small></span></button>
        @endforeach
        </div></section>
        <section class="aa-panel aa-center"><div class="aa-top"><h2>Visor neuroanatómico</h2><span id="aa-status" role="status" aria-live="polite">{{ $verified ? 'Preparando modelo…' : 'Modelo no disponible' }}</span></div>
            <div class="aa-toolbar" id="aa-views"><button data-view="left">Izquierda</button><button data-view="right">Derecha</button><button data-view="front">Anterior</button><button data-view="back">Posterior</button><button data-view="top">Superior</button><button data-view="bottom">Inferior</button><button data-view="reset">Restablecer</button></div>
            <div id="aa-viewport" aria-label="Visor cerebral tridimensional"><p>El visor requiere WebGL y el modelo anatómico verificado.</p></div>
            <div class="aa-toolbar"><label for="aa-mode">Capas</label><select id="aa-mode"><option value="all">Superficie externa</option><option value="deep">Estructuras profundas</option><option value="isolate">Aislar selección</option></select><label for="aa-cut">Recorte</label><select id="aa-cut"><option value="none">Sin recorte</option><option value="x">Sagital</option><option value="y">Axial</option><option value="z">Coronal</option></select><label for="aa-position">Posición relativa</label><input id="aa-position" type="range" min="-100" max="100" value="0" step="1"><button id="aa-invert" type="button" aria-pressed="false">Invertir recorte</button></div>
            <p class="aa-hint">Arrastrar: rotación · rueda: acercamiento · botón derecho: desplazamiento. Seleccione una malla o una ficha. Los recortes no generan tejido interior.</p>
        </section>
        <section class="aa-panel"><h2>Ficha científica</h2><div id="aa-details" aria-live="polite"><p>Seleccione una estructura.</p></div><hr><h2>Autoevaluación</h2><p>Práctica local, no genera calificaciones institucionales.</p><button id="aa-quiz-start" type="button">Nueva pregunta</button><div id="aa-quiz" aria-live="polite"></div><details><summary>Cuestionario completo con evidencia</summary><form id="aa-evidence-quiz">@foreach($atlas['structures'] as $i=>$structure)<label for="aa-q{{ $i }}">{{ $structure['question'] }}</label><select id="aa-q{{ $i }}" name="q{{ $i }}" required><option value="">Seleccione una estructura</option>@foreach($atlas['structures'] as $option)<option value="{{ $option['id'] }}">{{ $option['name'] }}</option>@endforeach</select>@endforeach<button type="submit">Comprobar respuestas</button></form></details></section>
    </div>
    <details class="aa-panel aa-source"><summary>Procedencia, licencia y alcance</summary><p>Geometría: brain-explorer (StarKnightt), derivada de FreeSurfer y OpenNeuro ds006128, versión 1.0.11, sub-01. Licencia del conjunto de datos: CC0 1.0, según los avisos del proyecto. Se conserva el archivo GLB sin modificar; colores y visualización se aplican en memoria.</p><p><a href="https://doi.org/10.18112/openneuro.ds006128.v1.0.11" target="_blank" rel="noopener noreferrer">Dataset original</a> · <a href="https://github.com/StarKnightt/brain-explorer/blob/master/THIRD_PARTY_NOTICES.md" target="_blank" rel="noopener noreferrer">Avisos de terceros</a> · <a href="https://github.com/StarKnightt/brain-explorer/blob/master/public/models/brain-atlas.provenance.json" target="_blank" rel="noopener noreferrer">Proveniencia y segmentación</a></p><p>Referencia de parcelación: Desikan et al. (2006), NeuroImage 31(3), 968–980. <a href="https://doi.org/10.1016/j.neuroimage.2006.01.021">DOI</a>. Fichas didácticas originales, pendientes de revisión por especialistas.</p></details>
    <script type="application/json" id="aa-data">{!! json_encode($atlas['structures'], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR) !!}</script>
    <noscript>Active JavaScript para explorar las mallas y las fichas.</noscript>
</div>
<details class="nl-supplement"><summary>Lámina complementaria · Corte sagital</summary>
@include('laboratories.partials.visual3631', ['visualIds' => ['sagital']])
</details>
@include('laboratories.partials.evidence362', ['evidenceIds' => array (
  0 => 'rm',
  1 => 'sagital',
)] )
@endsection
@push('scripts')
@vite('resources/js/app.js')
@endpush
