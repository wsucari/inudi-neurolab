@extends('layouts.app')
@section('title','Estadística avanzada | INUDI NeuroLab')
@section('content')
<div class="container" style="max-width:1050px;margin:auto">
<a href="{{ route('labs.index') }}">← Biblioteca científica</a>
@if(Route::has('teacher.research-stats.index')) <a href="{{ route('teacher.research-stats.index') }}"> · Estadística de protocolos</a> @endif
<section class="card"><h1>IC-03 · Estadística avanzada</h1><p>Analice dos columnas numéricas sin enviar datos al servidor. Seleccione la prueba según el diseño y los supuestos; la normalidad por sí sola no determina la elección.</p><p>Utilice datos desidentificados. No se guardan resultados institucionales.</p></section>
<section class="card"><h2>1. Datos</h2><label for="stats46-file">CSV numérico (encabezado A,B; coma como separador, punto decimal; sin celdas vacías)</label><input id="stats46-file" type="file" accept=".csv,text/csv"><p>Para grupos independientes, esta versión exige igual número de filas por grupo. Para pares, cada fila debe corresponder a la misma unidad. El ejemplo es sintético.</p><label for="stats46-data">Datos de análisis</label><textarea id="stats46-data" rows="12" style="width:100%;font-family:monospace">A,B
12,14
15,18
10,11
13,16
18,20
11,15</textarea></section>
<section class="card"><h2>2. Procedimiento</h2><label for="stats46-method">Prueba</label><select id="stats46-method"><option value="paired">t pareada</option><option value="welch">t de Welch</option><option value="corr">Pearson</option><option value="spearman">Spearman (descriptivo)</option><option value="mann">Mann–Whitney</option><option value="wilcoxon">Wilcoxon pareado</option><option value="normal">Jarque–Bera (n ≥ 50 por columna)</option></select><button class="btn" id="stats46-run" type="button">Analizar</button><button class="btn" id="stats46-export" type="button" disabled>Exportar informe JSON</button></section>
<section class="card"><h2>3. Resultados y supuestos</h2><pre id="stats46-result" aria-live="polite" style="white-space:pre-wrap;overflow-wrap:anywhere"></pre><p>p bilateral. IC del 95 % para diferencias de medias. Un p ausente indica que no se calcula inferencia en esa condición. No interprete ausencia de significación como equivalencia.</p></section></div>
@endsection
@push('scripts')
<script src="{{ asset('neurolab/stats46/model.js') }}" defer></script><script src="{{ asset('neurolab/stats46/ui.js') }}" defer></script>
@endpush
