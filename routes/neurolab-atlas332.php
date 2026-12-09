<?php
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\EnsureUserIsActive;
use App\Http\Middleware\RoleMiddleware;
Route::middleware(['auth',EnsureUserIsActive::class,RoleMiddleware::class.':admin,teacher,student'])->get('/laboratorios/atlas-cerebral/estructuras-profundas',function(){
 $files=config('neurolab_atlas331.files',[]);$urls=[];
 foreach(['lh.pial.T1'=>'lh.pial.T1','rh.pial.T1'=>'rh.pial.T1','seg'=>'aparc.a2009s_aseg.mgz'] as $key=>$name){$f=$files[$name]??null;$path=public_path('neurolab/atlas331/data/'.$name);if($f&&is_file($path)&&filesize($path)===$f[1]&&hash_file('sha256',$path)===$f[2])$urls[$key]=asset('neurolab/atlas331/data/'.$name);}
 return view('laboratories.atlas-deep.index',compact('urls'));
})->name('atlas.deep.index');
