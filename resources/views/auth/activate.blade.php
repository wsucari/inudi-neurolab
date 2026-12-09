@extends('layouts.app')

@section('title', 'Activación de cuenta - INUDI NeuroLab')

@section('content')

<section class="auth-card">

    <p class="accent">ACTIVACIÓN ESTUDIANTIL</p>

    @if($record)

        <h1>Bienvenido(a), {{ $record->first_names }}</h1>

        <p class="muted">
            Establezca su contraseña personal para comenzar
            a utilizar INUDI NeuroLab.
        </p>

        <form method="POST"
            action="{{ route('activation.store', ['token' => $token]) }}">

            @csrf

            <label for="password">Nueva contraseña</label>

            <input
                id="password"
                name="password"
                type="password"
                minlength="12"
                maxlength="72"
                autocomplete="new-password"
                required>

            <p class="muted">
                Utilice al menos 12 caracteres.
            </p>

            <label for="password_confirmation">
                Confirmar contraseña
            </label>

            <input
                id="password_confirmation"
                name="password_confirmation"
                type="password"
                autocomplete="new-password"
                required>

            <button class="btn btn-full" type="submit">
                Activar mi cuenta
            </button>

        </form>

    @else

        <h1>Enlace no disponible</h1>

        <p class="muted">
            El enlace ha vencido, ya fue utilizado
            o no corresponde a una cuenta pendiente.
        </p>

        <p>
            Comuníquese con la administración para solicitar
            un nuevo enlace de activación.
        </p>

        <a class="btn" href="{{ route('login') }}">
            Volver al inicio de sesión
        </a>

    @endif

</section>

@endsection
