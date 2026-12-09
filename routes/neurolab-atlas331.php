<?php
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\EnsureUserIsActive;
use App\Http\Middleware\RoleMiddleware;
Route::middleware(['auth',EnsureUserIsActive::class,RoleMiddleware::class.':admin,teacher,student'])->get('/laboratorios/atlas-cerebral/precision',function(){
 $files=config('neurolab_atlas331.files');$missing=[];$urls=[];
 foreach($files as $name=>$f){$path=public_path('neurolab/atlas331/data/'.$name);if(!is_file($path)||filesize($path)!==$f[1]||hash_file('sha256',$path)!==$f[2])$missing[]=$name;else $urls[$name]=asset('neurolab/atlas331/data/'.$name);}
 return view('laboratories.atlas-precision.index',['missing'=>$missing,'urls'=>$urls]);
})->name('atlas.precision.index');
