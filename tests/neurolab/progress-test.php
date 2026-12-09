<?php
require __DIR__.'/../../app/Services/Neurolab/ProgressMetrics.php';
use App\Services\Neurolab\ProgressMetrics as M;
$cases = [
    [M::state(2,1,'vencida'),'entregada'], [M::state(1,0,'disponible'),'entregada'],
    [M::state(0,1,'disponible'),'en curso'], [M::state(0,0,'disponible'),'pendiente'],
    [M::state(0,1,'vencida'),'vencida'], [M::state(0,0,'programada'),'programada'],
    [M::state(0,0,'laboratorio no disponible'),'laboratorio no disponible'],
    [M::percentage(0,0),null], [M::percentage(2,3),66.7], [M::percentage(3,3),100.0], [M::percentage(0,3),0.0]
];
foreach ($cases as $i=>$case) if ($case[0] !== $case[1]) throw new RuntimeException('Fallo en caso '.($i+1));
echo count($cases)." comprobaciones de progreso: correctas.\n";
