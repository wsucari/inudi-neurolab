<?php
// Cross-platform runner. No shell interpolation and no institutional writes.
$root=dirname(__DIR__,2);
$manifest=json_decode(file_get_contents(__DIR__.'/manifest.json'),true,512,JSON_THROW_ON_ERROR);
$failed=[];
foreach($manifest['tests'] as $test){
    $runner=str_ends_with($test,'.php')?PHP_BINARY:'node';
    $pipes=[];
    $process=proc_open([$runner,$root.'/'.$test],[1=>['pipe','w'],2=>['pipe','w']],$pipes,$root,null,['bypass_shell'=>true]);
    if(!is_resource($process)){$failed[$test]='No se pudo iniciar el proceso.';continue;}
    $out=stream_get_contents($pipes[1]);$err=stream_get_contents($pipes[2]);fclose($pipes[1]);fclose($pipes[2]);
    $code=proc_close($process);
    if($code!==0)$failed[$test]=trim($out."\n".$err);
}
foreach($failed as $test=>$message)fwrite(STDERR,"[FALLO] $test\n$message\n");
echo (count($manifest['tests'])-count($failed)).'/'.count($manifest['tests'])." scripts independientes correctos.\n";
exit($failed?1:0);
