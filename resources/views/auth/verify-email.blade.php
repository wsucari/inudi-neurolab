@extends('layouts.app')

@section('title', 'Confirmar correo - INUDI NeuroLab')

@section('content')
<section class="auth-card">
    <p class="accent">CONFIRMACIÓN DE CORREO</p>
    <h1>Verifique su correo electrónico</h1>
    @auth
        <p>Para continuar, abra el enlace enviado a <strong>{{ auth()->user()->email }}</strong>.</p>
    @else
        <p>Abra el enlace de confirmación que recibió al registrarse. Si necesita otro enlace, ingrese su correo.</p>
    @endauth
    <p class="muted">El enlace vence en {{ config('auth.verification.expire') }} minutos. Revise también la carpeta de correo no deseado.</p>
    <form method="POST" action="{{ route('verification.send') }}">
        @csrf
        @guest
            <label for="email">Correo electrónico</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" autocomplete="email" maxlength="255" required>
        @endguest
        <button class="btn btn-full" type="submit">Enviar enlace de confirmación</button>
    </form>
    <p class="muted">Confirmar el correo no habilita por sí solo una cuenta pendiente. El registro docente requiere además la aprobación del administrador. Los estudiantes deben completar su activación institucional.</p>
    @guest
        <p><a href="{{ route('login') }}">Volver al inicio de sesión</a></p>
    @endguest
</section>
@endsection
