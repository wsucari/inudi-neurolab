@extends('layouts.app')
@section('title', 'Mi progreso académico')
@section('content')
<main class="container">
    <h1>Mi progreso académico</h1>
    <p class="muted">Asignaciones publicadas de mis aulas activas, incluidas las programadas y vencidas. Una práctica se considera entregada si tiene al menos un intento entregado; no equivale a una calificación.</p>
    <div class="grid">
        @foreach(['Asignadas'=>$total, 'Entregadas'=>$delivered, 'En curso'=>$counts->get('en curso',0), 'Pendientes disponibles'=>$counts->get('pendiente',0), 'Programadas'=>$counts->get('programada',0), 'Vencidas sin entrega'=>$counts->get('vencida',0), 'No disponibles'=>$counts->get('laboratorio no disponible',0)] as $label=>$value)
            <article class="card"><p class="muted">{{ $label }}</p><h2>{{ $value }}</h2></article>
        @endforeach
    </div>
    <section class="card">
        <h2>Avance de entregas</h2>
        @if($progress !== null)
            <p><strong>{{ $progress }}%</strong> ({{ $delivered }} de {{ $total }})</p>
            <progress style="width:100%;accent-color:#2dd4bf" value="{{ $delivered }}" max="{{ $total }}" aria-label="Avance de entregas"></progress>
        @else
            <p>Todavía no tienes asignaciones en aulas activas.</p>
        @endif
        <p><a class="btn" href="{{ route('student.assignments.index') }}">Mis prácticas</a> <a class="btn" href="{{ route('student.attempts.index') }}">Mis resultados</a></p>
    </section>
    <section class="card">
        <h2>Progreso por área científica</h2>
        @forelse($areas as $area)
            <p>{{ $area['name'] }} — {{ $area['delivered'] }}/{{ $area['total'] }} ({{ $area['percent'] }}%)</p>
            <progress style="width:100%;accent-color:#2dd4bf" value="{{ $area['delivered'] }}" max="{{ $area['total'] }}" aria-label="{{ $area['name'] }}"></progress>
        @empty
            <p>No hay áreas con asignaciones.</p>
        @endforelse
    </section>
    <section class="card">
        <h2>Detalle de actividades</h2>
        <div class="table-wrapper"><table>
            <thead><tr><th>Actividad / aula</th><th>Área</th><th>Vencimiento</th><th>Estado de entrega</th><th>Disponibilidad</th><th>Intentos usados</th></tr></thead>
            <tbody>
            @forelse($rows as $row)
                <tr><td>{{ $row['assignment']->title }}<br><span class="muted">{{ $row['assignment']->classroom->name }}</span></td><td>{{ $row['category'] }}</td><td>{{ $row['assignment']->due_at->format('d/m/Y H:i') }}</td><td>{{ ucfirst($row['state']) }}</td><td>{{ ucfirst($row['availability']) }}</td><td>{{ $row['used'] }}/{{ $row['assignment']->max_attempts }}@if($row['started'] > 0 && $row['submitted'] > 0)<br>Otro intento abierto @endif</td></tr>
            @empty
                <tr><td colspan="6">Sin actividades asignadas.</td></tr>
            @endforelse
            </tbody>
        </table></div>
    </section>
</main>
@endsection
