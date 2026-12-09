@extends('layouts.app')

@section('content')
<main class="container nl-home">
    <section class="hero card nl-home-hero">
        <div>
            <p class="nl-eyebrow">LABORATORIO UNIVERSITARIO VIRTUAL</p>

            <h1>Explora el cerebro.
                <span class="accent">Comprende el aprendizaje.</span>
            </h1>

            <p class="muted">
                Neurociencia aplicada a la educaci&oacute;n,
                experimentaci&oacute;n cognitiva y formaci&oacute;n universitaria.
            </p>

            @auth
                <a href="{{ route('dashboard') }}" class="btn">Mi laboratorio</a>
            @else
                <a href="{{ route('login') }}" class="btn">Ingresar al laboratorio</a>
            @endauth
        </div>

        <svg viewBox="0 0 400 350" role="img"
             aria-label="Representacion artistica de una red cerebral">
            <circle cx="200" cy="175" r="165"
                fill="#0d9488" fill-opacity=".06" stroke="#294056"/>
            <circle cx="200" cy="175" r="150"
                fill="none" stroke="#294056" stroke-dasharray="5 8"/>
            <path d="M200 55 C150 15 80 45 75 95
                C20 95 15 155 45 190
                C20 260 90 300 145 280
                Q175 320 200 290
                Q225 320 255 280
                C310 300 380 260 355 190
                C385 155 380 95 325 95
                C320 45 250 15 200 55Z"
                fill="#0d9488" fill-opacity=".13"
                stroke="#2dd4bf" stroke-width="2"/>

            <g stroke="#2dd4bf" fill="none" opacity=".7">
                <path d="M200 55V290 M75 95L120 75L160 130L200 175
                    L145 230L145 280 M325 95L280 75L240 130L200 175
                    L255 230L255 280 M45 190L95 165L160 130
                    M355 190L305 165L240 130 M95 165L145 230
                    L200 260L255 230L305 165 M120 75L280 75"/>
            </g>

            @foreach([[200,55],[75,95],[120,75],[160,130],[200,175],[145,230],[145,280],[325,95],[280,75],[240,130],[255,230],[255,280],[45,190],[95,165],[355,190],[305,165],[200,260],[200,290]] as $p)
                <circle cx="{{ $p[0] }}" cy="{{ $p[1] }}" r="9"
                    fill="#2dd4bf" opacity=".18"/>
                <circle cx="{{ $p[0] }}" cy="{{ $p[1] }}" r="4"
                    fill="#5eead4"/>
            @endforeach
        </svg>
    </section>

    <section class="grid nl-home-features" aria-label="Recursos de NeuroLab">
        @foreach([
            'Atlas cerebral' => 'Exploración de estructuras anatómicas.',
            'Simulaciones' => 'Procesos neuronales y cognitivos.',
            'Experimentos' => 'Actividades de atención, memoria y aprendizaje.',
            'Evaluaciones' => 'Aprendizaje y seguimiento académico.',
        ] as $title => $description)
            <article class="card">
                <h2 class="accent">{{ $title }}</h2>
                <p>{{ $description }}</p>
                <small class="muted">Acceso con cuenta institucional</small>
            </article>
        @endforeach
    </section>
</main>
@endsection
