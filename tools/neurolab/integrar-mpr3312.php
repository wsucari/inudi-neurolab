<?php
// Actualiza únicamente los puntos de integración del visor 33.1.1.
$root=dirname(__DIR__,2);
$js='resources/js/neurolab/atlas331.js';$view='resources/views/laboratories/atlas-precision/index.blade.php';
$old=[];foreach([$js,$view] as $f){$old[$f]=file_get_contents("$root/$f");if($old[$f]===false)throw new RuntimeException('Falta '.$f);}
if(str_contains($old[$js],'import {createMpr}')){if(!str_contains($old[$view],'id="p331-mpr"'))throw new RuntimeException('Integracion parcial');echo "Ya integrado.\n";exit;}
function patch($s,$a,$b){if(substr_count($s,$a)!==1)throw new RuntimeException('Punto de integracion incompatible: '.$a);return str_replace($a,$b,$s);}
$j=$old[$js];if(!str_contains($j,'aparc.a2009s_aseg.mgz')||!str_contains($j,'Math.abs(x-0.9)'))throw new RuntimeException('Aplique primero la correccion 33.1.1');
$j="import {createMpr} from './atlas331-mpr.mjs';\n".$j;
$j=patch($j,'let windowMax=255;','let mpr=null,marker=null,pendingPoint=null;let windowMax=255;');
$j=patch($j,'list();paint();draw();if(focus)','list();paint();draw();mpr?.highlight(e.id);if(focus)');
$j=patch($j,"$('slice').value=best;draw();","$('slice').value=best;draw();mpr?.locate(axis,best);");
$j=patch($j,'windowMax=max||255;draw();','windowMax=max||255;draw();mpr=createMpr($(\'mpr-body\'),scan,seg,lookup,colors,(e,p,id)=>{if(e)choose(e,false);},point=>{pendingPoint=point;if(marker){marker.position.set(...point);render();}});$(\'mpr-state\').textContent=\'Volúmenes cargados. Seleccione un punto para sincronizar los tres planos.\';');
$j=patch($j,'scene=new THREE.Scene();camera=','scene=new THREE.Scene();marker=new THREE.Mesh(new THREE.SphereGeometry(1.4,16,12),new THREE.MeshBasicMaterial({color:0x5eead4,depthTest:false}));marker.renderOrder=100;marker.visible=false;scene.add(marker);if(pendingPoint){marker.position.set(...pendingPoint);marker.visible=true;}camera=');
$j=patch($j,'marker.position.set(...point);render();','marker.position.set(...point);marker.visible=true;render();');
$v=patch($old[$view],"@endpush\n@section('content')","<link rel=\"stylesheet\" href=\"{{ asset('neurolab/atlas331/mpr.css') }}\">\n@endpush\n@section('content')");
$v=patch($v,'<h2>Cortes de resonancia T1 y segmentación</h2>','<section id="p331-mpr"><h2>Estación multiplanar · 33.1.2</h2><p id="p331-mpr-state">Esperando volúmenes verificados…</p><div id="p331-mpr-body"></div><p class="p331-muted">Marcador 3D de posición tkregister; puede quedar proyectado sobre la superficie. No es una estructura segmentada.</p></section><h2>Corte individual (visor original)</h2>');
$b="$root/backups/mpr3312-".date('Ymd-His').'-'.bin2hex(random_bytes(3));if(!mkdir($b,0700,true))throw new RuntimeException('Respaldo');foreach($old as $f=>$s)if(file_put_contents($b.'/'.str_replace('/','__',$f),$s)!==strlen($s))throw new RuntimeException('Respaldo incompleto');
try{foreach([$js=>$j,$view=>$v] as $f=>$s)if(file_put_contents("$root/$f",$s,LOCK_EX)!==strlen($s))throw new RuntimeException('Escritura incompleta');}catch(Throwable $e){foreach($old as $f=>$s)file_put_contents("$root/$f",$s);throw $e;}echo "Integracion correcta. Respaldo: $b\n";
