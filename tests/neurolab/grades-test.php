<?php
require __DIR__.'/../../app/Services/Neurolab/GradeCalculator.php';
use App\Services\Neurolab\GradeCalculator as G;
$n=0;function check($v){global $n;if(!$v)throw new RuntimeException('Fallo');$n++;}
function reject($f){try{$f();}catch(InvalidArgumentException $e){check(true);return;}throw new RuntimeException('Se aceptó dato inválido');}
$i=[['type'=>'single','points'=>4],['type'=>'open','points'=>6]];
$r=G::calculate($i,[4,null],[1=>3]);check($r['grade']===14.0);check($r['total']===7);check($r['auto']===4&&$r['manual']===3);check(G::calculate($i,[4,null],[1=>6])['grade']===20.0);check(G::calculate($i,[0,0],[])['grade']===0.0);reject(fn()=>G::calculate($i,[4,null],[]));reject(fn()=>G::calculate($i,[4,null],[1=>7]));reject(fn()=>G::calculate($i,[4,null],[1=>-1]));reject(fn()=>G::calculate($i,[4,null],[0=>1,1=>3]));reject(fn()=>G::calculate($i,[null,0],[0=>1]));reject(fn()=>G::calculate($i,[5,0],[]));check(G::calculate([['type'=>'single','points'=>3],['type'=>'single','points'=>4]],[3,0],[])['grade']===8.57);echo "$n comprobaciones de calificaciones: correctas.\n";
