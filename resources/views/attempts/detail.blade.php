@extends('layouts.app')
@section('title','Detalle de entrega')
@section('content')
<main class="container"><a href="{{ route('teacher.attempts.index') }}">Volver a entregas</a><h1>{{ $row->title }}</h1>
<section class="card"><p>{{ $row->classroom }} · {{ $row->student }}</p><p>Intento {{ $row->attempt_number }} · {{ $row->status==='submitted'?'Entregado':'En curso' }}</p><p>Inicio: {{ $row->started_at }} · Entrega: {{ $row->submitted_at ?? 'Pendiente' }}</p><h2>Informe del estudiante</h2><p style="white-space:pre-wrap">{{ $row->report ?? 'Sin entrega' }}</p>
@if($row->csv_evidence)<details><summary>Evidencia CSV declarada</summary><pre style="overflow:auto;max-height:450px">{{ $row->csv_evidence }}</pre></details>@endif
<p class="muted">Datos aportados por el participante, sin verificación automática ni nota oficial.</p></section></main>@endsection
