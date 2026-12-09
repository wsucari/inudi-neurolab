@extends('layouts.app')
@section('title','Detalle del protocolo | INUDI NeuroLab')
@section('content')
<main class="container">
    <a href="{{ route('teacher.research.index') }}">Volver a protocolos</a>
    <h1>{{ $p->title }}</h1>
    <section class="card">
        <p>Estado: {{ ['draft'=>'Borrador','active'=>'Activo','closed'=>'Cerrado'][$p->status] ?? $p->status }}</p>
        <p>Diseño: {{ \App\Services\Neurolab\ResearchRules::DESIGNS[$p->design] ?? $p->design }}</p>
        <p>Objetivo: {{ $p->objective }}</p><p>Variable: {{ $p->outcome }} ({{ $p->unit }})</p>
        @if($p->outcome_b)<p>Segunda variable: {{ $p->outcome_b }} ({{ $p->unit_b }})</p>@endif
        <p>Procedimiento: {{ $p->procedure }}</p>
        <p>Referencia ética: {{ $p->ethics_reference ?? 'Pendiente' }} · Consentimiento: {{ $p->consent_version ?? 'Pendiente' }}</p>
        <h2>Grupos</h2><ul>@foreach($groups as $g)<li>{{ $g->name }}</li>@endforeach</ul>
        @if($p->status==='draft')
            <form method="POST" action="{{ route('teacher.research.group',$p->id) }}">@csrf
                <label>Nombre del grupo <input name="name" required maxlength="80"></label> <button class="btn">Añadir grupo</button>
            </form>
            <h2>Activación</h2><p class="muted">La referencia declarada no sustituye la evaluación ni aprobación de un comité de ética. Conserve el consentimiento firmado en un repositorio autorizado separado.</p>
            <form class="nl-form-grid" method="POST" action="{{ route('teacher.research.activate',$p->id) }}">@csrf
                <label>Referencia de aprobación ética <input name="ethics_reference" required maxlength="180"></label>
                <label>Versión del consentimiento <input name="consent_version" required maxlength="60"></label>
                <label><input type="checkbox" name="ethics_confirm" value="1" required> Confirmo que cuento con aprobación ética aplicable.</label>
                <label><input type="checkbox" name="adults_only" value="1" required> El estudio se limita a personas adultas.</label>
                <div class="nl-form-actions"><button class="btn">Activar protocolo</button></div>
            </form>
        @endif
    </section>
    @if($p->status==='active')
        <section class="card"><h2>Registrar participante</h2><p class="muted">Se genera un código aleatorio. No registre identidad ni vincule la participación con las calificaciones.</p>
            <form class="nl-form-grid" method="POST" action="{{ route('teacher.research.participant',$p->id) }}">@csrf
                <label>Grupo <select name="group_id" required>@foreach($groups as $g)<option value="{{ $g->id }}">{{ $g->name }}</option>@endforeach</select></label>
                <label>Fecha del consentimiento <input type="date" name="consent_date" max="{{ now()->toDateString() }}" required></label>
                <label><input type="checkbox" name="consent_confirm" value="1" required> Confirmo consentimiento informado voluntario documentado.</label>
                <label><input type="checkbox" name="adult_confirm" value="1" required> Confirmo mayoría de edad.</label>
                <div class="nl-form-actions"><button class="btn">Generar código</button></div>
            </form>
        </section>
    @endif
    <section class="card"><h2>Participantes y mediciones</h2>
        <p class="muted">Datos introducidos manualmente, no certificados por el laboratorio. Las personas retiradas quedan excluidas del análisis futuro.</p>
        @forelse($participants as $person)
            <article class="card">
                <h3>{{ $person->code }}</h3><p>{{ $person->group_name }} · {{ $person->withdrawn_at ? 'Retirado' : 'Consentimiento registrado' }}</p>
                <p>Fecha de consentimiento: {{ $person->consent_date }}</p>
                @if(!$person->withdrawn_at)
                    @foreach($measurements->get($person->id,collect()) as $m)
                        <p>{{ ['pre'=>'Pretest','post'=>'Postest','single'=>'Medición única'][$m->phase] ?? $m->phase }}: {{ $m->value }} {{ $p->unit }} @if($m->value_b!==null) · {{ $m->value_b }} {{ $p->unit_b }} @endif ({{ $m->observed_on }})</p>
                    @endforeach
                    @if($p->status==='active')
                        <form class="nl-form-grid" method="POST" action="{{ route('teacher.research.measure',[$p->id,$person->id]) }}">@csrf
                            <label>Fase <select name="phase">@foreach($phases as $phase)<option value="{{ $phase }}">{{ ['pre'=>'Pretest','post'=>'Postest','single'=>'Medición única'][$phase] }}</option>@endforeach</select></label>
                            <label>{{ $p->outcome }} <input name="value" type="number" step="0.000001" required></label>
                            @if($p->outcome_b)<label>{{ $p->outcome_b }} <input name="value_b" type="number" step="0.000001" required></label>@endif
                            <label>Fecha <input name="observed_on" type="date" max="{{ now()->toDateString() }}" required></label>
                            <div class="nl-form-actions"><button class="btn">Registrar medición</button></div>
                        </form>
                    @endif
                    <form method="POST" action="{{ route('teacher.research.withdraw',[$p->id,$person->id]) }}">@csrf
                        <p><label><input type="checkbox" name="confirm" value="1" required> Confirmar retiro del participante</label> <button class="btn">Registrar retiro</button></p>
                    </form>
                @endif
            </article>
        @empty<p>No hay participantes registrados.</p>@endforelse
        {{ $participants->links() }}
    </section>
    @if($p->status==='active')<section class="card"><h2>Cierre del protocolo</h2><form method="POST" action="{{ route('teacher.research.close',$p->id) }}">@csrf
        <label><input type="checkbox" name="confirm" value="1" required> Confirmo el cierre definitivo de la recolección.</label> <button class="btn">Cerrar protocolo</button>
    </form></section>@endif
</main>
@endsection
