<?php
declare(strict_types=1);
$root=dirname(__DIR__,2);$dir="$root/public/neurolab/images/3631";$c=json_decode(file_get_contents("$dir/catalog.json"),true,512,JSON_THROW_ON_ERROR);
if(count($c)!==6)throw new RuntimeException('Catalogo incompleto');$n=0;
foreach($c as $id=>$r){$f="$dir/{$r['file']}";$i=getimagesize($f);if(!$i||$i[2]!==IMAGETYPE_WEBP||$i[0]!==$r['width']||$i[1]!==$r['height']||hash_file('sha256',$f)!==$r['sha256'])throw new RuntimeException("Imagen invalida: $id");$n++;foreach($r['parts'] as $part){if(count($part)!==2||trim($part[0])===''||trim($part[1])==='')throw new RuntimeException('Ficha incompleta');$n++;}}
echo "$n comprobaciones de imagenes y fichas correctas.\n";
