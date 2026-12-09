<?php
namespace App\Services\Neurolab;
use InvalidArgumentException;
final class QuestionImport
{
    public const HEADERS=['lab_slug','type','prompt','difficulty','points','feedback','answer_schema'];
    // Validacion compartida con el banco de preguntas.
    public static function row(array $cells,array $labs): array
    {
        if(count($cells)!==count(self::HEADERS))throw new InvalidArgumentException('Cantidad de columnas no válida.');
        foreach($cells as $value)if($value!==null&&(!is_string($value)&&!is_int($value)&&!is_float($value)))throw new InvalidArgumentException('Tipo de celda no válido.');
        $d=array_combine(self::HEADERS,array_map(fn($v)=>trim((string)$v),$cells));
        foreach($d as $value)if(!mb_check_encoding($value,'UTF-8')||preg_match('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u',$value))throw new InvalidArgumentException('Caracteres de control no permitidos.');
        if(!in_array($d['lab_slug'],$labs,true)||!isset(QuestionSchema::TYPES[$d['type']])) throw new InvalidArgumentException('Laboratorio o tipo no valido.');
        if(!in_array($d['difficulty'],['basic','medium','advanced'],true)||!preg_match('/^(?:[1-9][0-9]?|100)$/D',$d['points'])) throw new InvalidArgumentException('Dificultad o puntaje no valido.');
        if($d['prompt']===''||mb_strlen($d['prompt'])>5000||mb_strlen($d['feedback'])>5000||strlen($d['answer_schema'])>24000) throw new InvalidArgumentException('Longitud de campos no valida.');
        $schema=json_decode($d['answer_schema'],true,32,JSON_THROW_ON_ERROR);
        if(!is_array($schema)) throw new InvalidArgumentException('JSON no valido.');
        $d['answer_schema']=json_encode(QuestionSchema::normalize($d['type'],$schema),JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR);
        $d['points']=(int)$d['points'];return $d;
    }
    public static function key(array $d): string { return hash('sha256',$d['lab_slug'].'|'.$d['type'].'|'.mb_strtolower(trim($d['prompt']))); }
}
