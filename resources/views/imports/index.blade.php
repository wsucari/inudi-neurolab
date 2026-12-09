@extends('layouts.app')
@section('title','Importaciones - INUDI NeuroLab')
@section('content')
<main class="container">
<p class="accent">GESTIÓN ACADÉMICA</p><h1>{{ $admin ? 'Solicitudes de matrícula' : 'Importación de estudiantes' }}</h1>
@if(!$admin)
<section class="card"><h2>Cargar estudiantes</h2><p>Utilice la plantilla XLSX. Máximo 500 estudiantes y 2 MB. Los documentos deben estar en formato texto.</p>
<a class="btn" href="{{ route('teacher.imports.template') }}">Descargar plantilla Excel</a>
<form class="nl-form-grid" method="POST" enctype="multipart/form-data" action="{{ route('teacher.imports.upload') }}">@csrf
<div class="nl-field"><label for="classroom_id">Aula</label><select id="classroom_id" name="classroom_id" required><option value="">Seleccione</option>@foreach($classes as $class)<option value="{{ $class->id }}">{{ $class->name }} — {{ $class->section }}</option>@endforeach</select></div>
<div class="nl-field"><label for="file">Archivo XLSX</label><input id="file" name="file" type="file" accept=".xlsx" required></div>
<div class="nl-form-actions"><button class="btn btn-full" @disabled($classes->isEmpty())>Validar y previsualizar</button></div></form>
@if($classes->isEmpty())<p>Cree primero un aula activa.</p>@endif</section><br>
@endif
<section class="card"><h2>Historial</h2><div class="table-wrapper"><table><thead><tr><th>Solicitud</th><th>Aula</th><th>Estado</th><th>Fecha</th><th></th></tr></thead><tbody>
@forelse($imports as $batch)<tr><td>{{ $batch->id }}</td><td>{{ $batch->classroom_name }}</td><td>{{ ['draft'=>'Borrador','pending'=>'Pendiente','approved'=>'Aprobada','rejected'=>'Rechazada'][$batch->status] ?? $batch->status }}</td><td>{{ $batch->created_at }}</td><td><a href="{{ route($admin?'admin.imports.show':'teacher.imports.show',$batch->id) }}">Ver detalle</a></td></tr>
@empty<tr><td colspan="5">Sin solicitudes.</td></tr>@endforelse</tbody></table></div>
<p>@if($imports->previousPageUrl())<a href="{{ $imports->previousPageUrl() }}">Anterior</a>@endif Página {{ $imports->currentPage() }} de {{ $imports->lastPage() }} @if($imports->nextPageUrl())<a href="{{ $imports->nextPageUrl() }}">Siguiente</a>@endif</p></section></main>
@endsection
