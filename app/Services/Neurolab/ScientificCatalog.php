<?php
namespace App\Services\Neurolab;

final class ScientificCatalog
{
    // El estado se deriva de rutas y publicaciones reales; no concede permisos.
    public static function resolve(array $areas, array $labs, string $role, callable $hasRoute): array
    {
        foreach ($areas as &$area) {
            foreach ($area['items'] as &$item) {
                $target = $item['target'];
                $item['state'] = 'planned';
                $item['route'] = null;
                $item['params'] = [];
                if ($target === null) continue;
                if (str_starts_with($target, '@')) {
                    $name = substr($target, 1);
                    if (!$hasRoute($name)) { $item['state'] = 'missing'; continue; }
                    if (str_starts_with($name, 'teacher.') && $role !== 'teacher') {
                        $item['state'] = 'restricted'; continue;
                    }
                    $item['route'] = $name;
                } else {
                    if (!($labs[$target]['published'] ?? false) || !$hasRoute('labs.show')) {
                        $item['state'] = 'missing'; continue;
                    }
                    $item['route'] = 'labs.show';
                    $item['params'] = ['slug' => $target];
                }
                $item['state'] = $item['integrated'] ? 'integrated' : 'available';
            }
            unset($item);
        }
        unset($area);
        return $areas;
    }
    public static function filter(array $areas, string $q, string $category, string $availability): array
    {
        $normalize = static function(string $s): string {
            return strtolower(strtr(trim($s), ['á'=>'a','é'=>'e','í'=>'i','ó'=>'o','ú'=>'u','ü'=>'u','Á'=>'a','É'=>'e','Í'=>'i','Ó'=>'o','Ú'=>'u','Ü'=>'u','Ñ'=>'ñ']));
        };
        $q = $normalize($q);
        foreach ($areas as $key => &$area) {
            if ($category !== '' && $category !== $key) { unset($areas[$key]); continue; }
            $area['items'] = array_values(array_filter($area['items'], static function($i) use ($q,$availability,$normalize,$area) {
                $match = $q === '' || str_contains($normalize($i['code'].' '.$i['title'].' '.$i['objective'].' '.$area['name']), $q);
                return $match && ($availability === '' || ($availability === 'available' ? in_array($i['state'], ['available','integrated'], true) : $i['state'] === $availability));
            }));
            if (!$area['items']) unset($areas[$key]);
        }
        unset($area);
        return $areas;
    }
}
