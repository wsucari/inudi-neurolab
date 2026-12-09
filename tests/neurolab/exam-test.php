<?php
require __DIR__.'/../../app/Services/Neurolab/ExamScoring.php';
use App\Services\Neurolab\ExamScoring as E;
$cases=[['single',['correct'=>[1]],['1'],2,2],['single',['correct'=>[1]],['0'],2,0],['multiple',['correct'=>[0,2]],['2','0'],3,3],['multiple',['correct'=>[0,2]],['0'],3,0],['multiple',['correct'=>[0,2]],['0','0','2'],3,0],['boolean',['correct'=>false],'0',1,1],['boolean',['correct'=>true],null,1,0],['ordering',['order'=>['a','b']],['0','1'],2,2],['ordering',['order'=>['a','b']],['1','0'],2,0],['matching',['pairs'=>[['left'=>'a','right'=>'b'],['left'=>'c','right'=>'d']]],['0','1'],2,2],['open',[],'texto',4,null],['open',[],null,4,0]];
foreach($cases as $i=>$c){$expected=array_pop($c);if(E::score(...$c)!==$expected)throw new RuntimeException('Fallo caso '.$i);}
echo count($cases)." comprobaciones de puntuacion: correctas.\n";
if(extension_loaded('mbstring')){if(E::score('fill',['accepted'=>['Hipocampo']],' HIPOCAMPO ',2)!==2)throw new RuntimeException('Fallo completar');echo "Comprobacion de completar: correcta.\n";}
