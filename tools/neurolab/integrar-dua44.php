<?php
// Integra el laboratorio conservando las configuraciones previas.
declare(strict_types=1);
$root=dirname(__DIR__,2);
$files=['config/neurolab_labs.php','config/neurolab_catalog34.php','app/Http/Controllers/Laboratory/LibraryController.php','tools/neurolab/manifest.json'];
$old=[];foreach($files as $f){$old[$f]=file_get_contents($root.'/'.$f);if($old[$f]===false)throw new RuntimeException('Archivo requerido: '.$f);}
$labs=require $root.'/'.$files[0];$cat=require $root.'/'.$files[1];
if(!is_array($labs['labs']??null) || !isset($cat['ED']['items']) || !is_array($cat['ED']['items']))throw new RuntimeException('Compruebe las configuraciones centrales y el catalogo 34');
$slug='neuroeducacion-inclusiva';$labs['labs'][$slug]=['title'=>'Neuroeducación inclusiva y DUA','category'=>'educacion','description'=>'Accesibilidad, neurodiversidad y Diseño Universal para el Aprendizaje.','minutes'=>50,'published'=>true];
$found=0;foreach($cat['ED']['items'] as &$i){if(in_array($i['code'],['ED-06','ED-07','ED-08'],true)){if($i['target']!==null && $i['target']!==$slug)throw new RuntimeException('Componente ya asociado a otro laboratorio');$i['target']=$slug;$i['integrated']=$i['code']!=='ED-06';$found++;}}unset($i);if($found!==3)throw new RuntimeException('Catalogo incompatible');
$c=$old[$files[2]];if(!str_contains($c,"'neuroeducacion-inclusiva' => 'laboratories.neuroeducacion-inclusiva'")){ $needle='$views = [';if(substr_count($c,$needle)!==1)throw new RuntimeException('Mapa de vistas incompatible');$c=str_replace($needle,$needle."'neuroeducacion-inclusiva' => 'laboratories.neuroeducacion-inclusiva', ",$c);}
$m=json_decode($old[$files[3]],true,512,JSON_THROW_ON_ERROR);foreach(['assets'=>['public/neurolab/images/44/dua.webp','public/neurolab/images/44/dua.js','public/neurolab/images/44/dua.css','public/neurolab/images/44/catalog.json','resources/views/laboratories/neuroeducacion-inclusiva.blade.php'],'tests'=>['tests/neurolab/dua44.test.cjs','tests/neurolab/dua44-test.php']] as $key=>$items){foreach($items as $item)if(!in_array($item,$m[$key],true))$m[$key][]=$item;}
if(!is_array($m['assets']??null)||!is_array($m['tests']??null))throw new RuntimeException('Manifiesto incompatible');
$new=[$files[0]=>"<?php\n// Catalogo de laboratorios.\nreturn ".var_export($labs,true).";\n",$files[1]=>"<?php\n// Catalogo curricular.\nreturn ".var_export($cat,true).";\n",$files[2]=>$c,$files[3]=>json_encode($m,JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES|JSON_THROW_ON_ERROR)."\n"];
$backup=$root.'/backups/dua44-'.date('Ymd-His').'-'.bin2hex(random_bytes(3));if(!mkdir($backup,0700,true))throw new RuntimeException('No se pudo respaldar');foreach($old as $f=>$s){if(file_put_contents($backup.'/'.str_replace('/','__',$f),$s)!==strlen($s))throw new RuntimeException('Respaldo incompleto');}
try{foreach($new as $f=>$s){if(file_put_contents($root.'/'.$f,$s,LOCK_EX)!==strlen($s))throw new RuntimeException('Escritura incompleta');}}catch(Throwable $e){foreach($old as $f=>$s)file_put_contents($root.'/'.$f,$s,LOCK_EX);throw $e;}echo "Integracion correcta. Respaldo: $backup\n";
