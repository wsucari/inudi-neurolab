@extends('layouts.app')

@section('title', 'Administración - INUDI NeuroLab')

@section('content')
<main class="container">
    <p class="accent">ADMINISTRACIÓN GENERAL</p>
    <h1>Panel administrativo</h1>
    <p class="muted">Bienvenido, {{ auth()->user()->name }}</p>

    <section class="grid">
        @foreach($stats as $label => $value)
            <article class="card">
                <div class="metric">{{ $value }}</div>
                <div class="muted">{{ $label }}</div>
            </article>
        @endforeach
    </section>

    <br>

    <section class="card">
        <h2>Gestión de docentes</h2>
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Docente</th>
                        <th>Institución</th>
                        <th>Correo</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($teachers as $teacher)
                        <tr>
                            <td>{{ $teacher->name }}</td>
                            <td>{{ $teacher->institution }}</td>
                            <td>{{ $teacher->email }}<br><small class="muted">{{ $teacher->hasVerifiedEmail() ? 'Correo confirmado' : 'Confirmación pendiente' }}</small></td>
                            <td>{{ $teacher->statusLabel() }}</td>
                            <td>
                                <form method="POST"
                                    action="{{ route('admin.teachers.status', $teacher) }}">
                                    @csrf
                                    @method('PATCH')
                                    <label for="teacher-institution-{{ $teacher->id }}">Institución</label>
                                    <select id="teacher-institution-{{ $teacher->id }}" name="institution_id"><option value="">Seleccione institución</option>@foreach($institutions as $institution)<option value="{{ $institution->id }}" @selected($teacher->institution_id===$institution->id)>{{ $institution->name }}</option>@endforeach</select>

                                    <select name="status" aria-label="Estado">
                                        @foreach([
                                            'pending' => 'Pendiente',
                                            'active' => 'Habilitado',
                                            'observed' => 'Observado',
                                            'rejected' => 'Rechazado',
                                            'suspended' => 'Suspendido',
                                        ] as $value => $label)
                                            <option value="{{ $value }}"
                                                @selected($teacher->status === $value)>
                                                {{ $label }}
                                            </option>
                                        @endforeach
                                    </select>

                                    <button class="btn" type="submit">Guardar</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">No existen docentes registrados.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <p>
            @if($teachers->previousPageUrl())
                <a href="{{ $teachers->previousPageUrl() }}">Anterior</a>
            @endif

            Página {{ $teachers->currentPage() }} de {{ $teachers->lastPage() }}

            @if($teachers->nextPageUrl())
                <a href="{{ $teachers->nextPageUrl() }}">Siguiente</a>
            @endif
        </p>
    </section>
</main>
@endsection
