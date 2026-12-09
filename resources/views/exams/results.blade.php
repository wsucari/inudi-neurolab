@extends('layouts.app')
@section('title','Resultados de evaluación')
@section('content')
<main class="container"><h1>{{ $e->title }}</h1><p><a href="{{ route('teacher.exams.index') }}">Volver a evaluaciones</a></p><section class="card"><div class="table-wrapper"><table><thead><tr><th>Estudiante</th><th>Intento</th><th>Estado</th><th>Puntos automáticos</th><th>Entrega</th></tr></thead><tbody>@forelse($attempts as $a)<tr><td>{{ $a->name }}</td><td>{{ $a->attempt_number }}</td><td>{{ ['expired'=>'Vencido','submitted'=>'Entregado','pending_review'=>'Pendiente de revisión','in_progress'=>'En curso (consulte plazo)'][$a->status] ?? $a->status }}</td><td>{{ $a->auto_points ?? '—' }} / {{ $a->max_points }}</td><td>{{ $a->submitted_at ?? '—' }}</td></tr>@empty<tr><td colspan="5">Sin intentos.</td></tr>@endforelse</tbody></table></div>{{ $attempts->links() }}</section></main>
@endsection
