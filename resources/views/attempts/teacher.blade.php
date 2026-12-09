@extends('layouts.app')
@section('title','Entregas de estudiantes')
@section('content')
<main class="container"><a href="{{ route('teacher.assignments.index') }}">Asignaciones</a><h1>Entregas e intentos de mis aulas</h1>
@forelse($attempts as $row)
<article class="card"><h2>{{ $row->title }}</h2><p>{{ $row->classroom }} · {{ $row->student }}</p><p>Intento {{ $row->attempt_number }} · {{ $row->status==='submitted'?'Entregado':'En curso' }}</p><a class="btn" href="{{ route('teacher.attempts.show',$row->id) }}">Consultar evidencia</a></article>
@empty <p>No existen intentos registrados.</p> @endforelse
<p>Página {{ $attempts->currentPage() }} de {{ $attempts->lastPage() }} @if($attempts->previousPageUrl()) <a href="{{ $attempts->previousPageUrl() }}">Anterior</a> @endif @if($attempts->nextPageUrl()) <a href="{{ $attempts->nextPageUrl() }}">Siguiente</a> @endif</p>
</main>@endsection
