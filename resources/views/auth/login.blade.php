@extends('layouts.app')

@section('title', 'Acceso - INUDI NeuroLab')

@section('content')
<section class="auth-card">
    <p class="accent">ACCESO SEGURO</p>
    <h1>Bienvenido a NeuroLab</h1>
    <p class="muted">Administrador, docente y estudiante.</p>

    <form method="POST" action="{{ route('login.store') }}">
        @csrf

        <label for="login">DNI, ID o correo electr&oacute;nico</label>
        <input id="login" name="login" value="{{ old('login') }}"
            autocomplete="username" required autofocus>

        <label for="password">Contrase&ntilde;a</label>
        <input id="password" type="password" name="password"
            autocomplete="current-password" required>

        <button class="btn btn-full" type="submit">Iniciar sesi&oacute;n</button>
    </form>
    <p><a href="{{ route('password.request') }}">¿Olvidó su contraseña?</a></p>
    <p><a href="{{ route('verification.notice') }}">Confirmar mi correo electrónico</a></p>

    <p class="muted">
        &iquest;Es docente?
        <a href="{{ route('register') }}">Solicitar cuenta</a>
    </p>
</section>
@endsection
