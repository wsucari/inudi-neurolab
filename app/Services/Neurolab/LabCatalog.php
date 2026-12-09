<?php

namespace App\Services\Neurolab;

use Illuminate\Http\Request;

final class LabCatalog
{
    public static function currentSlug(Request $request): ?string
    {
        if ($request->routeIs('labs.show')) return $request->route('slug');
        foreach (config('neurolab_labs.labs', []) as $slug => $lab) {
            if (isset($lab['route']) && $request->routeIs($lab['route'])) return $slug;
        }
        return null;
    }

    public static function url(string $slug, array $parameters = []): string
    {
        $route = config('neurolab_labs.labs.'.$slug.'.route', 'labs.show');
        return route($route, $route === 'labs.show' ? ['slug' => $slug] + $parameters : $parameters);
    }
}
