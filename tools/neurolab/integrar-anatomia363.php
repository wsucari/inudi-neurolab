<?php
declare(strict_types=1);
// Integracion conservadora: no sustituye el laboratorio ni sus algoritmos.
$root=dirname(__DIR__,2);$file='resources/views/laboratories/sistema-nervioso.blade.php';$manifest='tools/neurolab/manifest.json';
try {
$old=[];foreach([$file,$manifest] as $f){$s=file_get_contents("$root/$f");if($s===false)throw new RuntimeException("Falta $f");$old[$f]=$s;}
$s=$old[$file];$include="@include('laboratories.partials.anatomia363')";
if(!str_contains($s,$include)){ $anchor='<section class="n35-card"><h2>01';if(substr_count($s,$anchor)!==1)throw new RuntimeException('Vista incompatible. No se modifica.');$s=str_replace($anchor,$include."\n".$anchor,$s); }
$m=json_decode($old[$manifest],true,512,JSON_THROW_ON_ERROR);foreach(['assets'=>['public/neurolab/anatomia363/catalog.json','public/neurolab/anatomia363/atlas.css','public/neurolab/anatomia363/atlas.js','resources/views/laboratories/partials/anatomia363.blade.php'],'tests'=>['tests/neurolab/anatomia363-test.php']] as $k=>$files){foreach($files as $f)if(!in_array($f,$m[$k],true))$m[$k][]=$f;}
$new=[$file=>$s,$manifest=>json_encode($m,JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES|JSON_THROW_ON_ERROR)."\n"];
$b="$root/backups/anatomia363-".date('Ymd-His').'-'.bin2hex(random_bytes(3));if(!mkdir($b,0700,true))throw new RuntimeException('Respaldo fallido');foreach($old as $f=>$v)if(file_put_contents($b.'/'.str_replace('/','__',$f),$v)!==strlen($v))throw new RuntimeException('Respaldo incompleto');
try{foreach($new as $f=>$v)if(file_put_contents("$root/$f",$v,LOCK_EX)!==strlen($v))throw new RuntimeException('Escritura incompleta');}catch(Throwable $e){foreach($old as $f=>$v)file_put_contents("$root/$f",$v,LOCK_EX);throw $e;}
echo "Integracion 36.3 completada. Respaldo: $b\n";
}catch(Throwable $e){fwrite(STDERR,$e->getMessage()."\n");exit(1);}
