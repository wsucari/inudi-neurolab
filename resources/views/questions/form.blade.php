{{-- Formulario compartido. Las claves correctas solo se muestran al docente propietario. --}}
@csrf
<div class="nl-form-grid">
<label>Laboratorio <select name="lab_slug" required>@foreach($labs as $slug=>$lab)<option value="{{ $slug }}" @selected(old('lab_slug',$item->lab_slug??'')===$slug)>{{ $lab['title'] }}</option>@endforeach</select></label>
<label>Tipo <select name="type" required>@foreach($types as $key=>$label)<option value="{{ $key }}" @selected(old('type',$item->type??'single')===$key)>{{ $label }}</option>@endforeach</select></label>
<label class="nl-field--full">Enunciado <textarea name="prompt" required maxlength="5000" rows="4">{{ old('prompt',$item->prompt??'') }}</textarea></label>
<label>Dificultad <select name="difficulty">@foreach(['basic'=>'Básica','medium'=>'Intermedia','advanced'=>'Avanzada'] as $key=>$label)<option value="{{ $key }}" @selected(old('difficulty',$item->difficulty??'medium')===$key)>{{ $label }}</option>@endforeach</select></label>
<label>Puntaje <input type="number" name="points" min="1" max="100" required value="{{ old('points',$item->points??1) }}"></label>
<label class="nl-field--full">Respuestas / estructura JSON <textarea name="answer_schema" rows="7" required maxlength="24000">{{ old('answer_schema',$item->answer_schema??'{"options":["Axón","Soma","Dendrita"],"correct":[0]}') }}</textarea></label>
<details class="nl-field--full"><summary>Ejemplos de estructura por tipo (índices desde cero)</summary>
<pre>single / anatomy: {"options":["Axón","Soma"],"correct":[0]}
multiple: {"options":["A","B","C"],"correct":[0,2]}
boolean: {"correct":true}
fill: {"accepted":["axón","axon"]}
matching: {"pairs":[{"left":"A","right":"1"},{"left":"B","right":"2"}]}
ordering: {"order":["Primero","Segundo","Tercero"]}
open: {"rubric":"Criterio 1: precisión conceptual; criterio 2: argumentación."}</pre>
<p>La identificación anatómica es textual en esta versión; no incluye regiones gráficas.</p></details>
<label class="nl-field--full">Retroalimentación <textarea name="feedback" maxlength="5000" rows="3">{{ old('feedback',$item->feedback??'') }}</textarea></label>
<div class="nl-form-actions"><button class="btn" type="submit">Guardar pregunta</button></div>
</div>
