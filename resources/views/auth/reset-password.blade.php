@extends('layouts.app')
@section('title','Restablecer contraseña | INUDI NeuroLab')
@section('content')
<section class="auth-card"><h1>Nueva contraseña</h1><form method="POST" action="{{ route('password.update') }}">@csrf<input type="hidden" name="token" value="{{ $token }}"><label for="email">Correo electrónico</label><input type="email" id="email" name="email" required autocomplete="email" value="{{ old('email',$email) }}"><label for="password">Contraseña (mínimo 12 caracteres)</label><input type="password" id="password" name="password" required minlength="12" autocomplete="new-password"><label for="password_confirmation">Confirmar contraseña</label><input type="password" id="password_confirmation" name="password_confirmation" required minlength="12" autocomplete="new-password"><button class="btn btn-full" type="submit">Guardar contraseña</button></form></section>
@endsection
