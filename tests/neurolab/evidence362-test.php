<?php
$root=dirname(__DIR__,2);$a=json_decode(file_get_contents($root.'/public/neurolab/evidence362/catalog.json'),true,512,JSON_THROW_ON_ERROR);$n=0;
function ok($v){global $n;if(!$v)throw new RuntimeException('Comprobacion fallida '.($n+1));$n++;}
ok(count($a)===4);ok(count(array_unique(array_column($a,'id')))===4);
foreach($a as $r){foreach(['title','kind','author','license','license_url','source','url','description','question','answer'] as $k)ok(is_string($r[$k]??null)&&$r[$k]!=='');ok(parse_url($r['url'],PHP_URL_SCHEME)==='https');ok(in_array(parse_url($r['url'],PHP_URL_HOST),['upload.wikimedia.org','cellimagelibrary.org'],true));}
echo "$n comprobaciones del catalogo: correctas. No verifican descarga ni anatomia.\n";
