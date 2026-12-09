@extends('layouts.app')
@section('title','Intento de evaluación')
@section('content')
<main class="container"><h1>Intento {{ $a->attempt_number }}</h1><p><a href="{{ route('student.exams.index') }}">Mis evaluaciones</a></p>
@if($a->status==='in_progress')
<p>Fecha límite: {{ $a->deadline }}. Entregue antes del vencimiento. No se guardan borradores.</p><p id="exam-clock" role="status" data-seconds="{{ max(0,(int) now()->diffInSeconds(\Illuminate\Support\Carbon::parse($a->deadline),false)) }}"></p>
<form method="POST" action="{{ route('student.exams.submit',$a->id) }}" id="exam-form">@csrf
@foreach($items as $i=>$p)<fieldset class="card"><legend>Pregunta {{ $i+1 }} · {{ $p['points'] }} puntos</legend><p>{{ $p['prompt'] }}</p>
@if(in_array($p['type'],['single','multiple','anatomy'],true))
@foreach($p['options'] as $o)<label style="display:block"><input type="{{ $p['type']==='multiple'?'checkbox':'radio' }}" name="answer[{{ $i }}][]" value="{{ $o['token'] }}"> {{ $o['label'] }}</label>@endforeach
@elseif($p['type']==='boolean')
<label><input type="radio" name="answer[{{ $i }}]" value="1"> Verdadero</label><label><input type="radio" name="answer[{{ $i }}]" value="0"> Falso</label>
@elseif(in_array($p['type'],['ordering','matching'],true))
<p>Seleccione una opción distinta en cada posición.</p>@foreach($p['options'] as $j=>$unused)<label style="display:block">{{ $p['type']==='matching'?$p['left'][$j]:'Posición '.($j+1) }} <select name="answer[{{ $i }}][]"><option value="">Sin respuesta</option>@foreach($p['options'] as $o)<option value="{{ $o['token'] }}">{{ $o['label'] }}</option>@endforeach</select></label>@endforeach
@else
<label>Respuesta <textarea name="answer[{{ $i }}]" maxlength="{{ $p['type']==='open'?5000:1000 }}" rows="{{ $p['type']==='open'?5:2 }}"></textarea></label>
@endif</fieldset>@endforeach
<button class="btn" type="submit">Entregar definitivamente</button></form>
@else <section class="card"><p>Estado: {{ ['expired'=>'Vencido','submitted'=>'Entregado','pending_review'=>'Pendiente de revisión'][$a->status] ?? $a->status }}</p>@if($a->auto_points!==null)<p>Puntos automáticos: {{ $a->auto_points }} / {{ $a->max_points }} (no es una calificación oficial).</p>@endif</section>@endif</main>
@endsection
@push('scripts')
<script>
// El reloj es orientativo: el servidor aplica el vencimiento real.
(()=>{const el=document.getElementById('exam-clock');if(!el)return;const end=performance.now()+Number(el.dataset.seconds)*1000;function tick(){const s=Math.max(0,Math.ceil((end-performance.now())/1000));el.textContent=`Tiempo restante aproximado: ${Math.floor(s/60)}:${String(s%60).padStart(2,'0')}`;if(s===0){document.querySelectorAll('#exam-form input,#exam-form select,#exam-form textarea,#exam-form button').forEach(e=>e.disabled=true);clearInterval(timer);}}const timer=setInterval(tick,250);tick();})();
</script>
@endpush
