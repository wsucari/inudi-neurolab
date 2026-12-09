<?php
require __DIR__.'/../../app/Services/Neurolab/QuestionSchema.php';
require __DIR__.'/../../app/Services/Neurolab/QuestionImport.php';
use App\Services\Neurolab\QuestionImport as I;
$r=['sinapsis','single','Pregunta','basic','2','','{"options":["A","B"],"correct":[1]}'];
$d=I::row($r,['sinapsis']);if($d['points']!==2)throw new Exception('Puntos');
foreach([0=>'invalid',1=>'invalid',2=>'',3=>'invalid',4=>'101',6=>'{}'] as $i=>$v){$a=$r;$a[$i]=$v;try{I::row($a,['sinapsis']);throw new Exception('Acepto fila invalida');}catch(InvalidArgumentException $e){}}
if(I::key($d)!==I::key(array_replace($d,['prompt'=>' PREGUNTA '])))throw new Exception('Duplicados');
echo "8 comprobaciones de importacion: correctas.\n";
