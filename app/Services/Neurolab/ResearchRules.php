<?php
namespace App\Services\Neurolab;
final class ResearchRules {
    public const DESIGNS = ['preexperimental'=>'Preexperimental','quasiexperimental'=>'Cuasiexperimental','experimental'=>'Experimental','correlational'=>'Correlacional'];
    public static function phases(string $design): array {
        return $design === 'correlational' ? ['single'] : ['pre','post'];
    }
    public static function minimumGroups(string $design): int {
        return in_array($design,['quasiexperimental','experimental'],true) ? 2 : 1;
    }
    public static function participantCode(): string { return 'P-'.bin2hex(random_bytes(12)); }
}
