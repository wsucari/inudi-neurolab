<?php

namespace App\Http\Controllers\Laboratory;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

/** Biblioteca común para usuarios activos. No modifica registros académicos. */
class LibraryController extends Controller
{
    public function index(Request $request)
    {
        $data = $request->validate([
            'q' => 'nullable|string|max:100',
            'category' => 'nullable|in:NA,NF,NS,NC,NE,ED,EX,IC',
            'availability' => 'nullable|in:available,integrated,planned,restricted,missing',
        ]);
        $q = trim($data['q'] ?? '');
        $category = $data['category'] ?? '';
        $availability = $data['availability'] ?? '';
        $labs = config('neurolab_labs.labs', []);
        $hasRoute = static fn(string $name): bool => \Illuminate\Support\Facades\Route::has($name);
        $areas = \App\Services\Neurolab\ScientificCatalog::resolve(config('neurolab_catalog34', []), $labs, $request->user()->role, $hasRoute);
        $filtered = \App\Services\Neurolab\ScientificCatalog::filter($areas, $q, $category, $availability);
        $total = array_sum(array_map(static fn($a) => count($a['items']), $areas));
        $accessible = array_sum(array_map(static fn($a) => count(array_filter($a['items'], static fn($i) => in_array($i['state'], ['available','integrated'], true))), $areas));
        $results = array_sum(array_map(static fn($a) => count($a['items']), $filtered));
        $legacy = ($labs['atlas-cerebral']['published'] ?? false) && $hasRoute('labs.show');
        return view('laboratories.catalog34', compact('areas','filtered','total','accessible','results','legacy','q','category','availability'));
    }

    public function show(string $slug)
    {
        if (config('neurolab_labs.labs.'.$slug.'.published') && ($route = config('neurolab_labs.labs.'.$slug.'.route'))) {
            return redirect()->route($route, request()->only('attempt'));
        }
        // Lista explícita de actividades implementadas; nunca cargar vistas por entrada libre.
        // Lista cerrada de vistas autorizadas.
        $views = ['nervios-craneales' => 'laboratories.nervios-craneales', 'aprendizaje-autorregulado' => 'laboratories.aprendizaje-autorregulado', 'neurociencias-matematicas' => 'laboratories.neurociencias-matematicas', 'neurociencias-escritura' => 'laboratories.neurociencias-escritura', 'neurociencias-lectura' => 'laboratories.neurociencias-lectura', 'emocion-memoria' => 'laboratories.emocion-memoria', 'formacion-habitos' => 'laboratories.formacion-habitos', 'condicionamiento' => 'laboratories.condicionamiento', 'integracion-multisensorial' => 'laboratories.integracion-multisensorial', 'sistema-vestibular' => 'laboratories.sistema-vestibular', 'sistema-gustativo' => 'laboratories.sistema-gustativo', 'sistema-olfativo' => 'laboratories.sistema-olfativo', 'sistema-somatosensorial' => 'laboratories.sistema-somatosensorial', 'eeg-simulado' => 'laboratories.eeg-simulado', 'redes-neuronales-biologicas' => 'laboratories.redes-neuronales-biologicas', 'conduccion-nerviosa' => 'laboratories.conduccion-nerviosa', 'experimentacion-avanzada' => 'laboratories.experimentacion-avanzada', 'neuroeducacion-inclusiva' => 'laboratories.neuroeducacion-inclusiva', 'cognicion-superior' => 'laboratories.cognicion-superior', 'motivacion-recompensa' => 'laboratories.motivacion-recompensa', 'estres-cognicion' => 'laboratories.estres-cognicion', 'sueno-circadiano' => 'laboratories.sueno-circadiano', 'neurobiologia-aprendizaje' => 'laboratories.neurobiologia-aprendizaje', 'lateralizacion' => 'laboratories.lateralizacion', 'neurodesarrollo' => 'laboratories.neurodesarrollo', 'neurotransmisores' => 'laboratories.neurotransmisores', 'sistema-nervioso' => 'laboratories.sistema-nervioso', 'neurona-intro' => 'laboratories.neuron-intro', 'atlas-cerebral' => 'laboratories.atlas-cerebral', 'neurona-3d' => 'laboratories.neurona-3d', 'potencial-accion' => 'laboratories.potencial-accion', 'sinapsis' => 'laboratories.sinapsis', 'vision' => 'laboratories.vision', 'audicion' => 'laboratories.audicion', 'lenguaje' => 'laboratories.lenguaje', 'memoria' => 'laboratories.memoria', 'atencion' => 'laboratories.atencion', 'emociones' => 'laboratories.emociones', 'ejecutivas' => 'laboratories.ejecutivas', 'plasticidad' => 'laboratories.plasticidad', 'reaccion' => 'laboratories.experimentacion'];
        abort_unless(isset($views[$slug]) && config('neurolab_labs.labs.'.$slug.'.published'), 404);
        return view($views[$slug]);
    }
}
