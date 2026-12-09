<?php
require __DIR__.'/../../app/Services/Neurolab/AnalyticsMetrics.php';
use App\Services\Neurolab\AnalyticsMetrics;
$cases=[[0,0,null],[0,12,0.0],[8,12,66.7],[12,12,100.0],[1,3,33.3],[1,8,12.5]];
foreach($cases as [$a,$b,$expected]) {
    if(AnalyticsMetrics::rate($a,$b)!==$expected) throw new RuntimeException('Fallo de calculo');
}
echo count($cases)." comprobaciones de tasas: correctas.\n";
