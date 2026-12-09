@extends('layouts.app')
@section('title','Mis prácticas asignadas - INUDI NeuroLab')
@section('content')
<main class="container">
    <a href="{{ route('student.dashboard') }}">&larr; Mi laboratorio</a>
    <h1>Mis prácticas asignadas</h1>
    <a class="btn" href="{{ route('student.attempts.index') }}">Historial de intentos</a>
    <p class="muted">Actividades de las aulas activas en las que está matriculado. Horario: {{ config('app.timezone') }}.</p>
    <section class="grid">
    @forelse($assignments as $item)
        <article class="card">
            <h2 class="accent">{{ $item->title }}</h2>
            <p>{{ $item->classroom->name }} — {{ $item->classroom->section }}</p>
            <p>{{ config('neurolab_labs.labs.'.$item->lab_slug.'.title', $item->lab_slug) }}</p>
            <p style="white-space:pre-wrap">{{ $item->instructions }}</p>
            <p>Inicio: {{ $item->starts_at->format('d/m/Y H:i') }}<br>Vencimiento: {{ $item->due_at->format('d/m/Y H:i') }}</p>
            <p>Estado: <strong>{{ $item->availability() }}</strong></p>
            @if($item->availability() === 'disponible')
                <form method="POST" action="{{ route('student.attempts.start',$item->id) }}">
                    @csrf
                    <button class="btn" type="submit">Iniciar o continuar intento</button>
                </form>
            @endif
            <p class="muted">Intentos permitidos: {{ $item->max_attempts }}. Las evidencias son declaradas por el estudiante y no generan nota automática.</p>
        </article>
    @empty <p>No tiene prácticas asignadas.</p> @endforelse
    </section>
    <p>Página {{ $assignments->currentPage() }} de {{ $assignments->lastPage() }} @if($assignments->previousPageUrl()) <a href="{{ $assignments->previousPageUrl() }}">Anterior</a> @endif @if($assignments->nextPageUrl()) <a href="{{ $assignments->nextPageUrl() }}">Siguiente</a> @endif</p>
</main>
@endsection
