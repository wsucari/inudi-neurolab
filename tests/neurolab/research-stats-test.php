<?php
require __DIR__.'/../../app/Services/Neurolab/ResearchStatistics.php';
use App\Services\Neurolab\ResearchStatistics as S;
$n=0;
function check($ok){global $n;if(!$ok)throw new RuntimeException('Fallo en comprobacion '.($n+1));$n++;}
function closeTo($a,$b){return abs($a-$b)<1e-10;}
$d=S::describe([1,2,3,4]);check(closeTo($d['mean'],2.5));check(closeTo($d['median'],2.5));check(closeTo($d['sd'],sqrt(5/3)));check(S::describe([])['mean']===null);check(S::describe([1])['sd']===null);
$t=S::paired([10,12,11,9,14],[12,15,12,13,17]);check(closeTo($t['t'],5.0990195135927845));check(closeTo($t['p'],0.0069873746653197405));check(closeTo($t['dz'],2.2803508501983));check(S::paired([1,2],[2,3])===null);
$w=S::welch([2,3,1,4,3],[0,1,2,0,1]);check(closeTo($w['t'],2.8460498941515415));check(closeTo($w['df'],7.339449541284404));check(closeTo($w['p'],0.02362063695848952));check(S::welch([1,1],[2,2])===null);
$r=S::correlation([1,2,2,4,5],[5,1,3,2,4]);check(closeTo($r['pearson'],-0.09622504486493773));check(closeTo($r['p'],0.877671801419865));check(closeTo($r['spearman'],-0.20519567041703085));check(S::pearson([1,1],[1,2])===null);check(S::correlation([1,2],[2,3])['p']===null);check(S::ranks([5,2,2,1])===[4.0,2.5,2.5,1.0]);check(abs(S::tP(50,999)/3.612763247676392e-274-1)<1e-10);
echo "$n comprobaciones de estadistica: correctas.\n";
