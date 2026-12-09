<?php
namespace App\Services\Neurolab;

final class Assets
{
    /** Shared public assets must refresh immediately after a deployment. */
    public static function url(string $path): string
    {
        $file=public_path($path);
        return asset($path).(is_file($file)?'?v='.substr(hash_file('sha256',$file),0,12):'');
    }
}
