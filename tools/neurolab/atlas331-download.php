<?php
// Imprime el manifiesto para PowerShell; no modifica el proyecto.
$c=require dirname(__DIR__,2).'/config/neurolab_atlas331.php';echo json_encode($c,JSON_THROW_ON_ERROR|JSON_UNESCAPED_SLASHES);
