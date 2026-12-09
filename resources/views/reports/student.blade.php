@extends('layouts.app')
@section('title','Mi reporte académico')
@include('reports.print')
@section('content')
<main class="container"><h1>Mi reporte académico</h1><p>{{ auth()->user()->name }} · {{ now()->format('d/m/Y H:i') }}</p>
<p>Notas y evidencias formativas de mi cuenta. La impresión incluye las páginas actualmente visibles; no constituye un acta oficial.</p><button type="button" class="btn no-print" data-neurolab-print>Imprimir / Guardar PDF</button>
<form method="GET" class="card no-print"><h2>Filtrar historial</h2><div class="grid">
<div><label for="report-module">Laboratorio</label><select id="report-module" name="module"><option value="">Todos</option>@foreach($labs as $slug=>$lab)<option value="{{ $slug }}" @selected(($filters['module']??'')===$slug)>{{ $lab['title'] }}</option>@endforeach</select></div>
<div><label for="report-from">Desde</label><input id="report-from" type="date" name="from" value="{{ $filters['from']??'' }}"></div><div><label for="report-to">Hasta</label><input id="report-to" type="date" name="to" value="{{ $filters['to']??'' }}"></div></div>
<div class="nl-page-actions"><button class="btn" type="submit">Aplicar filtros</button><a href="{{ route('student.reports.index') }}">Limpiar</a></div></form>
<h2>Calificaciones publicadas</h2><p>Escala de 0 a 20 por intento; no representa una nota final del curso.</p>
@forelse($rows as $r)<section class="card"><h3>{{ $r->title }}</h3><p>Intento {{ $r->attempt_number }} · {{ $r->published_at }}</p><p class="metric">{{ number_format($r->grade,2) }} / 20</p><p>Puntos: {{ $r->total_points }} / {{ $r->max_points }}</p><p>Retroalimentación: {{ $r->feedback ?: 'Sin comentario adicional.' }}</p></section>@empty<p>Todavía no hay calificaciones publicadas.</p>@endforelse
{{ $rows->links() }}
<h2>Evidencias de autoevaluación</h2><p>Resultados formativos registrados durante el uso de los laboratorios.</p>
@forelse($autoevaluations as $r)<section class="card"><h3>{{ $r->module_title }}</h3><p class="muted">{{ $r->server_scored ? 'Puntaje calculado en el servidor' : 'Registro histórico autodeclarado; puntaje sin validación en el servidor' }}</p><p>{{ \Illuminate\Support\Carbon::parse($r->completed_at)->format('d/m/Y H:i') }} · Intento {{ $r->attempt_number }}</p><p><strong>{{ $r->score }} / {{ $r->max_score }}</strong> · {{ number_format($r->achievement_percentage,2) }}% de logro</p><p>Retroalimentación: {{ $r->feedback ?: 'Sin comentario adicional.' }}</p><p>Código: <code>{{ $r->verification_code }}</code></p><div class="nl-page-actions"><a class="btn no-print" href="{{ route('student.autoevaluations.pdf',$r->id) }}">Descargar PDF</a><a class="no-print" href="{{ route('autoevaluations.verify',$r->verification_code) }}">Verificar</a></div></section>@empty<p>Todavía no hay autoevaluaciones registradas.</p>@endforelse
{{ $autoevaluations->links() }}
</main>
@endsection
