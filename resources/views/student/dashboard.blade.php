@extends('layouts.app')

@section('title', 'Panel estudiante - INUDI NeuroLab')

@section('content')
<main class="container">
    <p class="accent">ESPACIO DE APRENDIZAJE</p>
    <h1>Bienvenido, {{ auth()->user()->name }}</h1>

    <section class="grid">
        @foreach([
            'Mis aulas',
            'Atlas cerebral',
            'Simulaciones',
            'Mis practicas',
            'Experimentos',
            'Evaluaciones',
            'Mis calificaciones',
            'Biblioteca',
        ] as $module)
            <article class="card">
                <h2 class="accent">{{ $module }}</h2>
                <small class="muted">Modulo en desarrollo</small>
            </article>
        @endforeach
    </section>
</main>
@endsection