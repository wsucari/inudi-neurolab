@extends('layouts.app')
@section('title','Recuperar acceso | INUDI NeuroLab')
@section('content')
<section class="auth-card"><h1>Recuperar acceso</h1><p>Ingrese el correo de su cuenta. Si está activa, le enviaremos un enlace temporal.</p>
<form method="POST" action="{{ route('password.email') }}">@csrf<label for="email">Correo electrónico</label><input type="email" id="email" name="email" required autocomplete="email" maxlength="255" value="{{ old('email') }}"><button class="btn btn-full" type="submit">Solicitar enlace</button></form><p><a href="{{ route('login') }}">Volver al acceso</a></p></section>
@endsection
