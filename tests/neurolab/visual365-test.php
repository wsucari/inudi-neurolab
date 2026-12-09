<?php
declare(strict_types=1);
$dir=dirname(__DIR__,2).'/public/neurolab/images/365';$n=0;
function check365(bool $ok,string $label):void{global $n;if(!$ok)throw new RuntimeException($label);$n++;}
try{$c=json_decode(file_get_contents("$dir/catalog.json"),true,512,JSON_THROW_ON_ERROR);
check365(array_keys($c)===['potencial','plasticidad'],'Identificadores');
foreach($c as $id=>$r){$f="$dir/{$r['file']}";check365(is_file($f),'Archivo');check365(hash_file('sha256',$f)===$r['sha256'],'Hash');$s=getimagesize($f);check365($s!==false&&$s[2]===IMAGETYPE_WEBP,'WebP');check365($s[0]===$r['width']&&$s[1]===$r['height'],'Dimensiones');check365(count($r['parts'])===($id==='potencial'?12:8),'Fichas');foreach($r['parts'] as $p)check365(count($p)===2&&trim($p[0])!==''&&trim($p[1])!=='','Nombre y funcion');}
echo "$n comprobaciones correctas.\n";}catch(Throwable $e){fwrite(STDERR,$e->getMessage()."\n");exit(1);}
