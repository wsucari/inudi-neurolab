@extends('layouts.app')
@section('title','Mis evaluaciones')
@section('content')
<main class="container"><h1>Mis evaluaciones</h1>@forelse($exams as $e)<section class="card"><h2>{{ $e->title }}</h2><p>{{ $e->starts_at }} — {{ $e->due_at }} · {{ $e->minutes }} minutos</p>@php($history=$attempts->get($e->id,collect()))
<p>Intentos: {{ $history->count() }}/{{ $e->max_attempts }}</p>
@foreach($history as $a)<p><a href="{{ route('student.exams.show',$a->id) }}">Intento {{ $a->attempt_number }}</a> · {{ ['in_progress'=>'En curso','expired'=>'Vencido','submitted'=>'Entregado','pending_review'=>'Pendiente de revisión'][$a->status] ?? $a->status }}</p>@endforeach
@if(now()->gte(\Illuminate\Support\Carbon::parse($e->starts_at)) && now()->lt(\Illuminate\Support\Carbon::parse($e->due_at)))
<form method="POST" action="{{ route('student.exams.start',$e->id) }}">@csrf<button class="btn" type="submit">Iniciar o continuar</button></form>@endif</section>@empty<p>No hay evaluaciones asignadas.</p>@endforelse {{ $exams->links() }}</main>
@endsection
