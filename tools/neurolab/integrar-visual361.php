<?php
// Agrega la visualizacion sin sustituir las simulaciones ni sus pruebas.
declare(strict_types=1);
$root=dirname(__DIR__,2);
$views=[
 'resources/views/laboratories/neurona-3d.blade.php'=>['<div class="n3-grid">','neuron'],
 'resources/views/laboratories/sinapsis.blade.php'=>['<div class="syn-grid">','synapse'],
 'resources/views/laboratories/neurotransmisores.blade.php'=>['<section class="n36-card"><h2>01','synapse'],
];
$old=[];$new=[];
try{
 foreach($views as $file=>[$needle,$mode]){
  $s=file_get_contents($root.'/'.$file);if($s===false)throw new RuntimeException('Falta '.$file);$old[$file]=$s;
  $line="@include('laboratories.partials.visual361', ['visualMode' => '$mode'])";
  if(!str_contains($s,$line)){if(substr_count($s,$needle)!==1)throw new RuntimeException('Vista personalizada incompatible: '.$file);$s=str_replace($needle,$line."\n".$needle,$s);}
  // La neurona ya carga app.js. En las otras dos vistas se incorpora una sola vez.
  if(!str_contains($s,"@vite('resources/js/app.js')")&&!str_contains($s,'@vite([\'resources/js/app.js\''))$s.="\n@push('scripts')\n@vite('resources/js/app.js')\n@endpush\n";
  $new[$file]=$s;
 }
 $file='resources/js/app.js';$s=file_get_contents($root.'/'.$file);if($s===false)throw new RuntimeException('Falta '.$file);$old[$file]=$s;
 $marker='// INUDI Visual 36.1';if(!str_contains($s,$marker))$s.="\n$marker\nif (document.querySelector('[data-visual361]')) import('./neurolab/visual361.js');\n";$new[$file]=$s;
 $file='tools/neurolab/manifest.json';$s=file_get_contents($root.'/'.$file);if($s===false)throw new RuntimeException('Falta '.$file);$old[$file]=$s;$m=json_decode($s,true,512,JSON_THROW_ON_ERROR);foreach(['assets'=>['resources/js/neurolab/visual361.js','resources/views/laboratories/partials/visual361.blade.php','public/neurolab/visual361.css'],'tests'=>['tests/neurolab/visual361-test.php']] as $k=>$v){foreach($v as $p)if(!in_array($p,$m[$k],true))$m[$k][]=$p;}$new[$file]=json_encode($m,JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES|JSON_THROW_ON_ERROR)."\n";
 $backup=$root.'/backups/visual361-'.date('Ymd-His').'-'.bin2hex(random_bytes(3));if(!mkdir($backup,0700,true))throw new RuntimeException('No se pudo respaldar');foreach($old as $f=>$s)if(file_put_contents($backup.'/'.str_replace('/','__',$f),$s)!==strlen($s))throw new RuntimeException('Respaldo incompleto');
 try{foreach($new as $f=>$s)if(file_put_contents($root.'/'.$f,$s,LOCK_EX)!==strlen($s))throw new RuntimeException('Escritura incompleta');}catch(Throwable $e){foreach($old as $f=>$s)file_put_contents($root.'/'.$f,$s,LOCK_EX);throw $e;}
 echo "Integracion visual 36.1 correcta. Respaldo: $backup\n";
}catch(Throwable $e){fwrite(STDERR,$e->getMessage()."\n");exit(1);}
