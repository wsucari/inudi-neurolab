<?php
// Comprueba los recursos locales, sin requerir una base de datos.
declare(strict_types=1);
$root=dirname(__DIR__,2);$dir=$root.'/public/neurolab/images/40/';
$d=json_decode(file_get_contents($dir.'catalog.json'),true,512,JSON_THROW_ON_ERROR);$n=0;
function check(bool $ok):void{global $n;if(!$ok)throw new RuntimeException('Fallo '.($n+1));$n++;}
$im=$d['image'];$s=getimagesize($dir.$im['file']);check($s!==false);check($s[0]===$im['width']);check($s[1]===$im['height']);check($s['mime']==='image/webp');check(hash_file('sha256',$dir.$im['file'])===$im['sha256']);
check(count($d['structures'])===9);foreach($d['structures'] as $v)check(count($v)===2&&strlen($v[0])>0&&strlen($v[1])>0);
check(count($d['units'])===8);foreach($d['units'] as $u)check(count($u)===2&&strlen($u[0])>0&&strlen($u[1])>0);
check(count($d['quiz'])===6);foreach($d['quiz'] as $q)check(isset($q['options'][$q['correct']])&&strlen($q['why'])>0);
check(count($d['references'])===3);foreach($d['references'] as $ref)check(count($ref)===2&&str_starts_with($ref[1],'https://'));
foreach(['sleep.js','sleep.css'] as $f)check(is_file($dir.$f));check(is_file($root.'/resources/views/laboratories/sueno-circadiano.blade.php'));
echo "$n comprobaciones correctas.\n";
