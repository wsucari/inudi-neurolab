<?php
require __DIR__.'/../../app/Services/Neurolab/ResearchRules.php';
use App\Services\Neurolab\ResearchRules as R;
$checks=[count(R::DESIGNS)===4,R::phases('correlational')===['single'],R::phases('experimental')===['pre','post'],R::minimumGroups('experimental')===2,R::minimumGroups('quasiexperimental')===2,R::minimumGroups('preexperimental')===1,R::minimumGroups('correlational')===1];
$codes=array_map(fn()=>R::participantCode(),range(1,100));
$checks[]=count(array_unique($codes))===100;
$checks[]=count(array_filter($codes,fn($c)=>preg_match('/^P-[a-f0-9]{24}$/',$c)))===100;
foreach($checks as $i=>$ok){if(!$ok){fwrite(STDERR,'Fallo '.($i+1).PHP_EOL);exit(1);}}
echo count($checks).' comprobaciones de investigacion: correctas.'.PHP_EOL;
