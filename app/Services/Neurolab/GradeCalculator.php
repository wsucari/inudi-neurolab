<?php
namespace App\Services\Neurolab;
use InvalidArgumentException;
final class GradeCalculator {
    // Conserva los puntajes objetivos; solo admite puntajes de preguntas pendientes.
    public static function calculate(array $items,array $scores,array $manual): array {
        if (!array_is_list($items)||!array_is_list($scores)||count($items)!==count($scores)||!count($items)) throw new InvalidArgumentException('Intento inconsistente.');
        $max=0;$auto=0;$review=0;$expected=[];
        foreach($items as $i=>$item){
            $p=$item['points']??0; $s=$scores[$i];
            if(!is_int($p)||$p<1||$p>100) throw new InvalidArgumentException('Puntaje máximo inválido.');
            $max+=$p;
            if($s===null){
                if(($item['type']??'')!=='open') throw new InvalidArgumentException('Pregunta pendiente inválida.');
                $expected[]=$i;$v=$manual[$i]??null;
                if(!is_int($v)||$v<0||$v>$p) throw new InvalidArgumentException('Revise el puntaje de cada respuesta abierta.');
                $review+=$v;
            } else {
                if(!is_int($s)||$s<0||$s>$p) throw new InvalidArgumentException('Puntaje original inválido.');
                $auto+=$s;
            }
        }
        if(count($manual)!==count($expected)||array_diff(array_keys($manual),$expected)) throw new InvalidArgumentException('No se permite modificar puntajes objetivos.');
        return ['auto'=>$auto,'manual'=>$review,'total'=>$auto+$review,'max'=>$max,'grade'=>round(20*($auto+$review)/$max,2,PHP_ROUND_HALF_UP)];
    }
}
