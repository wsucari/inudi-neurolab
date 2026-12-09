<?php
// Actualizacion reversible del atlas profundo, sin tocar los datos ni las rutas.
$root=dirname(__DIR__,2);$src=__DIR__.'/atlas3321/';
$map=['atlas332.js'=>'resources/js/neurolab/atlas332.js','atlas332-worker.mjs'=>'resources/js/neurolab/atlas332-worker.mjs','atlas332-smooth.mjs'=>'resources/js/neurolab/atlas332-smooth.mjs','index.blade.php'=>'resources/views/laboratories/atlas-deep/index.blade.php'];
foreach(['resources/js/neurolab/atlas332-model.mjs','resources/js/neurolab/atlas331-parser.mjs','routes/neurolab-atlas332.php'] as $f)if(!is_file("$root/$f"))throw new RuntimeException('Instale primero 33.2: '.$f);
$old=[];$new=[];foreach($map as $s=>$f){$old[$f]=is_file("$root/$f")?file_get_contents("$root/$f"):null;$new[$f]=file_get_contents($src.$s);if($old[$f]===false||$new[$f]===false)throw new RuntimeException('Lectura incompleta');}
foreach(['resources/js/neurolab/atlas332.js','resources/views/laboratories/atlas-deep/index.blade.php'] as $f)if($old[$f]===null||!str_contains($old[$f],'atlas332'))throw new RuntimeException('Version previa incompatible: '.$f);
$b="$root/backups/atlas3321-".date('Ymd-His').'-'.bin2hex(random_bytes(3));if(!mkdir($b,0700,true))throw new RuntimeException('Respaldo');foreach($old as $f=>$s)if($s!==null&&file_put_contents($b.'/'.str_replace('/','__',$f),$s)!==strlen($s))throw new RuntimeException('Respaldo incompleto');
try{foreach($new as $f=>$s)if(file_put_contents("$root/$f",$s,LOCK_EX)!==strlen($s))throw new RuntimeException('Escritura incompleta');}catch(Throwable $e){foreach($old as $f=>$s){if($s===null){if(is_file("$root/$f"))unlink("$root/$f");}else file_put_contents("$root/$f",$s,LOCK_EX);}throw $e;}echo "Actualizacion 33.2.1 correcta. Respaldo: $b\n";
