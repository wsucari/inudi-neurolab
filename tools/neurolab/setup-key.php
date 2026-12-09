<?php
$root=dirname(__DIR__,2);
require $root.'/vendor/autoload.php';
$app=require $root.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
$fileValues=is_file($root.'/.env')?Dotenv\Dotenv::parse(file_get_contents($root.'/.env')):[];
if(trim((string)config('app.key'))!=='' || trim((string)($fileValues['APP_KEY']??''))!==''){
    echo "Clave de aplicación existente conservada.\n";
    exit(0);
}
$code=Illuminate\Support\Facades\Artisan::call('key:generate',['--force'=>true]);
echo $code===0?"Clave inicial de aplicación generada.\n":"No se pudo generar la clave inicial.\n";
exit($code);
