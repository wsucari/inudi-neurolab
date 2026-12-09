<?php
// Pruebas de recursos, independientes de Laravel.
$root=dirname(__DIR__,2);$n=0;foreach(['public/neurolab/experiment45/model.js','public/neurolab/experiment45/ui.js','public/neurolab/experiment45/experiment.css','resources/views/laboratories/experimentacion-avanzada.blade.php','tools/neurolab/integrar-exp45.php'] as $f){if(!is_file($root.'/'.$f)||filesize($root.'/'.$f)<100)throw new RuntimeException($f);$n++;}echo "$n recursos correctos.\n";
