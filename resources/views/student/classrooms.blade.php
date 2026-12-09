@extends('layouts.app')
@section('title','Mis aulas | INUDI NeuroLab')
@section('content')
<main class="container"><h1>Mis aulas</h1><p>Su matrícula determina el acceso a las actividades de cada aula.</p><section class="grid">
@forelse($classrooms as $classroom)<article class="card"><h2>{{ $classroom->name }}</h2><p>{{ $classroom->program->name }} · {{ $classroom->program->faculty->name }}</p><p>Docente: {{ $classroom->teacher->name }}</p><p>Periodo {{ $classroom->period->name }} · Grupo {{ $classroom->section }}</p><p>{{ $classroom->active ? 'Aula activa' : 'Aula inactiva' }}</p>@if($classroom->active)<a class="btn" href="{{ route('student.assignments.index') }}">Consultar prácticas</a>@endif</article>@empty<p>Todavía no tiene aulas matriculadas. Su docente puede solicitar la matrícula.</p>@endforelse
</section>{{ $classrooms->links() }}</main>
@endsection
