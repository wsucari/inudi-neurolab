<?php
require __DIR__.'/../../app/Services/Neurolab/ReportCsv.php';
use App\Services\Neurolab\ReportCsv;
$cases=['Ana'=>'Ana','=1+1'=>"'=1+1",'+1'=>"'+1",'-1'=>"'-1",'@SUM(A1)'=>"'@SUM(A1)",'  =1'=>"'  =1","\ttexto"=>"'\ttexto",'Apaza, Luz'=>'Apaza, Luz'];
foreach($cases as $input=>$expected) { if(ReportCsv::safe($input)!==$expected) throw new RuntimeException('Error en caso CSV'); }
echo count($cases)." comprobaciones de proteccion CSV: correctas.\n";
