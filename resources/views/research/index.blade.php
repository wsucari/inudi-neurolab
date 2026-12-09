@extends('layouts.app')
@section('title','Protocolos de investigación | INUDI NeuroLab')
@section('content')
<main class="container">
    <h1>Protocolos de investigación</h1>
    <p class="muted">Registro científico separado de las notas. Solo investigaciones con adultos. No ingrese nombres, DNI, diagnósticos ni otros datos identificables.</p>
    <section class="card">
        <h2>Nuevo protocolo</h2>
        <form method="POST" action="{{ route('teacher.research.store') }}">
            @csrf
            <p><label>Título <input name="title" required maxlength="180" value="{{ old('title') }}"></label></p>
            <p><label>Diseño <select name="design" required>@foreach($designs as $key=>$label)<option value="{{ $key }}" @selected(old('design')===$key)>{{ $label }}</option>@endforeach</select></label></p>
            <p><label>Objetivo <textarea name="objective" required maxlength="3000">{{ old('objective') }}</textarea></label></p>
            <p><label>Variable numérica principal <input name="outcome" required maxlength="150" value="{{ old('outcome') }}"></label></p>
            <p><label>Unidad de medida <input name="unit" required maxlength="40" value="{{ old('unit') }}"></label></p>
            <p><label>Segunda variable (obligatoria en correlacional) <input name="outcome_b" maxlength="150" value="{{ old('outcome_b') }}"></label></p>
            <p><label>Unidad de segunda variable <input name="unit_b" maxlength="40" value="{{ old('unit_b') }}"></label></p>
            <p><label>Procedimiento, instrumento, criterios de inclusión y condiciones <textarea name="procedure" required maxlength="5000">{{ old('procedure') }}</textarea></label></p>
            <button class="btn" type="submit">Crear borrador</button>
        </form>
    </section>
    <section class="card"><h2>Mis protocolos</h2>
        <div class="table-wrapper"><table><thead><tr><th>Título</th><th>Diseño</th><th>Estado</th><th>Acción</th></tr></thead><tbody>
        @forelse($items as $item)
            <tr><td>{{ $item->title }}</td><td>{{ $designs[$item->design] ?? $item->design }}</td><td>{{ ['draft'=>'Borrador','active'=>'Activo','closed'=>'Cerrado'][$item->status] ?? $item->status }}</td><td><a class="btn" href="{{ route('teacher.research.show',$item->id) }}">Abrir</a></td></tr>
        @empty<tr><td colspan="4">Todavía no hay protocolos.</td></tr>@endforelse
        </tbody></table></div>{{ $items->links() }}
    </section>
</main>
@endsection
