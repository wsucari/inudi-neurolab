@extends('layouts.app')
@section('title','Verificar evidencia | INUDI NeuroLab')
@section('content')
<main class="container"><h1>Verificación de autoevaluación</h1><section class="card">
@if($valid)<p class="success" role="status"><strong>Integridad del registro confirmada.</strong> El documento coincide con los datos conservados por NeuroLab.</p>@else<p class="error" role="alert"><strong>Integridad no válida.</strong> El registro fue alterado.</p>@endif
<p>{{ $row->server_scored ? 'Las respuestas fueron evaluadas por el servidor con la versión registrada del cuestionario.' : 'Registro histórico autodeclarado: el puntaje fue enviado por el navegador y no fue validado por el servidor.' }}</p>
<p>La verificación no certifica identidad, participación supervisada, validez científica del instrumento ni una calificación oficial.</p>
<dl><dt>Código</dt><dd><strong>{{ $row->verification_code }}</strong></dd><dt>Estudiante</dt><dd>{{ $initials }}</dd><dt>Módulo</dt><dd>{{ $row->module_title }}</dd><dt>Fecha</dt><dd>{{ \Illuminate\Support\Carbon::parse($row->completed_at)->format('d/m/Y H:i') }}</dd><dt>Intento</dt><dd>{{ $row->attempt_number }}</dd><dt>Resultado</dt><dd>{{ $row->score }} / {{ $row->max_score }} · {{ number_format($row->achievement_percentage,2) }}%</dd></dl>
<p class="muted">La consulta pública muestra únicamente iniciales para proteger la identidad del estudiante.</p></section></main>
@endsection
