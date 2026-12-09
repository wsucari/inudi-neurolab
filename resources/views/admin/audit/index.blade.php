@extends('layouts.app')
@section('title','Auditoría institucional')
@section('content')
<div class="container">
    <h1>Auditoría institucional</h1>
    <p class="muted">Bitácora de solicitudes y referencias numéricas de registros afectados. Una respuesta 2xx o 3xx no demuestra por sí sola que una operación académica se haya completado. No se guardan contraseñas, tokens ni contenidos académicos.</p>
    <div class="card">
        <form class="nl-filter-grid" method="GET" action="{{ route('admin.audit.index') }}">
            <div class="nl-field"><label for="actor">ID de usuario</label>
            <input id="actor" name="actor" type="number" min="1" value="{{ $filters['actor'] ?? '' }}"></div>
            <div class="nl-field"><label for="role">Rol</label>
            <select id="role" name="role"><option value="">Todos</option>@foreach(['admin'=>'Administrador','teacher'=>'Docente','student'=>'Estudiante'] as $key=>$name)<option value="{{ $key }}" @selected(($filters['role'] ?? '') === $key)>{{ $name }}</option>@endforeach</select></div>
            <div class="nl-field"><label for="status">Clase HTTP</label>
            <select id="status" name="status"><option value="">Todas</option>@foreach([2,3,4,5] as $n)<option value="{{ $n }}" @selected((string)($filters['status'] ?? '') === (string)$n)>{{ $n }}xx</option>@endforeach</select></div>
            <div class="nl-form-actions"><button class="btn" type="submit">Filtrar</button>
            <a href="{{ route('admin.audit.index') }}">Limpiar</a></div>
        </form>
    </div>
    <div class="card table-wrapper">
        <p>{{ $events->total() }} eventos encontrados.</p>
        <table><thead><tr><th>ID</th><th>Fecha</th><th>Usuario</th><th>Rol</th><th>Ruta</th><th>Método</th><th>HTTP</th><th>Registros</th></tr></thead><tbody>
        @forelse($events as $event)
            <tr><td>{{ $event->id }}</td><td>{{ $event->occurred_at }}</td><td>{{ $event->actor_id ?? '—' }}</td><td>{{ $event->actor_role ?? '—' }}</td><td>{{ $event->route_name }}</td><td>{{ $event->http_method }}</td><td>{{ $event->http_status }}</td><td>{{ $event->resource_refs ?? '—' }}</td></tr>
        @empty
            <tr><td colspan="8">No existen eventos para este filtro.</td></tr>
        @endforelse
        </tbody></table>
        {{ $events->links() }}
    </div>
</div>
@endsection
