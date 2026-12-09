<?php
namespace App\Services\Neurolab;
final class ReportCsv {
    // Neutralizar campos de texto que una hoja de calculo podria interpretar como formula.
    public static function safe(string $value): string {
        return preg_match('/^[\s\x00-\x1F\x7F\x{FEFF}]*[=+@-]|^[\t\r\n]/u',$value)===1 ? "'".$value : $value;
    }
}
