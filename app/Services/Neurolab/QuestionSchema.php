<?php
namespace App\Services\Neurolab;
use InvalidArgumentException;

// Contrato de datos reutilizable para importacion y evaluacion futuras.
final class QuestionSchema
{
    public const TYPES = ['single'=>'Selección única','multiple'=>'Selección múltiple','boolean'=>'Verdadero o falso','fill'=>'Completar','matching'=>'Emparejamiento','ordering'=>'Ordenamiento','anatomy'=>'Identificación anatómica textual','open'=>'Respuesta abierta'];
    public static function normalize(string $type, array $d): array
    {
        $fail = static function () { throw new InvalidArgumentException('La estructura de respuestas no corresponde al tipo de pregunta.'); };
        $strings = static function ($a, $min=1) use ($fail) {
            if (!is_array($a) || !array_is_list($a) || count($a)<$min || count($a)>30) $fail();
            foreach ($a as &$v) { if (!is_string($v) || trim($v)==='' || strlen($v)>1000) $fail(); $v=trim($v); } unset($v);
            if (count(array_unique($a))!==count($a)) $fail();
            return $a;
        };
        if (in_array($type,['single','multiple','anatomy'],true)) {
            $options=$strings($d['options']??null,2); $correct=$d['correct']??null;
            if (!is_array($correct)||!array_is_list($correct)||count($correct)<1||count($correct)>count($options)||($type!=='multiple'&&count($correct)!==1)) $fail();
            foreach($correct as $i) if(!is_int($i)||$i<0||$i>=count($options)) $fail();
            if(count(array_unique($correct))!==count($correct)) $fail();
            return ['options'=>$options,'correct'=>$correct];
        }
        if ($type==='boolean') { if(!is_bool($d['correct']??null)) $fail(); return ['correct'=>$d['correct']]; }
        if ($type==='fill') return ['accepted'=>$strings($d['accepted']??null)];
        if ($type==='ordering') return ['order'=>$strings($d['order']??null,2)];
        if ($type==='matching') {
            $pairs=$d['pairs']??null; if(!is_array($pairs)||!array_is_list($pairs)||count($pairs)<2||count($pairs)>30) $fail();
            $left=[];$right=[];foreach($pairs as $p){if(!is_array($p)||!isset($p['left'],$p['right']))$fail();$left[]=$p['left'];$right[]=$p['right'];}
            $left=$strings($left,2);$right=$strings($right,2);return ['pairs'=>array_map(fn($a,$b)=>['left'=>$a,'right'=>$b],$left,$right)];
        }
        if ($type==='open') { $r=$d['rubric']??null; if(!is_string($r)||trim($r)===''||strlen($r)>10000)$fail();return ['rubric'=>trim($r)]; }
        $fail();
    }
}
