@extends('layouts.app')

@section('title', 'Registro docente - INUDI NeuroLab')

@section('content')
<section class="auth-card auth-card--register">
    <p class="nl-eyebrow">COMUNIDAD ACADÉMICA</p>
    <h1>Registro de docentes</h1>

    <p class="muted">Recibirá un enlace para confirmar su correo. Su solicitud será revisada por un administrador antes de habilitar el acceso.</p>

    <form class="nl-form-grid" method="POST" action="{{ route('register.store') }}">
        @csrf

        <div class="nl-field">
            <label for="first_names">Nombres</label>
            <input id="first_names" name="first_names" autocomplete="given-name" maxlength="150"
                value="{{ old('first_names') }}" required>
        </div>

        <div class="nl-field">
            <label for="last_names">Apellidos</label>
            <input id="last_names" name="last_names" autocomplete="family-name" maxlength="150"
                value="{{ old('last_names') }}" required>
        </div>

        <div class="nl-field">
            <label for="document_type">Tipo de documento</label>
            <select name="document_type" id="document_type">
                @foreach(['DNI'=>'DNI','CE'=>'Carné de extranjería','PASSPORT'=>'Pasaporte','ID'=>'Otro documento'] as $type=>$label)
                    <option value="{{ $type }}"
                        @selected(old('document_type') === $type)>{{ $label }}</option>
                @endforeach
            </select>
        </div>

        <div class="nl-field">
            <label for="document_number">Número de documento</label>
            <input id="document_number" name="document_number" maxlength="50"
                value="{{ old('document_number') }}" required>
        </div>

        <div class="nl-field">
            <label for="email">Correo electrónico</label>
            <input id="email" name="email" type="email" autocomplete="email" maxlength="255"
                value="{{ old('email') }}" required>
        </div>

        <div class="nl-field">
            <label for="institution_id">Universidad o institución</label>
            <select id="institution_id" name="institution_id" required><option value="">Seleccione su institución</option>@foreach($institutions as $institution)<option value="{{ $institution->id }}" @selected(old('institution_id')==$institution->id)>{{ $institution->name }}</option>@endforeach</select>
            <p class="muted">Si su institución no aparece, solicite su incorporación al administrador.</p>
        </div>

        <div class="nl-field">
            <label for="password">Contraseña (mínimo 12 caracteres)</label>
            <input id="password" name="password" type="password"
                autocomplete="new-password" minlength="12" required>
        </div>

        <div class="nl-field">
            <label for="password_confirmation">Confirmar contraseña</label>
            <input id="password_confirmation" name="password_confirmation"
                autocomplete="new-password" type="password" required>
        </div>

        <div class="nl-form-actions">
            <button class="btn btn-full" type="submit">Enviar solicitud</button>
            <p class="muted">¿Ya tiene una cuenta? <a href="{{ route('login') }}">Iniciar sesión</a></p>
        </div>
    </form>
</section>
@endsection
