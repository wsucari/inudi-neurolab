@extends('layouts.app')
@section('title','Evaluaciones docentes')
@section('content')
<main class="container"><h1>Evaluaciones</h1><section class="card"><h2>Publicar evaluación</h2><form class="nl-form-grid" method="POST" action="{{ route('teacher.exams.store') }}">@csrf
<label>Aula <select name="classroom_id" required>@foreach($classrooms as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach</select></label>
<label>Laboratorio <select name="lab_slug" required>@foreach($labs as $slug=>$lab)<option value="{{ $slug }}">{{ $lab['title'] }}</option>@endforeach</select></label>
<label>Título <input name="title" required maxlength="150" value="{{ old('title') }}"></label>
<label>Inicio <input type="datetime-local" name="starts_at" required value="{{ old('starts_at') }}"></label>
<label>Vencimiento <input type="datetime-local" name="due_at" required value="{{ old('due_at') }}"></label>
<label>Duración (minutos) <input type="number" name="minutes" min="1" max="180" value="{{ old('minutes',30) }}" required></label>
<label>Intentos <input type="number" name="max_attempts" min="1" max="10" value="{{ old('max_attempts',1) }}" required></label>
<p class="nl-field--full">Preguntas por dificultad (máximo 30 en total). Se conserva una copia del banco al publicar. El puntaje máximo puede variar según los ítems sorteados.</p>
@foreach(['basic'=>'Básicas','medium'=>'Intermedias','advanced'=>'Avanzadas'] as $key=>$label)
<label>{{ $label }} <input type="number" name="{{ $key }}" min="0" max="30" value="{{ old($key,0) }}" required></label>
@endforeach
<div class="nl-form-actions"><button class="btn" type="submit">Publicar evaluación</button></div></form></section>
<section class="card"><h2>Evaluaciones publicadas</h2>@forelse($exams as $e)<p>{{ $e->title }} · {{ $e->due_at }} <a class="btn" href="{{ route('teacher.exams.results',$e->id) }}">Resultados</a></p>@empty<p>Sin evaluaciones.</p>@endforelse {{ $exams->links() }}</section></main>
@endsection
