@extends('layouts.app')
@section('title','Importar preguntas | INUDI NeuroLab')
@section('content')
<main class="container">
<h1>Importación masiva de preguntas</h1>
<p>Descargue la plantilla, complete la hoja Preguntas y conserve los encabezados. Máximo 200 preguntas por archivo XLSX de 2 MB. No utilice fórmulas.</p>
<div class="card"><a class="btn" href="{{ route('teacher.question-import.template') }}">Descargar plantilla Excel</a> <a href="{{ route('teacher.questions.index') }}">Volver al banco</a>
<form method="POST" enctype="multipart/form-data" action="{{ route('teacher.question-import.preview') }}">@csrf
<label for="file">Archivo Excel</label><input id="file" name="file" type="file" accept=".xlsx" required><button class="btn" type="submit">Validar y previsualizar</button></form></div>
@if($batch && $batch['owner'] === auth()->id() && $batch['expires'] >= time())
<div class="card"><h2>Resultado de validación</h2><p>{{ count($batch['rows']) }} válidas; {{ count($batch['errors']) }} con error. La vista previa vence en 15 minutos.</p>
@foreach($batch['errors'] as $error)<p>Fila {{ $error['row'] }}: {{ $error['message'] }}</p>@endforeach
<div class="table-wrapper"><table><thead><tr><th>Laboratorio</th><th>Tipo</th><th>Enunciado</th><th>Puntos</th></tr></thead><tbody>@foreach($batch['rows'] as $row)<tr><td>{{ $row['lab_slug'] }}</td><td>{{ $types[$row['type']] }}</td><td>{{ $row['prompt'] }}</td><td>{{ $row['points'] }}</td></tr>@endforeach</tbody></table></div>
@if(!$batch['errors'] && count($batch['rows']))<form method="POST" action="{{ route('teacher.question-import.confirm') }}">@csrf<input type="hidden" name="token" value="{{ $batch['token'] }}"><button type="submit" class="btn">Confirmar importación completa</button></form>@else<p>Corrija el archivo y vuelva a validarlo. No se guardó ninguna pregunta.</p>@endif</div>
@endif
</main>
@endsection
