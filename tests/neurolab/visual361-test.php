<?php
// Pruebas estructurales: no equivalen a validacion visual ni cientifica.
$root=dirname(__DIR__,2);$count=0;
function verify($ok,$name){global $count;if(!$ok){fwrite(STDERR,"FALLO: $name\n");exit(1);}$count++;}
foreach(['neurona-3d','sinapsis','neurotransmisores'] as $v){$s=file_get_contents($root.'/resources/views/laboratories/'.$v.'.blade.php');verify(substr_count($s,"@include('laboratories.partials.visual361'")===1,$v.' incluye visor');verify(substr_count($s,"@vite('resources/js/app.js')")===1,$v.' carga app.js');}
$s=file_get_contents($root.'/resources/js/app.js');verify(substr_count($s,'// INUDI Visual 36.1')===1,'carga unica');verify(str_contains($s,"import('./neurolab/visual361.js')"),'importacion dinamica');
foreach(['resources/js/neurolab/visual361.js','public/neurolab/visual361.css','resources/views/laboratories/partials/visual361.blade.php'] as $f)verify(is_file($root.'/'.$f),$f);
echo "$count comprobaciones estructurales: correctas.\n";
