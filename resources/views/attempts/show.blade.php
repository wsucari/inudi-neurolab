@extends('layouts.app')
@section('title','Intento académico - INUDI NeuroLab')
@section('content')
<main class="container">
<a href="{{ route('student.attempts.index') }}">Historial de intentos</a>
<h1>{{ $assignment->title }}</h1>
<section class="card">
<p>Intento {{ $row->attempt_number }} / {{ $assignment->max_attempts }} · {{ $row->status === 'submitted' ? 'Entregado' : 'En curso' }}</p>
<p>Inicio: {{ $row->started_at }} · Vencimiento: {{ $assignment->due_at }}</p>
<p style="white-space:pre-wrap">{{ $assignment->instructions }}</p>
@if($row->status==='started' && $assignment->availability()==='disponible')
<a class="btn" target="_blank" rel="noopener noreferrer" href="{{ \App\Services\Neurolab\LabCatalog::url($assignment->lab_slug, ['attempt'=>$row->id]) }}">Abrir laboratorio en otra pestaña</a>
<p>Realice la actividad, exporte sus resultados si corresponde y regrese aquí para entregar. No incluya datos personales en la evidencia.</p>
<form method="POST" action="{{ route('student.attempts.submit',$row->id) }}">
@csrf
<label for="report">Informe breve (obligatorio)</label><br>
<textarea id="report" name="report" rows="6" maxlength="6000" required style="width:100%;box-sizing:border-box">{{ old('report') }}</textarea><br>
<label for="csv">Contenido CSV opcional (copie el texto exportado)</label><br>
<textarea id="csv" name="csv" rows="8" maxlength="200000" style="width:100%;box-sizing:border-box">{{ old('csv') }}</textarea><br>
<button class="btn" type="submit">Entregar definitivamente</button>
</form>
@elseif($row->status==='submitted')
<p>Entregado: {{ $row->submitted_at }}</p><h2>Informe</h2><p style="white-space:pre-wrap">{{ $row->report }}</p>
@if($row->csv_evidence)<details><summary>Evidencia CSV</summary><pre style="overflow:auto;max-height:360px">{{ $row->csv_evidence }}</pre></details>@endif
@else
<p>La asignación ya no está disponible para entrega.</p>
@endif
<p class="muted">La evidencia es autodeclarada; no constituye calificación oficial.</p>
</section></main>
@endsection
