@extends('layouts.app')
@section('title','Estadística científica | INUDI NeuroLab')
@section('content')
<div class="container">
    <h1>Estadística científica</h1>
    <p class="muted">Seleccione un protocolo propio activo o cerrado. Los análisis de protocolos activos son preliminares.</p>
    <a class="btn" href="{{ route('teacher.research.index') }}">Gestionar protocolos</a>
    <div class="card table-wrapper">
        <table><thead><tr><th>Protocolo</th><th>Diseño</th><th>Estado</th><th>Acción</th></tr></thead><tbody>
        @forelse($items as $item)
            <tr><td>{{ $item->title }}</td><td>{{ $item->design }}</td><td>{{ $item->status==='closed'?'Cerrado':'Activo' }}</td><td><a class="btn" href="{{ route('teacher.reports.scientific.show',$item->id) }}">Analizar</a></td></tr>
        @empty
            <tr><td colspan="4">No hay protocolos disponibles.</td></tr>
        @endforelse
        </tbody></table>{{ $items->links() }}
    </div>
</div>
@endsection
