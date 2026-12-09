<?php
$base=dirname(__DIR__,2).'/public/neurolab/images/364/';
$c=json_decode(file_get_contents($base.'catalog.json'),true,512,JSON_THROW_ON_ERROR);$n=0;
function check($ok,$msg){global $n;if(!$ok){fwrite(STDERR,$msg."\n");exit(1);}$n++;}
check(array_keys($c)===['ojo','oido'],'Catalogo');
foreach($c as $id=>$r){$f=$base.$r['file'];check(is_file($f),$id);check(hash_file('sha256',$f)===$r['sha256'],'Hash');$d=getimagesize($f);check($d!==false && $d[2]===IMAGETYPE_WEBP,'Formato');check($d[0]===$r['width'] && $d[1]===$r['height'],'Dimensiones');check(count($r['parts'])===($id==='ojo'?9:8),'Fichas');foreach($r['parts'] as $part)check(count($part)===2 && trim($part[0])!=='' && trim($part[1])!=='','Ficha');}
echo "$n comprobaciones correctas.\n";
