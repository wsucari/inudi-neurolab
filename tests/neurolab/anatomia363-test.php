<?php
declare(strict_types=1);
$r=dirname(__DIR__,2);$a=json_decode(file_get_contents($r.'/public/neurolab/anatomia363/catalog.json'),true,512,JSON_THROW_ON_ERROR);$n=0;
function ck($v){global $n;if(!$v)throw new RuntimeException('Fallo comprobacion '.($n+1));$n++;}
ck(count($a)===5);ck(count(array_unique(array_column($a,'id')))===5);
foreach($a as $i){ck(preg_match('/^[a-z]+$/D',$i['id']));ck(str_starts_with($i['url'],'https://upload.wikimedia.org/'));ck(str_starts_with($i['source'],'https://commons.wikimedia.org/wiki/File:'));ck(str_starts_with($i['license_url'],'https://creativecommons.org/licenses/'));ck($i['width']>0&&$i['height']>0);ck($i['detail']!==''&&$i['task']!=='');ck($i['sha1']===''||preg_match('/^[a-f0-9]{40}$/D',$i['sha1']));}
echo "$n comprobaciones del catalogo: correctas.\n";
