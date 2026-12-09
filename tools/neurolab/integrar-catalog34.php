<?php
// Actualizacion localizada y respaldada del controlador y manifiesto.
declare(strict_types=1);
$root = dirname(__DIR__,2);
$controller = 'app/Http/Controllers/Laboratory/LibraryController.php';
$manifest = 'tools/neurolab/manifest.json';
$old = [];
foreach ([$controller,$manifest] as $f) {
    $s = file_get_contents($root.'/'.$f);
    if ($s === false) throw new RuntimeException('No se pudo leer '.$f);
    $old[$f] = $s;
}
$anchor = <<<'PHPOLD'
    public function index(Request $request)
    {
        $data = $request->validate([
            'q' => 'nullable|string|max:100',
            'category' => 'nullable|string|max:40',
            'availability' => 'nullable|in:available,planned',
        ]);
        $categories = config('neurolab_labs.categories', []);
        $all = collect(config('neurolab_labs.labs', []));
        $q = trim($data['q'] ?? '');
        $category = $data['category'] ?? '';
        $availability = $data['availability'] ?? '';
        $labs = $all->filter(function ($lab) use ($q, $category, $availability) {
            return ($q === '' || mb_stripos($lab['title'].' '.$lab['description'], $q) !== false)
                && ($category === '' || $lab['category'] === $category)
                && ($availability === '' || $lab['published'] === ($availability === 'available'));
        });
        $published = $all->where('published', true)->count();
        return view('laboratories.library', compact('categories','labs','q','category','availability','all','published'));
    }
PHPOLD;
$replacement = <<<'PHPNEW'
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
PHPNEW;
$src = str_replace("\r\n", "\n", $old[$controller]);
if (substr_count($src,$replacement) === 1) {
    $updated = $old[$controller];
} elseif (substr_count($src,$anchor) === 1) {
    $updated = str_replace($anchor,$replacement,$src);
    if (str_contains($old[$controller], "\r\n")) $updated = str_replace("\n", "\r\n", $updated);
} else {
    throw new RuntimeException('Controlador personalizado o version distinta; no se modificaron archivos centrales.');
}
$m = json_decode($old[$manifest],true,512,JSON_THROW_ON_ERROR);
foreach (['assets'=>['public/neurolab/catalog34.css','config/neurolab_catalog34.php','app/Services/Neurolab/ScientificCatalog.php','resources/views/laboratories/catalog34.blade.php'],'tests'=>['tests/neurolab/catalog34-test.php']] as $key=>$items) {
    if (!is_array($m[$key] ?? null)) throw new RuntimeException('Manifiesto invalido');
    foreach($items as $item) if (!in_array($item,$m[$key],true)) $m[$key][]=$item;
}
$new = [$controller=>$updated,$manifest=>json_encode($m,JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES|JSON_THROW_ON_ERROR)."\n"];
$backup = $root.'/backups/catalog34-'.date('Ymd-His').'-'.bin2hex(random_bytes(3));
if (!mkdir($backup,0700,true)) throw new RuntimeException('No se pudo crear respaldo');
foreach ($old as $f=>$s) if (file_put_contents($backup.'/'.str_replace('/','__',$f),$s)!==strlen($s)) throw new RuntimeException('No se pudo respaldar '.$f);
$written=[];
try {
    foreach($new as $f=>$s) {
        if ($s===$old[$f]) continue;
        $written[]=$f;
        if(file_put_contents($root.'/'.$f,$s,LOCK_EX)!==strlen($s)) throw new RuntimeException('Error de escritura '.$f);
    }
} catch(Throwable $e) {
    foreach($written as $f) file_put_contents($root.'/'.$f,$old[$f],LOCK_EX);
    throw $e;
}
echo "Catalogo integrado. Respaldo: $backup\n";
