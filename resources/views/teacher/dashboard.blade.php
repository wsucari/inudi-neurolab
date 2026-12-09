@extends('layouts.app')

@section('title', 'Panel docente - INUDI NeuroLab')

@section('content')
<main class="container">
    <p class="accent">GESTION ACADEMICA</p>
    <h1>Bienvenido, {{ auth()->user()->name }}</h1>
    <p class="muted">{{ auth()->user()->institution }}</p>

    <section class="grid">
        @foreach([
            'Mis aulas',
            'Mis estudiantes',
            'Importacion Excel',
            'Laboratorios',
            'Banco de preguntas',
            'Evaluaciones',
            'Calificaciones',
            'Investigacion',
        ] as $module)
            <article class="card">
                <h2 class="accent">{{ $module }}</h2>
                <small class="muted">Modulo en desarrollo</small>
            </article>
        @endforeach
    </section>
</main>
@endsection