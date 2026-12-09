<?php
$dir=dirname(__DIR__,2).'/public/neurolab/images/37/';
$rows=json_decode(file_get_contents($dir.'catalog.json'),true,512,JSON_THROW_ON_ERROR);$hashes=json_decode(file_get_contents($dir.'integrity.json'),true,512,JSON_THROW_ON_ERROR);$n=0;
function check($b){global $n;if(!$b)throw new RuntimeException('Fallo '.($n+1));$n++;}
check(count($rows)===8);check(count($hashes)===3);
foreach($rows as $r){check(!empty($r['name'])&&!empty($r['structures'])&&!empty($r['function'])&&!empty($r['period']));check(count($r['options'])===3&&isset($r['options'][$r['correct']]));}
foreach($hashes as $f=>$h){check(is_file($dir.$f));check(hash_file('sha256',$dir.$f)===$h);check(getimagesize($dir.$f)[2]===IMAGETYPE_WEBP);}
echo "$n comprobaciones correctas.\n";
