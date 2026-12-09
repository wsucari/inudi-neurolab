<?php
namespace App\Services\Neurolab;
final class ExamScoring {
    // Claves y puntajes se calculan exclusivamente en el servidor.
    public static function score(string $type,array $s,mixed $a,int $points): ?int {
        if ($type==='open') return $a===null || $a==='' ? 0 : null;
        if (in_array($type,['single','multiple','anatomy'],true)) {
            if (!is_array($a) || !array_is_list($a)) return 0;
            foreach($a as $v) if(!is_string($v)||!ctype_digit($v)) return 0;
            $a=array_map('intval',$a); $c=$s['correct']; sort($a); sort($c); return $a===$c?$points:0;
        }
        if($type==='boolean') return $a===($s['correct']?'1':'0')?$points:0;
        if($type==='fill') { if(!is_string($a)) return 0; foreach($s['accepted'] as $v) if(mb_strtolower(trim($a),'UTF-8')===mb_strtolower(trim($v),'UTF-8')) return $points; return 0; }
        if($type==='ordering') return is_array($a)&&array_values($a)===array_map('strval',array_keys($s['order']))?$points:0;
        if($type==='matching') return is_array($a)&&array_values($a)===array_map('strval',array_keys($s['pairs']))?$points:0;
        return 0;
    }
    // Proyeccion publica: nunca incluye claves, rubricas ni retroalimentacion.
    public static function publicOptions(string $type,array $s): array {
        $out=[];
        $items=match($type){'single','multiple','anatomy'=>$s['options'],'ordering'=>$s['order'],'matching'=>array_column($s['pairs'],'right'),default=>[]};
        foreach($items as $i=>$v) $out[]=['id'=>(string)$i,'label'=>$v];
        shuffle($out); return $out;
    }
}
