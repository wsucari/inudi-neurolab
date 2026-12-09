<?php
declare(strict_types=1);
$root=dirname(__DIR__,2); $old=[]; $new=[];
try {
    foreach(['memoria'=>'memoria','atencion'=>'atencion','lenguaje'=>'lenguaje','emociones'=>'emociones','ejecutivas'=>'ejecutivas'] as $view=>$id){
        $f="resources/views/laboratories/$view.blade.php";
        $s=file_get_contents("$root/$f"); if($s===false)throw new RuntimeException("Falta $f"); $old[$f]=$s;
        $include="@include('laboratories.partials.visual366', ['visual366Id' => '$id'])";
        if(!str_contains($s,$include)){
            if(substr_count($s,'</main>')!==1)throw new RuntimeException("Vista incompatible: $f");
            $s=str_replace('</main>',$include."\n</main>",$s);
        }
        $new[$f]=$s;
    }
    $f='tools/neurolab/manifest.json'; $old[$f]=file_get_contents("$root/$f");
    $m=json_decode($old[$f],true,512,JSON_THROW_ON_ERROR);
    foreach(['assets'=>['public/neurolab/images/366/redes.webp','public/neurolab/images/366/integrity.json','public/neurolab/images/366/catalog.json','resources/views/laboratories/partials/visual366.blade.php'],'tests'=>['tests/neurolab/visual366-test.php']] as $key=>$paths){
        if(!isset($m[$key])||!is_array($m[$key]))throw new RuntimeException('Manifiesto incompatible');
        foreach($paths as $path)if(!in_array($path,$m[$key],true))$m[$key][]=$path;
    }
    $new[$f]=json_encode($m,JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES|JSON_THROW_ON_ERROR)."\n";
    $backup="$root/backups/visual366-".date('Ymd-His').'-'.bin2hex(random_bytes(3));
    if(!mkdir($backup,0700,true))throw new RuntimeException('No se pudo crear respaldo');
    foreach($old as $path=>$content)if(file_put_contents($backup.'/'.str_replace('/','__',$path),$content)!==strlen($content))throw new RuntimeException('Respaldo incompleto');
    try {foreach($new as $path=>$content)if(file_put_contents("$root/$path",$content,LOCK_EX)!==strlen($content))throw new RuntimeException("Escritura incompleta: $path");}
    catch(Throwable $e){foreach($old as $path=>$content)file_put_contents("$root/$path",$content,LOCK_EX);throw $e;}
    echo "Integrado. Respaldo: $backup\n";
}catch(Throwable $e){fwrite(STDERR,$e->getMessage()."\n");exit(1);}
