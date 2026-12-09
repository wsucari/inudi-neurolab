@extends('layouts.app')

@section('title', 'Registro docente - INUDI NeuroLab')

@section('content')
<section class="auth-card">
    <p class="accent">COMUNIDAD ACADEMICA</p>
    <h1>Registro de docentes</h1>

    <p class="muted">Su solicitud sera revisada por un administrador.</p>

    <form method="POST" action="{{ route('register.store') }}">
        @csrf

        <label for="first_names">Nombres</label>
        <input id="first_names" name="first_names"
            value="{{ old('first_names') }}" required>

        <label for="last_names">Apellidos</label>
        <input id="last_names" name="last_names"
            value="{{ old('last_names') }}" required>

        <label for="document_type">Tipo de documento</label>
        <select name="document_type" id="document_type">
            @foreach(['DNI','CE','PASSPORT','ID'] as $type)
                <option value="{{ $type }}"
                    @selected(old('document_type') === $type)>{{ $type }}</option>
            @endforeach
        </select>

        <label for="document_number">Numero de documento</label>
        <input id="document_number" name="document_number"
            value="{{ old('document_number') }}" required>

        <label for="email">Correo electronico</label>
        <input id="email" name="email" type="email"
            value="{{ old('email') }}" required>

        <label for="institution">Universidad o institucion</label>
        <input id="institution" name="institution"
            value="{{ old('institution') }}" required>

        <label for="password">Contrasena (minimo 12 caracteres)</label>
        <input id="password" name="password" type="password"
            autocomplete="new-password" minlength="12" required>

        <label for="password_confirmation">Confirmar contrasena</label>
        <input id="password_confirmation" name="password_confirmation"
            autocomplete="new-password" type="password" required>

        <button class="btn btn-full" type="submit">Enviar solicitud</button>
    </form>
</section>
@endsection