<?php
// Integra el laboratorio conservando las configuraciones previas.
declare(strict_types=1);
$root=dirname(__DIR__,2);
$files=['config/neurolab_labs.php','config/neurolab_catalog34.php','app/Http/Controllers/Laboratory/LibraryController.php','tools/neurolab/manifest.json'];
$old=[];foreach($files as $f){$old[$f]=file_get_contents($root.'/'.$f);if($old[$f]===false)throw new RuntimeException('Archivo requerido: '.$f);}
$labs=require $root.'/'.$files[0];$cat=require $root.'/'.$files[1];
if(!is_array($labs['labs']??null) || !isset($cat['NE']['items']) || !is_array($cat['NE']['items']))throw new RuntimeException('Compruebe las configuraciones centrales y el catalogo 34');
$slug='motivacion-recompensa';$labs['labs'][$slug]=['title'=>'Motivación y sistemas de recompensa','category'=>'emocion','description'=>'Circuitos dopaminérgicos, error de predicción y motivación académica.','minutes'=>50,'published'=>true];
$found=0;foreach($cat['NE']['items'] as &$i){if(in_array($i['code'],['NE-03'],true)){if($i['target']!==null && $i['target']!==$slug && !($i['target']==='emociones' && ($i['integrated']??false)===true))throw new RuntimeException('Componente ya asociado a otro laboratorio');$i['target']=$slug;$i['integrated']=false;$found++;}}unset($i);if($found!==1)throw new RuntimeException('Catalogo incompatible');
$c=$old[$files[2]];if(!str_contains($c,"'motivacion-recompensa' => 'laboratories.motivacion-recompensa'")){ $needle='$views = [';if(substr_count($c,$needle)!==1)throw new RuntimeException('Mapa de vistas incompatible');$c=str_replace($needle,$needle."'motivacion-recompensa' => 'laboratories.motivacion-recompensa', ",$c);}
$m=json_decode($old[$files[3]],true,512,JSON_THROW_ON_ERROR);foreach(['assets'=>['public/neurolab/images/42/recompensa.webp','public/neurolab/images/42/reward.js','public/neurolab/images/42/reward.css','public/neurolab/images/42/catalog.json','resources/views/laboratories/motivacion-recompensa.blade.php'],'tests'=>['tests/neurolab/reward42.test.cjs','tests/neurolab/reward42-test.php']] as $key=>$items){foreach($items as $item)if(!in_array($item,$m[$key],true))$m[$key][]=$item;}
if(!is_array($m['assets']??null)||!is_array($m['tests']??null))throw new RuntimeException('Manifiesto incompatible');
$new=[$files[0]=>"<?php\n// Catalogo de laboratorios.\nreturn ".var_export($labs,true).";\n",$files[1]=>"<?php\n// Catalogo curricular.\nreturn ".var_export($cat,true).";\n",$files[2]=>$c,$files[3]=>json_encode($m,JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES|JSON_THROW_ON_ERROR)."\n"];
$backup=$root.'/backups/reward42-'.date('Ymd-His').'-'.bin2hex(random_bytes(3));if(!mkdir($backup,0700,true))throw new RuntimeException('No se pudo respaldar');foreach($old as $f=>$s){if(file_put_contents($backup.'/'.str_replace('/','__',$f),$s)!==strlen($s))throw new RuntimeException('Respaldo incompleto');}
try{foreach($new as $f=>$s){if(file_put_contents($root.'/'.$f,$s,LOCK_EX)!==strlen($s))throw new RuntimeException('Escritura incompleta');}}catch(Throwable $e){foreach($old as $f=>$s)file_put_contents($root.'/'.$f,$s,LOCK_EX);throw $e;}echo "Integracion correcta. Respaldo: $backup\n";
