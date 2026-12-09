<?php
namespace App\Services\Neurolab;

final class ProgressMetrics
{
    // Una asignación cuenta una sola vez, independientemente de sus intentos.
    public static function state(int $submitted, int $started, string $availability): string
    {
        if ($submitted > 0) return 'entregada';
        if ($availability !== 'disponible') return $availability;
        return $started > 0 ? 'en curso' : 'pendiente';
    }

    public static function percentage(int $submitted, int $total): ?float
    {
        return $total > 0 ? round(100 * $submitted / $total, 1) : null;
    }
}
