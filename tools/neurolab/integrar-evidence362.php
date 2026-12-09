<?php
// Integra el banco de evidencia sin alterar algoritmos ni rutas.
declare(strict_types=1);
$root=dirname(__DIR__,2);
$map=['neurona-3d'=>['neurona'],'sinapsis'=>['vesiculas'],'neurotransmisores'=>['vesiculas'],'sistema-nervioso'=>['rm','sagital'],'atlas-advanced/index'=>['rm','sagital']];
$old=[];$new=[];
try {
 foreach($map as $name=>$ids){
  $f="resources/views/laboratories/$name.blade.php";
  if(!is_file("$root/$f"))throw new RuntimeException("Falta $f");
  $s=file_get_contents("$root/$f");$old[$f]=$s;
  $line="@include('laboratories.partials.evidence362', ['evidenceIds' => ".var_export($ids,true)."] )";
  if(!str_contains($s,"@include('laboratories.partials.evidence362'")){
   if(substr_count($s,'@endsection')!==1)throw new RuntimeException("Vista incompatible: $f");
   $s=str_replace('@endsection',$line."\n@endsection",$s);
  }
  $new[$f]=$s;
 }
 $f='tools/neurolab/manifest.json';$s=file_get_contents("$root/$f");$old[$f]=$s;$m=json_decode($s,true,512,JSON_THROW_ON_ERROR);
 foreach(['assets'=>['public/neurolab/evidence362/catalog.json','public/neurolab/evidence362/evidence.css','resources/views/laboratories/partials/evidence362.blade.php'],'tests'=>['tests/neurolab/evidence362-test.php']] as $k=>$paths){foreach($paths as $path){if(!in_array($path,$m[$k],true))$m[$k][]=$path;}}
 $new[$f]=json_encode($m,JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES|JSON_THROW_ON_ERROR)."\n";
 $backup="$root/backups/evidence362-".date('Ymd-His').'-'.bin2hex(random_bytes(3));
 if(!mkdir($backup,0700,true))throw new RuntimeException('No se pudo respaldar');
 foreach($old as $f=>$s){if(file_put_contents($backup.'/'.str_replace('/','__',$f),$s)!==strlen($s))throw new RuntimeException('Respaldo incompleto');}
 try{foreach($new as $f=>$s){if(file_put_contents("$root/$f",$s,LOCK_EX)!==strlen($s))throw new RuntimeException('Escritura incompleta');}}catch(Throwable $e){foreach($old as $f=>$s)file_put_contents("$root/$f",$s,LOCK_EX);throw $e;}
 echo "Integracion 36.2 completada. Respaldo: $backup\n";
}catch(Throwable $e){fwrite(STDERR,$e->getMessage()."\n");exit(1);}
