<?php
// Comprueba formato y dimensiones de la imagen original.
$i=@getimagesize($argv[1]??'');exit($i && $i[2]===IMAGETYPE_JPEG && $i[0]===(int)($argv[2]??0) && $i[1]===(int)($argv[3]??0)?0:1);
