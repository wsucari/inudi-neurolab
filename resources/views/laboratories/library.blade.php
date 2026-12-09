@extends('layouts.app')
@section('title', 'Biblioteca científica - INUDI NeuroLab')
@push('styles')
<link rel="stylesheet" href="{{ asset('neurolab/library.css') }}">
@endpush
@section('content')
<main class="container nl-library">
    <a href="{{ route('dashboard') }}">← Mi panel</a>
    <p class="accent">NEUROCIENCIA Y APRENDIZAJE</p>
    <h1>Biblioteca científica</h1>
    <p class="muted">Explore actividades disponibles y la planificación de los próximos laboratorios.</p>
    <section class="grid" aria-label="Indicadores del catálogo">
        <article class="card"><div class="metric">{{ $all->count() }}</div> Actividades catalogadas</article>
        <article class="card"><div class="metric">{{ $published }}</div> Disponible</article>
        <article class="card"><div class="metric">{{ count($categories) }}</div> Áreas científicas</article>
    </section>
    <form class="card nl-filters" method="GET" action="{{ route('labs.index') }}">
        <div><label for="q">Buscar</label><input id="q" name="q" maxlength="100" value="{{ $q }}" placeholder="Neurona, memoria..."></div>
        <div><label for="category">Área</label><select id="category" name="category"><option value="">Todas</option>@foreach($categories as $key => $label)<option value="{{ $key }}" @selected($category === $key)>{{ $label }}</option>@endforeach</select></div>
        <div><label for="availability">Disponibilidad</label><select id="availability" name="availability"><option value="">Todas</option><option value="available" @selected($availability === 'available')>Disponible</option><option value="planned" @selected($availability === 'planned')>En desarrollo</option></select></div>
        <div class="nl-filter-actions"><button class="btn" type="submit">Filtrar</button> <a href="{{ route('labs.index') }}">Limpiar</a></div>
    </form>
    <p class="muted">{{ $labs->count() }} resultados</p>
    <section class="grid nl-catalog">
        @forelse($labs as $slug => $lab)
        <article class="card nl-lab-card">
            <small class="accent">{{ $categories[$lab['category']] }}</small>
            <h2>{{ $lab['title'] }}</h2>
            <p>{{ $lab['description'] }}</p>
            <p class="muted">{{ $lab['minutes'] }} min estimados</p>
            @if($lab['published'])
                <a class="btn" href="{{ route('labs.show', $slug) }}">Abrir actividad</a>
            @else
                <span class="nl-planned">En desarrollo</span>
            @endif
        </article>
        @empty
        <p>No hay actividades que coincidan con los filtros.</p>
        @endforelse
    </section>
</main>
@endsection
