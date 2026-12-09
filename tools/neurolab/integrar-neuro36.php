<?php
// Integra el laboratorio conservando las configuraciones previas.
declare(strict_types=1);
$root=dirname(__DIR__,2);
$files=['config/neurolab_labs.php','config/neurolab_catalog34.php','app/Http/Controllers/Laboratory/LibraryController.php','tools/neurolab/manifest.json'];
$old=[];foreach($files as $f){$old[$f]=file_get_contents($root.'/'.$f);if($old[$f]===false)throw new RuntimeException('Archivo requerido: '.$f);}
$labs=require $root.'/'.$files[0];$cat=require $root.'/'.$files[1];
$slug='neurotransmisores';$labs['labs'][$slug]=['title'=>'Neurotransmisores y neuromodulación','category'=>'fisiologia','description'=>'Receptores, señalización y modelos de ocupación y eliminación.','minutes'=>45,'published'=>true];
$found=0;foreach($cat['NF']['items'] as &$i){if(in_array($i['code'],['NF-04'],true)){if($i['target']!==null && $i['target']!==$slug)throw new RuntimeException('Componente ya asociado a otro laboratorio');$i['target']=$slug;$i['integrated']=false;$found++;}}unset($i);if($found!==1)throw new RuntimeException('Catalogo incompatible');
$c=$old[$files[2]];if(!str_contains($c,"'neurotransmisores' => 'laboratories.neurotransmisores'")){ $needle='$views = [';if(substr_count($c,$needle)!==1)throw new RuntimeException('Mapa de vistas incompatible');$c=str_replace($needle,$needle."'neurotransmisores' => 'laboratories.neurotransmisores', ",$c);}
$m=json_decode($old[$files[3]],true,512,JSON_THROW_ON_ERROR);foreach(['assets'=>['public/neurolab/neuro36.js','public/neurolab/neuro36.css','resources/views/laboratories/neurotransmisores.blade.php'],'tests'=>['tests/neurolab/neuro36.test.cjs']] as $key=>$items){foreach($items as $item)if(!in_array($item,$m[$key],true))$m[$key][]=$item;}
$new=[$files[0]=>"<?php\n// Catalogo de laboratorios.\nreturn ".var_export($labs,true).";\n",$files[1]=>"<?php\n// Catalogo curricular.\nreturn ".var_export($cat,true).";\n",$files[2]=>$c,$files[3]=>json_encode($m,JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES|JSON_THROW_ON_ERROR)."\n"];
$backup=$root.'/backups/neuro36-'.date('Ymd-His').'-'.bin2hex(random_bytes(3));if(!mkdir($backup,0700,true))throw new RuntimeException('No se pudo respaldar');foreach($old as $f=>$s){if(file_put_contents($backup.'/'.str_replace('/','__',$f),$s)!==strlen($s))throw new RuntimeException('Respaldo incompleto');}
try{foreach($new as $f=>$s){if(file_put_contents($root.'/'.$f,$s,LOCK_EX)!==strlen($s))throw new RuntimeException('Escritura incompleta');}}catch(Throwable $e){foreach($old as $f=>$s)file_put_contents($root.'/'.$f,$s,LOCK_EX);throw $e;}echo "Integracion correcta. Respaldo: $backup\n";
