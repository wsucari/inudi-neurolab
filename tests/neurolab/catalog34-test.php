<?php
// Pruebas independientes del catalogo, sin base de datos.
require __DIR__.'/../../app/Services/Neurolab/ScientificCatalog.php';
use App\Services\Neurolab\ScientificCatalog;
$areas = require __DIR__.'/../../config/neurolab_catalog34.php';
$checks=0;
function verify(bool $pass,string $label): void {global $checks;if(!$pass)throw new RuntimeException($label);++$checks;}
$items = array_merge(...array_column($areas,'items'));
verify(count($areas)===8,'Ocho areas');verify(count($items)===64,'64 componentes');verify(count(array_unique(array_column($items,'code')))===64,'Codigos unicos');
$labs=[];foreach($items as $i)if($i['target'] && !str_starts_with($i['target'],'@'))$labs[$i['target']]=['published'=>true];
$yes=static fn($r)=>true;
$teacher=ScientificCatalog::resolve($areas,$labs,'teacher',$yes);
$student=ScientificCatalog::resolve($areas,$labs,'student',$yes);
verify($teacher['NA']['items'][0]['route']==='atlas.advanced.index','Ruta atlas');
verify($teacher['EX']['items'][1]['state']==='integrated','Actividad integrada');
verify($teacher['IC']['items'][0]['state']==='available','Investigacion docente');
verify($student['IC']['items'][0]['route']===null && $student['IC']['items'][0]['state']==='restricted','Restriccion estudiante');
verify(ScientificCatalog::resolve($areas,$labs,'admin',$yes)['IC']['items'][0]['route']===null,'Restriccion administrador');
verify(ScientificCatalog::resolve($areas,[],'teacher',$yes)['NA']['items'][1]['state']==='missing','Publicacion ausente');
verify(ScientificCatalog::resolve($areas,$labs,'teacher',static fn($r)=>false)['NA']['items'][0]['state']==='missing','Ruta ausente');
verify($teacher['NA']['items'][2]['route']==='labs.show','SNC publicado con enlace');
verify(count(ScientificCatalog::filter($teacher,'NA-01','','')['NA']['items'])===1,'Busqueda codigo');
verify(isset(ScientificCatalog::filter($teacher,'audicion','','')['NS']),'Busqueda sin tilde');
verify(count(ScientificCatalog::filter($teacher,'','ED',''))===1,'Filtro area');
verify(count(ScientificCatalog::filter($teacher,'','ED','available')['ED']['items'])===8,'Filtro disponibilidad');
verify(count(ScientificCatalog::filter($teacher,'','EX','integrated')['EX']['items'])===6,'Filtro integrados');
verify($teacher['NA']['items'][1]['params']===['slug'=>'neurona-3d'],'Slug conservado');
echo "$checks comprobaciones del catalogo: correctas.\n";
