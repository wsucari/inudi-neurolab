@extends('layouts.app')
@section('title','Catalogo academico - INUDI NeuroLab')
@section('content')
<main class="container">
<a href="{{ route('admin.dashboard') }}">&larr; Panel administrativo</a>
<h1>Cat&aacute;logo acad&eacute;mico</h1>
<div class="card"><h2>Registrar estructura acad&eacute;mica</h2>
<p class="muted">Registre la institución, facultad, programa y periodo. Los registros existentes se reutilizan.</p>
<form class="nl-form-grid" method="POST" action="{{ route('admin.academic.store') }}">@csrf
@foreach(['institution'=>'Instituci&oacute;n','faculty'=>'Facultad','program'=>'Programa de estudios','period'=>'Periodo acad&eacute;mico'] as $field=>$label)
<div class="nl-field"><label for="{{ $field }}">{!! $label !!}</label><input id="{{ $field }}" name="{{ $field }}" value="{{ old($field) }}" maxlength="{{ $field==='period'?50:255 }}" required></div>
@endforeach
<div class="nl-form-actions"><button class="btn btn-full">Guardar cat&aacute;logo</button></div></form></div>
<br><div class="card"><h2>Programas registrados</h2><div class="table-wrapper"><table><thead><tr><th>Instituci&oacute;n</th><th>Facultad</th><th>Programa</th></tr></thead><tbody>
@forelse($programs as $program)<tr><td>{{ $program->faculty->institution->name }}</td><td>{{ $program->faculty->name }}</td><td>{{ $program->name }}</td></tr>@empty<tr><td colspan="3">Sin registros.</td></tr>@endforelse
</tbody></table></div><p>P&aacute;gina {{ $programs->currentPage() }} de {{ $programs->lastPage() }} @if($programs->previousPageUrl()) <a href="{{ $programs->previousPageUrl() }}">Anterior</a> @endif @if($programs->nextPageUrl()) <a href="{{ $programs->nextPageUrl() }}">Siguiente</a> @endif</p></div>
<br><div class="card"><h2>Periodos</h2>@forelse($periods as $period)<p>{{ $period->name }}</p>@empty<p>Sin periodos.</p>@endforelse</div>
</main>
@endsection
