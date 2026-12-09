<?php
// Comprueba el contrato de configuracion y la integracion de rutas. No escribe datos.
declare(strict_types=1);
$root = dirname(__DIR__, 2);
$c = require $root.'/config/neurolab_atlas.php';
$n=0;
function checkAtlas(bool $ok,string $label): void {global $n;if(!$ok){fwrite(STDERR,"[FALLO] $label\n");exit(1);}++$n;}
checkAtlas(count($c['structures'])===10,'10 grupos documentados');
$ids=array_column($c['structures'],'id');
checkAtlas(count(array_unique($ids))===10,'identificadores unicos');
foreach($c['structures'] as $s){foreach(['id','name','category','description','function','question','color'] as $k)checkAtlas(isset($s[$k])&&is_string($s[$k])&&$s[$k]!=='','campo '.$k);checkAtlas(preg_match('/^#[0-9a-f]{6}$/i',$s['color'])===1,'color');}
checkAtlas(preg_match('/^[a-f0-9]{64}$/',$c['sha256'])===1,'hash esperado');
if(in_array('--config-only',$argv,true)){echo "$n comprobaciones de configuracion: correctas.\n";exit;}
require $root.'/vendor/autoload.php';$app=require $root.'/bootstrap/app.php';$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();$app->make(Illuminate\Contracts\Http\Kernel::class);
$r=$app->make('router')->getRoutes()->getByName('atlas.advanced.index');
checkAtlas($r!==null,'ruta del atlas');checkAtlas($r->uri()==='laboratorios/atlas-cerebral/avanzado','URI sin colision');
foreach(['auth',App\Http\Middleware\EnsureUserIsActive::class,App\Http\Middleware\RoleMiddleware::class.':admin,teacher,student'] as $m)checkAtlas(in_array($m,$r->gatherMiddleware(),true),'proteccion '.$m);
$file=$root.'/public/'.$c['model_path'];checkAtlas(is_file($file),'archivo GLB');checkAtlas(filesize($file)===$c['bytes']&&hash_file('sha256',$file)===$c['sha256'],'integridad GLB');
echo "$n comprobaciones de configuracion, ruta e integridad: correctas.\n";
