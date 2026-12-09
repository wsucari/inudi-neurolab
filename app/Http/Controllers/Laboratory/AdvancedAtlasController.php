<?php
namespace App\Http\Controllers\Laboratory;
use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
class AdvancedAtlasController extends Controller
{
    public function index(): View
    {
        $atlas = config('neurolab_atlas');
        $path = public_path($atlas['model_path']);
        // No mostrar un archivo distinto del modelo con procedencia documentada.
        $verified = is_file($path) && filesize($path) === $atlas['bytes']
            && hash_file('sha256', $path) === $atlas['sha256'];
        return view('laboratories.atlas-advanced.index', [
            'atlas' => $atlas, 'verified' => $verified,
            'modelUrl' => $verified ? asset($atlas['model_path']) : null,
        ]);
    }
}
