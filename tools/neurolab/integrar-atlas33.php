<?php
// Integracion conservadora: no reemplaza archivos centrales completos.
declare(strict_types=1);
$root=dirname(__DIR__,2);
$paths=['routes/web.php','resources/js/app.js','resources/views/layouts/app.blade.php','tools/neurolab/manifest.json'];
$old=[];foreach($paths as $f){$s=file_get_contents($root.'/'.$f);if($s===false)throw new RuntimeException('No se pudo leer '.$f);$old[$f]=$s;}
$new=$old;
$r=$paths[0];if(!str_contains($new[$r],'neurolab-atlas-advanced.php')){if(str_contains($new[$r],'?>'))throw new RuntimeException('Revisar cierre PHP en web.php');$new[$r].="\n// Modulo 33: atlas avanzado.\nrequire __DIR__.'/neurolab-atlas-advanced.php';\n";}
$j=$paths[1];if(!str_contains($new[$j],'neurolab/atlas-advanced.js'))$new[$j].="\n// Modulo 33: carga diferida del atlas avanzado.\nif (document.getElementById('atlas-advanced')) {\n    import('./neurolab/atlas-advanced.js');\n}\n";
$l=$paths[2];if(!str_contains($new[$l],"route('atlas.advanced.index')")){$anchor='Biblioteca científica</a></section>';$link=<<<'BLADE'
Biblioteca científica</a>@if(Route::has('atlas.advanced.index'))<a href="{{ route('atlas.advanced.index') }}" @if(request()->routeIs('atlas.advanced.*')) aria-current="page" @endif><span class="nl-dot" aria-hidden="true"></span>Atlas cerebral avanzado</a>@endif</section>
BLADE;
if(substr_count($new[$l],$anchor)!==1)throw new RuntimeException('La plantilla difiere del modulo 31; no se realizaron cambios.');$new[$l]=str_replace($anchor,$link,$new[$l]);}
$m=$paths[3];$manifest=json_decode($new[$m],true,512,JSON_THROW_ON_ERROR);foreach(['route_files'=>'routes/neurolab-atlas-advanced.php','routes'=>'atlas.advanced.index','tests'=>'tests/neurolab/atlas-advanced-test.php'] as $k=>$v){if(!is_array($manifest[$k]??null))throw new RuntimeException('Manifiesto invalido');if(!in_array($v,$manifest[$k],true))$manifest[$k][]=$v;}
foreach(['public/neurolab/atlas-advanced.css','resources/js/neurolab/atlas-advanced.js','public/neurolab/models/brain_atlas.glb'] as $v)if(!in_array($v,$manifest['assets'],true))$manifest['assets'][]=$v;
$new[$m]=json_encode($manifest,JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES|JSON_THROW_ON_ERROR)."\n";
$backup=$root.'/backups/atlas33-'.date('Ymd-His').'-'.bin2hex(random_bytes(3));if(!mkdir($backup,0700,true))throw new RuntimeException('No se pudo crear respaldo');
foreach($old as $f=>$s){if(file_put_contents($backup.'/'.str_replace('/','__',$f),$s)!==strlen($s))throw new RuntimeException('No se pudo respaldar '.$f);}
$written=[];try{foreach($new as $f=>$s){if($s===$old[$f])continue;$written[]=$f;if(file_put_contents($root.'/'.$f,$s,LOCK_EX)!==strlen($s))throw new RuntimeException('Error de escritura '.$f);}}catch(Throwable $e){foreach($written as $f)file_put_contents($root.'/'.$f,$old[$f],LOCK_EX);throw $e;}
echo "Integracion completada. Respaldo: $backup\n";
