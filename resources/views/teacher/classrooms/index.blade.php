@extends('layouts.app')
@section('title','Mis aulas - INUDI NeuroLab')
@section('content')
<main class="container">
<a href="{{ route('teacher.dashboard') }}">&larr; Panel docente</a><h1>Mis aulas</h1>
<div class="card"><h2>Crear aula</h2>
@if($programs->isEmpty() || $periods->isEmpty())
<p class="muted">Solicite al administrador que registre el programa y periodo de su instituci&oacute;n.</p>
@else
<form method="POST" action="{{ route('teacher.classrooms.store') }}">@csrf
<label for="academic_program_id">Programa</label><select id="academic_program_id" name="academic_program_id" required>@foreach($programs as $program)<option value="{{ $program->id }}" @selected(old('academic_program_id')==$program->id)>{{ $program->faculty->name }} / {{ $program->name }}</option>@endforeach</select>
<label for="academic_period_id">Periodo</label><select id="academic_period_id" name="academic_period_id" required>@foreach($periods as $period)<option value="{{ $period->id }}" @selected(old('academic_period_id')==$period->id)>{{ $period->name }}</option>@endforeach</select>
<label for="name">Asignatura</label><input id="name" name="name" value="{{ old('name') }}" maxlength="150" required>
<label for="section">Grupo o secci&oacute;n</label><input id="section" name="section" value="{{ old('section') }}" maxlength="40" required>
<button class="btn btn-full">Crear aula</button></form>
@endif</div><br>
<section class="grid">@forelse($classrooms as $classroom)<article class="card"><h2 class="accent">{{ $classroom->name }}</h2><p>{{ $classroom->program->name }}</p><p>Grupo {{ $classroom->section }} &middot; {{ $classroom->period->name }}</p><small class="muted">{{ $classroom->active ? 'Activa' : 'Inactiva' }}</small></article>@empty<p>No tiene aulas registradas.</p>@endforelse</section>
<p>P&aacute;gina {{ $classrooms->currentPage() }} de {{ $classrooms->lastPage() }} @if($classrooms->previousPageUrl()) <a href="{{ $classrooms->previousPageUrl() }}">Anterior</a> @endif @if($classrooms->nextPageUrl()) <a href="{{ $classrooms->nextPageUrl() }}">Siguiente</a> @endif</p>
</main>
@endsection
