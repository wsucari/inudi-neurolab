@extends('layouts.app')
@section('title','Calificaciones docentes')
@section('content')
<main class="container"><h1>Calificaciones y retroalimentación</h1><p>Revise las entregas y publique una nota por intento. Las notas publicadas no se pueden editar en esta versión.</p>
<section class="card"><div class="table-wrapper"><table><thead><tr><th>Evaluación</th><th>Estudiante</th><th>Intento</th><th>Puntos automáticos</th><th>Nota / 20</th><th>Acción</th></tr></thead><tbody>
@forelse($rows as $r)<tr><td>{{ $r->title }}</td><td>{{ $r->name }}</td><td>{{ $r->attempt_number }}</td><td>{{ $r->auto_points }} / {{ $r->max_points }}</td><td>{{ $r->published_at ? number_format($r->grade,2) : 'Sin publicar' }}</td><td><a href="{{ route('teacher.grades.review',$r->id) }}">{{ $r->published_at ? 'Consultar' : 'Revisar y publicar' }}</a></td></tr>
@empty<tr><td colspan="6">No existen entregas para revisar.</td></tr>@endforelse
</tbody></table></div>{{ $rows->links() }}</section></main>
@endsection
