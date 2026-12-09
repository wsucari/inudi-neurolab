@extends('layouts.app')

@section('title', 'Gestión de estudiantes - INUDI NeuroLab')

@section('content')

<main class="container">

    {{-- Encabezado del módulo --}}
    <p class="accent">ADMINISTRACIÓN ACADÉMICA</p>

    <h1>Gestión de estudiantes</h1>

    <p class="muted">
        Administración, activación y seguimiento de cuentas estudiantiles.
    </p>

    {{-- Indicadores generales --}}
    <section class="grid">

        @foreach([
            'total' => 'Registrados',
            'active' => 'Activos',
            'pending' => 'Pendientes',
            'suspended' => 'Suspendidos',
        ] as $key => $label)

            <article class="card">
                <div class="metric">{{ $stats[$key] }}</div>
                <div class="muted">{{ $label }}</div>
            </article>

        @endforeach

    </section>

    <br>

    {{-- Buscador y listado --}}
    <section class="card">

        <h2>Estudiantes registrados</h2>

        <form method="GET" action="{{ route('admin.students.index') }}">

            <label for="search">Buscar estudiante</label>

            <input
                id="search"
                name="search"
                value="{{ $search }}"
                placeholder="DNI, nombres, apellidos o correo">

            <br><br>

            <button class="btn" type="submit">
                Buscar
            </button>

            <a href="{{ route('admin.students.index') }}">
                Limpiar búsqueda
            </a>

        </form>

        <br>

        <div class="table-wrapper">

            <table>
                <thead>
                    <tr>
                        <th>N.º</th>
                        <th>DNI / ID</th>
                        <th>Estudiante</th>
                        <th>Correo electrónico</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($students as $student)

                        <tr>

                            <td>
                                {{ $students->firstItem() + $loop->index }}
                            </td>

                            <td>{{ $student->document_number }}</td>

                            <td>
                                {{ $student->last_names }},
                                {{ $student->first_names }}
                            </td>

                            <td>{{ $student->email }}</td>

                            <td>
                                @switch($student->status)

                                    @case('active')
                                        <span class="nl-status-badge nl-status-badge--active">
                                            Activo
                                        </span>
                                        @break

                                    @case('pending')
                                        <span class="nl-status-badge nl-status-badge--pending">
                                            Pendiente
                                        </span>
                                        @break

                                    @case('suspended')
                                        <span class="nl-status-badge nl-status-badge--suspended">
                                            Suspendido
                                        </span>
                                        @break

                                    @default
                                        {{ $student->statusLabel() }}

                                @endswitch
                            </td>

                            <td>

                                @if($student->status === 'pending')

                                    <form method="POST"
                                        action="{{ route('admin.students.activation', $student) }}">

                                        @csrf

                                        <button class="btn" type="submit">
                                            Enviar activación
                                        </button>

                                    </form>

                                @endif

                                @if(in_array($student->status, ['active', 'pending'], true))

                                    <form method="POST"
                                        action="{{ route('admin.students.status', $student) }}">

                                        @csrf
                                        @method('PATCH')

                                        <input type="hidden" name="status"
                                            value="suspended">

                                        <button class="btn" type="submit">
                                            Suspender
                                        </button>

                                    </form>

                                @elseif($student->status === 'suspended')

                                    @if($student->email_verified_at)

                                        <form method="POST"
                                            action="{{ route('admin.students.status', $student) }}">

                                            @csrf
                                            @method('PATCH')

                                            <input type="hidden" name="status"
                                                value="active">

                                            <button class="btn" type="submit">
                                                Rehabilitar
                                            </button>

                                        </form>

                                    @else

                                        <form method="POST"
                                            action="{{ route('admin.students.restore', $student) }}">

                                            @csrf
                                            @method('PATCH')

                                            <button class="btn" type="submit">
                                                Restaurar pendiente
                                            </button>

                                        </form>

                                    @endif

                                @endif

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6">
                                No se encontraron estudiantes.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <p class="muted">
            Total de resultados: {{ $students->total() }}
        </p>

        @if($students->previousPageUrl())
            <a href="{{ $students->previousPageUrl() }}">
                Anterior
            </a>
        @endif

        Página {{ $students->currentPage() }}
        de {{ $students->lastPage() }}

        @if($students->nextPageUrl())
            <a href="{{ $students->nextPageUrl() }}">
                Siguiente
            </a>
        @endif

    </section>

</main>

@endsection
