<?php
// Integracion conservadora; conserva el atlas anterior y sus rutas.
declare(strict_types=1);
$root=dirname(__DIR__,2);
$files=['routes/web.php','resources/js/app.js','resources/views/laboratories/atlas-advanced/index.blade.php','tools/neurolab/manifest.json'];
$old=[];foreach($files as $f){$s=file_get_contents($root.'/'.$f);if($s===false)throw new RuntimeException('Falta '.$f);$old[$f]=$s;}
$new=$old;
if(!str_contains($new[$files[0]],'neurolab-atlas331.php')){if(str_contains($new[$files[0]],'?>'))throw new RuntimeException('Revisar cierre PHP');$new[$files[0]].="\nrequire __DIR__.'/neurolab-atlas331.php';\n";}
if(!str_contains($new[$files[1]],'neurolab/atlas331.js'))$new[$files[1]].="\nif (document.getElementById('atlas331')) { import('./neurolab/atlas331.js'); }\n";
if(!str_contains($new[$files[2]],"route('atlas.precision.index')")){$anchor="@section('content')";if(substr_count($new[$files[2]],$anchor)!==1)throw new RuntimeException('Vista original incompatible');$link=<<<'BLADE'
@section('content')
<div style="margin:12px 0"><a class="aa-button" href="{{ route('atlas.precision.index') }}">Explorar atlas de precisión · Giros, surcos y cortes T1 →</a></div>
BLADE;
$new[$files[2]]=str_replace($anchor,$link,$new[$files[2]]);}
$m=json_decode($old[$files[3]],true,512,JSON_THROW_ON_ERROR);foreach(['route_files'=>['routes/neurolab-atlas331.php'],'routes'=>['atlas.precision.index'],'assets'=>['public/neurolab/atlas331/labels.txt','public/neurolab/atlas331/precision.css','resources/js/neurolab/atlas331.js','resources/js/neurolab/atlas331-parser.mjs'],'tests'=>['tests/neurolab/atlas331.test.cjs']] as $k=>$items){if(!is_array($m[$k]??null))throw new RuntimeException('Manifiesto incompatible: '.$k);foreach($items as $item)if(!in_array($item,$m[$k],true))$m[$k][]=$item;}$new[$files[3]]=json_encode($m,JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES|JSON_THROW_ON_ERROR)."\n";
$backup=$root.'/backups/atlas331-'.date('Ymd-His').'-'.bin2hex(random_bytes(3));if(!mkdir($backup,0700,true))throw new RuntimeException('No se pudo respaldar');foreach($old as $f=>$s)if(file_put_contents($backup.'/'.str_replace('/','__',$f),$s)!==strlen($s))throw new RuntimeException('Respaldo incompleto');$written=[];try{foreach($new as $f=>$s){if($s===$old[$f])continue;$written[]=$f;if(file_put_contents($root.'/'.$f,$s,LOCK_EX)!==strlen($s))throw new RuntimeException('Escritura incompleta');}}catch(Throwable $e){foreach($written as $f)file_put_contents($root.'/'.$f,$old[$f],LOCK_EX);throw $e;}echo "Integracion correcta. Respaldo: $backup\n";
