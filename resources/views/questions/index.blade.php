@extends('layouts.app')
@section('title','Banco de preguntas | INUDI NeuroLab')
@section('content')
<main class="container">
<h1>Banco de preguntas</h1><p class="muted">Gestione sus ítems privados para futuras evaluaciones.</p>
<section class="card"><h2>Nueva pregunta</h2><form method="POST" action="{{ route('teacher.questions.store') }}">@include('questions.form')</form></section>
<section class="card"><h2>Mis preguntas</h2>
<form class="nl-filter-grid" method="GET"><label>Laboratorio <select name="lab"><option value="">Todos</option>@foreach($labs as $slug=>$lab)<option value="{{ $slug }}" @selected(request('lab')===$slug)>{{ $lab['title'] }}</option>@endforeach</select></label><label>Tipo <select name="type"><option value="">Todos</option>@foreach($types as $key=>$label)<option value="{{ $key }}" @selected(request('type')===$key)>{{ $label }}</option>@endforeach</select></label><button class="btn">Filtrar</button></form>
<div class="table-wrapper"><table><thead><tr><th>Enunciado</th><th>Laboratorio</th><th>Tipo</th><th>Puntos</th><th>Estado</th><th>Acciones</th></tr></thead><tbody>
@forelse($questions as $q)<tr><td>{{ $q->prompt }}</td><td>{{ $labs[$q->lab_slug]['title']??$q->lab_slug }}</td><td>{{ $types[$q->type]??$q->type }}</td><td>{{ $q->points }}</td><td>{{ $q->status==='active'?'Activa':'Archivada' }}</td><td><a href="{{ route('teacher.questions.edit',$q->id) }}">Editar</a>@if($q->status==='active')<form method="POST" action="{{ route('teacher.questions.archive',$q->id) }}">@csrf @method('PATCH')<button class="btn">Archivar</button></form>@endif</td></tr>@empty<tr><td colspan="6">No hay preguntas registradas.</td></tr>@endforelse
</tbody></table></div>{{ $questions->links() }}</section></main>
@endsection
