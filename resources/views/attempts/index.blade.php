@extends('layouts.app')
@section('title','Historial de intentos')
@section('content')
<main class="container"><a href="{{ route('student.assignments.index') }}">Mis prácticas</a><h1>Historial de intentos</h1>
@forelse($attempts as $row)
<article class="card"><h2>{{ $row->title }}</h2><p>Intento {{ $row->attempt_number }} · {{ $row->status==='submitted'?'Entregado':'En curso' }}</p><p>{{ $row->started_at }}</p><a class="btn" href="{{ route('student.attempts.show',$row->id) }}">Consultar</a></article>
@empty <p>No existen intentos registrados.</p> @endforelse
<p>Página {{ $attempts->currentPage() }} de {{ $attempts->lastPage() }} @if($attempts->previousPageUrl()) <a href="{{ $attempts->previousPageUrl() }}">Anterior</a> @endif @if($attempts->nextPageUrl()) <a href="{{ $attempts->nextPageUrl() }}">Siguiente</a> @endif</p>
</main>@endsection
