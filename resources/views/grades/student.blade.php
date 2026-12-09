@extends('layouts.app')
@section('title','Mis calificaciones')
@section('content')
<main class="container"><h1>Mis calificaciones</h1><p>Notas publicadas por intento, en escala de 0 a 20. No representan una nota final del curso.</p>
@forelse($rows as $r)<section class="card"><h2>{{ $r->title }}</h2><p>Intento {{ $r->attempt_number }} · Publicado: {{ $r->published_at }}</p><h3 class="accent">{{ number_format($r->grade,2) }} / 20</h3><p>Puntos: {{ $r->total_points }} / {{ $r->max_points }}</p><p><strong>Retroalimentación:</strong> {{ $r->feedback ?: 'Sin comentario adicional.' }}</p></section>@empty<section class="card">Todavía no hay calificaciones publicadas.</section>@endforelse
{{ $rows->links() }}</main>
@endsection
