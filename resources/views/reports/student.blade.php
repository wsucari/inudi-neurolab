@extends('layouts.app')
@section('title','Mi reporte académico')
@include('reports.print')

@section('content')
<main class="container"><h1>Reporte individual de calificaciones</h1><p>INUDI NeuroLab · {{ auth()->user()->name }} · {{ now()->format('d/m/Y H:i') }}</p><button type="button" class="btn no-print" data-neurolab-print>Imprimir / Guardar PDF</button><p>Notas publicadas por intento, en escala de 0 a 20. No representan una nota final del curso.</p>
@forelse($rows as $r)<section class="card"><h2>{{ $r->title }}</h2><p>Intento {{ $r->attempt_number }} · Publicado: {{ $r->published_at }}</p><h3 class="accent">{{ number_format($r->grade,2) }} / 20</h3><p>Puntos: {{ $r->total_points }} / {{ $r->max_points }}</p><p><strong>Retroalimentación:</strong> {{ $r->feedback ?: 'Sin comentario adicional.' }}</p></section>@empty<section class="card">Todavía no hay calificaciones publicadas.</section>@endforelse
<p>Documento de consulta, no constituye acta oficial.</p></main>
<h2>Evidencias de autoevaluación</h2><p>Resultados formativos registrados durante el uso de los laboratorios.</p>
@forelse($autoevaluations as $r)<section class="card"><h3>{{ $r->module_title }}</h3><p>{{ \Illuminate\Support\Carbon::parse($r->completed_at)->format('d/m/Y H:i') }} · Intento {{ $r->attempt_number }}</p><p><strong>{{ $r->score }} / {{ $r->max_score }}</strong> · {{ number_format($r->achievement_percentage,2) }}% de logro</p><p><strong>Retroalimentación:</strong> {{ $r->feedback ?: 'Sin comentario adicional.' }}</p><p>Código: <code>{{ $r->verification_code }}</code></p><a class="btn no-print" href="{{ route('student.autoevaluations.pdf',$r->id) }}">Descargar PDF</a> <a class="no-print" href="{{ route('autoevaluations.verify',$r->verification_code) }}">Verificar</a></section>@empty<section class="card">Todavía no hay autoevaluaciones registradas.</section>@endforelse
</main>
@endsection
