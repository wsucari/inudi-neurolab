@extends('layouts.app')
@section('title','Intento de evaluación')
@section('content')
<main class="container"><h1>Intento {{ $a->attempt_number }}</h1><p><a href="{{ route('student.exams.index') }}">Mis evaluaciones</a></p>
@if($a->status==='in_progress')
<div class="nl-exam-status"><p id="exam-clock" role="timer" data-seconds="{{ max(0,(int) now()->diffInSeconds(\Illuminate\Support\Carbon::parse($a->deadline),false)) }}"></p><p id="exam-save-status" role="status">{{ $a->draft_saved_at ? 'Avance recuperado: '.$a->draft_saved_at : 'Los avances se guardan automáticamente mientras haya conexión.' }}</p></div>
<p>Vencimiento: {{ $a->deadline }}. Al finalizar el plazo se entregará el último avance guardado. Puede reanudar este intento desde otro dispositivo.</p>
<noscript><p class="alert">El guardado automático requiere JavaScript. Entregue el formulario antes del vencimiento.</p></noscript>
<form method="POST" action="{{ route('student.exams.submit',$a->id) }}" id="exam-form" data-save-url="{{ route('student.exams.save',$a->id) }}" data-revision="{{ $a->draft_revision }}">@csrf
@foreach($items as $i=>$p)<fieldset class="card"><legend>Pregunta {{ $i+1 }} · {{ $p['points'] }} puntos</legend><p>{{ $p['prompt'] }}</p>
@php($saved = old('answer.'.$i, $draft[$i] ?? null))
@if(in_array($p['type'],['single','multiple','anatomy'],true))
@foreach($p['options'] as $o)<label><input type="{{ $p['type']==='multiple'?'checkbox':'radio' }}" name="answer[{{ $i }}][]" value="{{ $o['token'] }}" @checked(in_array($o['token'], (array)$saved, true))> {{ $o['label'] }}</label>@endforeach
@elseif($p['type']==='boolean')
<label><input type="radio" name="answer[{{ $i }}]" value="1" @checked($saved==='1')> Verdadero</label><label><input type="radio" name="answer[{{ $i }}]" value="0" @checked($saved==='0')> Falso</label>
@elseif(in_array($p['type'],['ordering','matching'],true))
<p>Seleccione una opción distinta en cada posición.</p>@foreach($p['options'] as $j=>$unused)<label>{{ $p['type']==='matching'?$p['left'][$j]:'Posición '.($j+1) }} <select name="answer[{{ $i }}][]"><option value="">Sin respuesta</option>@foreach($p['options'] as $o)<option value="{{ $o['token'] }}" @selected(($saved[$j]??null)===$o['token'])>{{ $o['label'] }}</option>@endforeach</select></label>@endforeach
@else
<label>Respuesta <textarea name="answer[{{ $i }}]" maxlength="{{ $p['type']==='open'?5000:1000 }}" rows="{{ $p['type']==='open'?5:2 }}">{{ $saved }}</textarea></label>
@endif</fieldset>@endforeach
<div class="nl-page-actions"><button class="btn" type="button" id="exam-save">Guardar avance</button><button class="btn" type="submit">Entregar evaluación</button></div></form>
@else <section class="card"><p>Estado: {{ ['expired'=>'Vencido sin avance guardado','submitted'=>'Entregado','pending_review'=>'Pendiente de revisión'][$a->status] ?? $a->status }}</p>@if($a->auto_points!==null)<p>Puntos automáticos: {{ $a->auto_points }} / {{ $a->max_points }} (la calificación oficial se consulta después de su publicación).</p>@endif</section>@endif</main>
@endsection
@push('scripts')
<script src="{{ \App\Services\Neurolab\Assets::url('neurolab/exam.js') }}" defer></script>
@endpush
