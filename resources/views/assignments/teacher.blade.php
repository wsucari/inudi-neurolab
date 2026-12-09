@extends('layouts.app')
@section('title','Asignaciones docentes - INUDI NeuroLab')
@section('content')
<main class="container">
    <a href="{{ route('teacher.classrooms.index') }}">&larr; Mis aulas</a>
    <h1>Asignaciones de laboratorios</h1>
    <a class="btn" href="{{ route('teacher.attempts.index') }}">Consultar entregas e intentos</a>
    <p class="muted">Publique actividades científicas para sus aulas activas. Horario: {{ config('app.timezone') }}.</p>
    <section class="card">
        <h2>Nueva asignación</h2>
        @if($classrooms->isEmpty() || $labs->isEmpty())
            <p>No existen aulas propias activas o laboratorios publicados.</p>
        @else
        <form class="nl-form-grid" method="POST" action="{{ route('teacher.assignments.store') }}">
            @csrf
            <div class="nl-field"><label for="classroom_id">Aula</label>
            <select id="classroom_id" name="classroom_id" required>
                @foreach($classrooms as $classroom)
                    <option value="{{ $classroom->id }}" @selected(old('classroom_id') == $classroom->id)>{{ $classroom->name }} — Grupo {{ $classroom->section }} ({{ $classroom->period->name }})</option>
                @endforeach
            </select></div>
            <div class="nl-field"><label for="lab_slug">Laboratorio</label>
            <select id="lab_slug" name="lab_slug" required>
                @foreach($labs as $slug => $lab)
                    <option value="{{ $slug }}" @selected(old('lab_slug') === $slug)>{{ $lab['title'] }}</option>
                @endforeach
            </select></div>
            <div class="nl-field"><label for="title">Título de la actividad</label><input id="title" name="title" maxlength="150" required value="{{ old('title') }}"></div>
            <div class="nl-field nl-field--full"><label for="instructions">Instrucciones</label><textarea id="instructions" name="instructions" maxlength="3000" rows="4">{{ old('instructions') }}</textarea></div>
            <div class="nl-field"><label for="starts_at">Inicio</label><input id="starts_at" name="starts_at" type="datetime-local" required value="{{ old('starts_at', now()->format('Y-m-d\\TH:i')) }}"></div>
            <div class="nl-field"><label for="due_at">Vencimiento</label><input id="due_at" name="due_at" type="datetime-local" required value="{{ old('due_at', now()->addDays(7)->format('Y-m-d\\TH:i')) }}"></div>
            <div class="nl-field"><label for="max_attempts">Intentos previstos</label><input id="max_attempts" name="max_attempts" type="number" min="1" max="20" required value="{{ old('max_attempts',3) }}"></div>
            <div class="nl-field"><label for="max_score">Puntaje máximo previsto</label><input id="max_score" name="max_score" type="number" min="1" max="100" required value="{{ old('max_score',20) }}"></div>
            <p class="muted nl-field--full">El sistema controla el plazo y el límite de intentos. El puntaje previsto es una referencia para la práctica; las calificaciones oficiales se publican desde Evaluaciones.</p>
            <div class="nl-form-actions"><button class="btn" type="submit">Publicar asignación</button></div>
        </form>
        @endif
    </section>
    <h2>Mis asignaciones</h2>
    <section class="grid">
    @forelse($assignments as $item)
        <article class="card">
            <h3 class="accent">{{ $item->title }}</h3>
            <p>{{ $item->classroom->name }} — {{ $item->classroom->section }}</p>
            <p>{{ config('neurolab_labs.labs.'.$item->lab_slug.'.title', $item->lab_slug) }}</p>
            <p>{{ $item->starts_at->format('d/m/Y H:i') }} – {{ $item->due_at->format('d/m/Y H:i') }}</p>
            <p>Estado: {{ $item->availability() }}</p>
            <p style="white-space:pre-wrap">{{ $item->instructions }}</p>
            @if($item->status === 'published')
                <form method="POST" action="{{ route('teacher.assignments.withdraw',$item->id) }}">@csrf @method('PATCH')<button class="btn" type="submit">Retirar asignación</button></form>
            @endif
        </article>
    @empty <p>No hay asignaciones registradas.</p> @endforelse
    </section>
    <p>Página {{ $assignments->currentPage() }} de {{ $assignments->lastPage() }} @if($assignments->previousPageUrl()) <a href="{{ $assignments->previousPageUrl() }}">Anterior</a> @endif @if($assignments->nextPageUrl()) <a href="{{ $assignments->nextPageUrl() }}">Siguiente</a> @endif</p>
</main>
@endsection
