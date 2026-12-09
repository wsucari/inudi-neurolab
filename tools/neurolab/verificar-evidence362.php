<?php
// Verifica formato y decodificacion, no certifica autenticidad de la fuente.
$p=$argv[1]??'';
if(!is_file($p)||filesize($p)>25000000)exit(1);
$i=@getimagesize($p);
if(!$i||$i[2]!==IMAGETYPE_JPEG||$i[0]*$i[1]>30000000)exit(1);
$im=@imagecreatefromjpeg($p);if(!$im)exit(1);imagedestroy($im);exit(0);
