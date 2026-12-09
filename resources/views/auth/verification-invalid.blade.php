@extends('layouts.app')

@section('title', 'Enlace de confirmación - INUDI NeuroLab')

@section('content')
<section class="auth-card">
    <p class="accent">CONFIRMACIÓN DE CORREO</p>
    <h1>No se pudo confirmar el correo</h1>
    @if($differentAccount ?? false)
        <p>La sesión abierta corresponde a otra cuenta. Cierre esa sesión y vuelva a abrir el enlace del correo.</p>
        <form method="POST" action="{{ route('logout') }}">@csrf<button class="btn btn-full" type="submit">Cerrar sesión</button></form>
    @else
        <p>El enlace no es válido, venció o ya no corresponde al correo de la cuenta.</p>
        <a class="btn" href="{{ route('verification.notice') }}">Solicitar otro enlace</a>
    @endif
    <p class="muted">La confirmación no cambia el estado de aprobación de una cuenta.</p>
</section>
@endsection
