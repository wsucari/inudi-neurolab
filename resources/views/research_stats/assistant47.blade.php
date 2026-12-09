@extends('layouts.app')
@section('title','Asistente científico | INUDI NeuroLab')
@section('content')
<div class="card" style="max-width:1000px;margin:auto">
<p class="muted">IC-06 · Investigación científica · Módulo 47</p>
<h1>INUDI Scientific Assistant</h1>
<p>Asistente de preparación metodológica y de prompts. Funciona mediante plantillas deterministas locales; no incorpora un modelo generativo ni envía información a servicios externos.</p>
<p><strong>Privacidad:</strong> no introduzca nombres, DNI, correos, historias clínicas ni datos identificables de participantes. La confirmación no sustituye una revisión de privacidad.</p>
<form id="assistant47" method="post" class="nl-form-grid">
<div class="nl-field"><label for="a47-task">Tarea</label><select id="a47-task" name="task" required><option value="protocol">Diseño metodológico</option><option value="experiment">Diseño experimental</option><option value="statistics">Orientación estadística</option><option value="assessment">Evaluación educativa</option><option value="report">Reporte científico</option><option value="feedback">Retroalimentación formativa</option></select></div>
<div class="nl-field"><label for="a47-design">Diseño declarado</label><select id="a47-design" name="design"><option value="unknown">Por determinar</option><option value="correlational">Correlacional</option><option value="paired">Mediciones relacionadas</option><option value="independent">Grupos independientes</option><option value="descriptive">Descriptivo</option></select></div>
<div class="nl-field nl-field--full"><label for="a47-topic">Tema (sin datos personales)</label><input id="a47-topic" name="topic" maxlength="500" required placeholder="Ej. Atención selectiva y aprendizaje"></div>
<div class="nl-field nl-field--full"><label for="a47-goal">Objetivo o contexto metodológico</label><textarea id="a47-goal" name="goal" maxlength="2000" rows="4"></textarea></div>
<label><input type="checkbox" name="confirm" required> Confirmo que no he introducido datos personales o confidenciales.</label>
<div class="nl-form-actions"><button class="btn" type="submit" disabled id="assistant47-generate">Preparar prompt científico</button></div>
</form>
<p id="assistant47-status" role="status" aria-live="polite"></p>
<div class="nl-field"><label for="assistant47-output">Borrador de instrucciones (seleccionable)</label><textarea id="assistant47-output" readonly rows="14" style="width:100%"></textarea></div>
<button class="btn" id="assistant47-download" type="button" disabled>Exportar TXT</button>
<h2>Revisión antes de utilizar IA</h2><ul><li>Compruebe los supuestos y el diseño con el investigador.</li><li>Verifique cada referencia en la fuente original.</li><li>No sustituya datos observados por resultados generados.</li><li>Si usa un servicio externo, revise sus políticas institucionales de privacidad y autorización.</li></ul>
<p>Referencia: <a href="https://www.unesco.org/en/articles/guidance-generative-ai-education-and-research" rel="noopener noreferrer">UNESCO (2023), orientación sobre IA generativa en educación e investigación</a>.</p>
</div>
<script src="{{ asset('neurolab/assistant47/model.js') }}" defer></script>
<script src="{{ asset('neurolab/assistant47/ui.js') }}" defer></script>
@endsection
