<?php
namespace App\Services\Neurolab;

use Illuminate\Support\Facades\DB;

final class ScientificReview
{
    public static function version(string $slug): string
    {
        $views=['neurona-intro'=>'neuron-intro','reaccion'=>'experimentacion','atlas-cerebral-avanzado'=>'atlas-advanced/index','atlas-cerebral-precision'=>'atlas-precision/index','atlas-estructuras-profundas'=>'atlas-deep/index'];
        $view=resource_path('views/laboratories/'.($views[$slug]??$slug).'.blade.php');
        $sources=[__DIR__.'/AutoevaluationQuestions.php'=>hash_file('sha256',__DIR__.'/AutoevaluationQuestions.php')]; $pending=[$view];
        while ($pending) {
            $file=array_pop($pending);
            if (!is_file($file) || isset($sources[$file])) continue;
            $content=file_get_contents($file); $sources[$file]=hash('sha256',$content);
            preg_match_all("/neurolab\/([^'\"{}]+\.(?:json|js|mjs))/",$content,$assets);
            foreach ($assets[1] as $asset) $pending[]=public_path('neurolab/'.$asset);
            preg_match_all("/@include\('([a-zA-Z0-9_.-]+)'/",$content,$includes);
            foreach ($includes[1] as $include) $pending[]=resource_path('views/'.str_replace('.','/',$include).'.blade.php');
        }
        // Vite modules and atlas metadata also contain educational material.
        if (str_contains($slug,'atlas') || $slug==='neurona-3d') {
            foreach (glob(resource_path('js/neurolab/*')) as $file) if(is_file($file))$sources[$file]=hash_file('sha256',$file);
            foreach (glob(config_path('neurolab_atlas*.php')) as $file) $sources[$file]=hash_file('sha256',$file);
        }
        ksort($sources);
        return hash('sha256',json_encode([config('neurolab_labs.labs.'.$slug),array_values($sources)],JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR));
    }

    public static function state(string $slug): array
    {
        $version=self::version($slug);
        $review=DB::table('scientific_reviews')->where('module_slug',$slug)->where('content_hash',$version)->first();
        return ['version'=>$version,'status'=>$review?->status??'pending','review'=>$review];
    }
}
