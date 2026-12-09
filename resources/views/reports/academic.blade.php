@extends('layouts.app')
@section('title','Reporte académico | INUDI NeuroLab')
@include('reports.print')

@section('content')
<main class="container">
    <h1>Reporte académico por aula</h1>
    <p>INUDI NeuroLab · Documento de consulta interna · {{ now()->format('d/m/Y H:i') }}</p>
    <div class="no-print"><a class="btn" href="{{ route('teacher.reports.scientific.index') }}">Reportes científicos</a> <button class="btn" type="button" data-neurolab-print>Imprimir / Guardar PDF</button></div>
    <p class="muted">Indicadores descriptivos de sus propias aulas. Las entregas no equivalen a aprendizaje demostrado.</p>
    @if($classroom)
        <form method="GET" action="{{ route('teacher.reports.index') }}" class="card">
            <label for="classroom_id">Seleccione el aula</label>
            <select id="classroom_id" name="classroom_id">
                @foreach($classrooms as $c)
                    <option value="{{ $c->id }}" @selected($c->id == $classroom->id)>{{ $c->name }} — {{ $c->section }} — {{ $c->period }}{{ $c->active ? '' : ' (inactiva)' }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn">Consultar</button>
        </form>
        <h2>{{ $classroom->name }} — {{ $classroom->section }}</h2>
        <p class="muted">Periodo: {{ $classroom->period }}. Corte: {{ now()->format('d/m/Y H:i') }}.</p>
        <div class="grid" style="grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:1rem">
            @foreach([['Matriculados',$students],['Prácticas iniciadas por fecha',$nPractices],['Evaluaciones iniciadas por fecha',$nExams],['Tasa de entrega de prácticas',$practiceRate===null?'Sin datos':number_format($practiceRate,1).'%'],['Tasa de entrega de evaluaciones',$examRate===null?'Sin datos':number_format($examRate,1).'%'],['Promedio de notas publicadas',$average===null?'Sin datos':number_format($average,2).' / 20']] as [$label,$value])
                <section class="card"><p class="muted">{{ $label }}</p><h2 class="accent">{{ $value }}</h2></section>
            @endforeach
        </div>
        <section class="card">
            <h2>Cobertura de actividades</h2>
            <p>Prácticas: {{ $practiceDelivered }} de {{ $students*$nPractices }} oportunidades entregadas.</p>
            <p>Evaluaciones: {{ $examDelivered }} de {{ $students*$nExams }} oportunidades entregadas.</p>
            <p>Evaluaciones con nota publicada: {{ $gradeCount }} de {{ $examDelivered }} entregas distintas.</p>
            <p class="muted">La unidad es estudiante × actividad. Se cuenta una sola entrega por estudiante y actividad. Se incluyen actividades publicadas cuya fecha de apertura ya pasó, aun si están vigentes o vencidas. Las futuras y retiradas no se cuentan.</p>
        </section>
        <section class="card">
            <h2>Distribución de notas publicadas</h2>
            @if(!$gradeCount)<p class="muted">Todavía no existen notas publicadas en el universo seleccionado.</p>@else
                @foreach($bins as $bin)
                    <div style="margin:0.8rem 0">
                        <label>{{ $bin['label'] }}: {{ $bin['count'] }} nota(s)</label><br>
                        <progress max="{{ $gradeCount }}" value="{{ $bin['count'] }}" style="width:100%"></progress>
                    </div>
                @endforeach
            @endif
            <p class="muted">Se utiliza la nota del último intento publicado de cada estudiante por evaluación. El promedio es descriptivo, no un promedio ponderado del curso. Los intervalos no representan aprobación o desaprobación.</p>
        </section>
        <section class="card">
            <h2>Seguimiento individual</h2>
            <div class="table-wrapper"><table>
                <thead><tr><th>Estudiante</th><th>Estado de cuenta</th><th>Prácticas entregadas</th><th>Evaluaciones entregadas</th><th>Evaluaciones calificadas</th><th>Promedio descriptivo</th></tr></thead>
                <tbody>
                    @forelse($rows as $r)
                        <tr><td>{{ $r->name }}</td><td>{{ ['active'=>'Activa','pending'=>'Pendiente','suspended'=>'Suspendida'][$r->status] ?? $r->status }}</td><td>{{ $r->practices }}/{{ $nPractices }}</td><td>{{ $r->exams }}/{{ $nExams }}</td><td>{{ $r->graded }}</td><td>{{ $r->average===null?'Sin nota':number_format($r->average,2) }}</td></tr>
                    @empty<tr><td colspan="6">No hay estudiantes matriculados.</td></tr>@endforelse
                </tbody>
            </table></div>
            <p>Registro completo del aula, sin paginación.</p>
            <a class="btn no-print" href="{{ route('teacher.reports.academic.export',['classroom_id'=>$classroom->id]) }}">Descargar CSV del aula</a>
            <p class="muted">Incluye las matrículas actuales, también cuentas pendientes o suspendidas. No reconstruye matrículas históricas ni diagnostica dificultades cognitivas.</p>
        </section>
    @else
        <section class="card"><p>No tiene aulas registradas.</p><a class="btn" href="{{ route('teacher.classrooms.index') }}">Mis aulas</a></section>
    @endif
</main>
@endsection
