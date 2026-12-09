@extends('layouts.app')
@section('title','Reporte científico | INUDI NeuroLab')
@include('reports.print')

@section('content')
@php
    $fmt = fn($v) => $v===null?'—':number_format($v,4,'.','');
    $pFmt = fn($v) => $v===null?'—':($v<0.0001?' < 0.0001':number_format($v,4,'.',''));
@endphp
<div class="container">
    <div class="no-print"><a href="{{ route('teacher.reports.scientific.index') }}">Volver a reportes</a> <button type="button" class="btn" data-neurolab-print>Imprimir / Guardar PDF</button></div>
    <p>INUDI NeuroLab · Reporte científico de consulta interna · {{ now()->format('d/m/Y H:i') }}</p>
    <h1>{{ $p->title }}</h1>
    <p>{{ $p->design }} · {{ $p->status==='closed'?'Cerrado':'Activo: resultados preliminares' }}</p>
    <p>{{ $p->outcome }} ({{ $p->unit }}) @if($cor) / {{ $p->outcome_b }} ({{ $p->unit_b }}) @endif</p>
    <div class="grid">
        <div class="card"><strong>{{ count($rows) }}</strong><p>Participantes no retirados</p></div>
        <div class="card"><strong>{{ $complete }}</strong><p>Pares completos</p></div>
        <div class="card"><strong>{{ count($rows)-$complete }}</strong><p>Registros incompletos</p></div>
        <div class="card"><strong>{{ $withdrawn }}</strong><p>Retirados excluidos</p></div>
    </div>
    <p class="muted">Análisis de casos completos por grupo; sin imputación. Los datos faltantes pueden introducir sesgo. Los valores n corresponden a pares completos, no a todas las mediciones disponibles.</p>
    @foreach($summaries as $s)
        <div class="card table-wrapper">
            <h2>{{ $s['name'] }}</h2>
            <p>{{ $s['a']['n'] }} de {{ $s['total'] }} participantes con pares completos.</p>
            <table><thead><tr><th>Serie</th><th>n</th><th>Media</th><th>Mediana</th><th>DE muestral</th><th>Mín.</th><th>Máx.</th></tr></thead><tbody>
            @foreach(($cor?[$p->outcome=>$s['a']]:['Pretest'=>$s['a']]) as $label=>$d)
                <tr><th>{{ $label }}</th><td>{{ $d['n'] }}</td>@foreach(['mean','median','sd','min','max'] as $k)<td>{{ $fmt($d[$k]) }}</td>@endforeach</tr>
            @endforeach
            <tr><th>{{ $cor?$p->outcome_b:'Postest' }}</th><td>{{ $s['b']['n'] }}</td>@foreach(['mean','median','sd','min','max'] as $k)<td>{{ $fmt($s['b'][$k]) }}</td>@endforeach</tr>
            @unless($cor)
                <tr><th>Cambio (post − pre)</th><td>{{ $s['delta']['n'] }}</td>@foreach(['mean','median','sd','min','max'] as $k)<td>{{ $fmt($s['delta'][$k]) }}</td>@endforeach</tr>
            @endunless
            </tbody></table>
            @if($cor)
                <p>Pearson r = {{ $fmt($s['test']['pearson']) }} · p bilateral = {{ $pFmt($s['test']['p']) }} · Spearman rho = {{ $fmt($s['test']['spearman']) }} (descriptivo)</p>
            @elseif($s['test'])
                <p>t relacionada = {{ $fmt($s['test']['t']) }} · gl = {{ $fmt($s['test']['df']) }} · p bilateral = {{ $pFmt($s['test']['p']) }} · Cohen dz = {{ $fmt($s['test']['dz']) }}</p>
            @else
                <p>t relacionada no estimable: menos de dos pares o variación de los cambios igual a cero.</p>
            @endif
        </div>
    @endforeach
    @if($overall)
        <div class="card"><h2>Correlación global (grupos combinados)</h2><p>n = {{ $overall['n'] }} · Pearson r = {{ $fmt($overall['pearson']) }} · p bilateral = {{ $pFmt($overall['p']) }} · Spearman rho = {{ $fmt($overall['spearman']) }}</p><p>La mezcla de grupos puede distorsionar la asociación. Correlación no implica causalidad.</p></div>
    @endif
    @if(in_array($p->design,['quasiexperimental','experimental'],true))
        <div class="card"><h2>Comparación de cambios entre grupos</h2>
        @if($between)
            <p>{{ $groups[0]->name }} menos {{ $groups[1]->name }}: diferencia media = {{ $fmt($between['difference']) }} · t de Welch = {{ $fmt($between['t']) }} · gl = {{ $fmt($between['df']) }} · p bilateral = {{ $pFmt($between['p']) }}.</p>
        @else
            <p>No estimable: se requieren exactamente dos grupos con al menos dos pares completos por grupo y variación suficiente.</p>
        @endif
        <p>La comparación de cambios no sustituye un análisis ANCOVA ni demuestra causalidad.</p></div>
    @endif
    <div class="card">
        <h2>Consideraciones metodológicas</h2>
        <p>Las pruebas paramétricas son exploratorias: t relacionada requiere diferencias aproximadamente normales e independientes entre participantes; Welch requiere grupos independientes y cambios aproximadamente normales; Pearson requiere linealidad, observaciones independientes y supuestos de inferencia apropiados. Revise valores atípicos y el diseño. No se comprueba normalidad automáticamente ni se corrige por comparaciones múltiples. Un p pequeño no certifica un efecto causal. Spearman se presenta sin p.</p>
        <p>La exportación incluye registros incompletos con celdas vacías, pero excluye retirados. Los códigos son seudónimos, no anonimización. Custodie el CSV y no lo publique sin autorización.</p>
        <a class="btn no-print" href="{{ route('teacher.research-stats.export',$p->id) }}">Exportar CSV seudonimizado</a>
    </div>
</div>
@endsection
