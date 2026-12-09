<?php
require __DIR__.'/../../app/Services/Neurolab/QuestionSchema.php';
use App\Services\Neurolab\QuestionSchema as Q;
$cases=[['single',['options'=>['A','B'],'correct'=>[0]]],['multiple',['options'=>['A','B'],'correct'=>[0,1]]],['boolean',['correct'=>false]],['fill',['accepted'=>['Axón']]],['matching',['pairs'=>[['left'=>'A','right'=>'1'],['left'=>'B','right'=>'2']]]],['ordering',['order'=>['A','B']]],['anatomy',['options'=>['A','B'],'correct'=>[1]]],['open',['rubric'=>'Criterios']]];
$n=0;foreach($cases as [$t,$d]){if(Q::normalize($t,$d)!==$d)throw new RuntimeException($t);$n++;}
foreach([['single',['options'=>['A','B'],'correct'=>[2]]],['multiple',['options'=>['A','B'],'correct'=>[0,0]]],['boolean',['correct'=>'true']],['ordering',['order'=>['A','A']]],['open',['rubric'=>' ']]] as [$t,$d]){try{Q::normalize($t,$d);throw new RuntimeException('Se aceptó un esquema inválido');}catch(InvalidArgumentException $e){$n++;}}
echo "$n comprobaciones de preguntas: correctas.\n";
