<?php
declare(strict_types=1);
$root=dirname(__DIR__,2);$dir=$root.'/public/neurolab/images/366/';$n=0;
function check(bool $ok,string $msg):void{global $n;if(!$ok){fwrite(STDERR,$msg."\n");exit(1);}$n++;}
$c=json_decode(file_get_contents($dir.'catalog.json'),true,512,JSON_THROW_ON_ERROR);$m=json_decode(file_get_contents($dir.'integrity.json'),true,512,JSON_THROW_ON_ERROR);
check(count($c)===5,'catalogo');check(hash_file('sha256',$dir.'redes.webp')===$m['sha256'],'hash');$i=getimagesize($dir.'redes.webp');check($i!==false && $i[0]===$m['width'] && $i[1]===$m['height'] && $i['mime']==='image/webp','imagen');
foreach(['memoria','atencion','lenguaje','emociones','ejecutivas'] as $key){check(isset($c[$key]),$key);$x=$c[$key];check(count($x['parts'])>=4,'fichas');foreach($x['parts'] as $p)check(count($p)===2 && trim($p[0])!=='' && trim($p[1])!=='','funcion');check(str_starts_with($x['source'],'https://'),'fuente');check($x['image']===true,'imagen asociada');}$extra=json_decode(file_get_contents($dir.'integrity3661.json'),true,512,JSON_THROW_ON_ERROR);
foreach(['lenguaje','emociones','ejecutivas'] as $k){$p=$dir.$k.'.webp';check(is_file($p),$k.' archivo');check(hash_file('sha256',$p)===$extra[$k]['sha256'],$k.' hash');$i=getimagesize($p);check($i!==false && $i[0]===$extra[$k]['width'] && $i[1]===$extra[$k]['height'] && $i['mime']==='image/webp',$k.' formato');}echo "$n comprobaciones correctas.\n";
