<?php
namespace App\Services\Neurolab;

final class AnalyticsMetrics
{
    // Sin oportunidades no existe una tasa interpretable.
    public static function rate(int $completed, int $opportunities): ?float
    {
        return $opportunities > 0 ? round(100 * $completed / $opportunities, 1) : null;
    }
}
