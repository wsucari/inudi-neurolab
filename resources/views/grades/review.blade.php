@extends('layouts.app')
@section('title','Revisión de evaluación')
@section('content')
<main class="container"><a href="{{ route('teacher.grades.index') }}">Volver a calificaciones</a><h1>{{ $a->title }}</h1><p>{{ $a->name }} · Intento {{ $a->attempt_number }} · Puntos automáticos {{ $a->auto_points }}/{{ $a->max_points }}</p>
@if($a->published_at)<section class="card"><h2>Nota publicada: {{ number_format($a->grade,2) }}/20</h2><p>{{ $a->feedback }}</p></section>@endif
<form method="POST" action="{{ route('teacher.grades.publish',$a->id) }}">@csrf
@foreach($items as $i=>$item)
<section class="card"><h3>{{ $i+1 }}. {{ $item['prompt'] }}</h3><p>Máximo: {{ $item['points'] }} puntos.</p>
@if($item['type']==='open')
<p><strong>Respuesta:</strong> {{ $answers[$i] ?? 'Sin respuesta' }}</p><p><strong>Rúbrica:</strong> {{ $item['schema']['rubric'] }}</p>
@else
<p><strong>Respuesta registrada:</strong> {{ is_array($answers[$i]??null) ? json_encode($answers[$i],JSON_UNESCAPED_UNICODE) : ($answers[$i]??'Sin respuesta') }}</p>
@endif
@if($scores[$i]===null)
@if($a->published_at)<p>Puntos de revisión: {{ $manual[$i] }}</p>@else<label for="m{{ $i }}">Puntos de revisión (entero)</label><input id="m{{ $i }}" name="manual[{{ $i }}]" type="number" min="0" max="{{ $item['points'] }}" step="1" required value="{{ old('manual.'.$i) }}">@endif
@else<p>Puntos originales: {{ $scores[$i] }}</p>@endif
</section>
@endforeach
@if(!$a->published_at)<section class="card"><label for="feedback">Retroalimentación general</label><textarea id="feedback" name="feedback" maxlength="5000" rows="5">{{ old('feedback') }}</textarea><p><label><input type="checkbox" name="confirm" value="1" required> Confirmo que la nota será publicada y no podrá editarse en esta versión.</label></p><button class="btn" type="submit">Publicar calificación</button></section>@endif
</form></main>
@endsection
