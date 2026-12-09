<?php

namespace App\Services\Neurolab;

use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

final class ExamAttempts
{
    /** Validate opaque option tokens; preserve positions in ordering/matching. */
    public static function evaluate(array $items, array $input): array
    {
        if (count($input)>count($items) || array_diff(array_keys($input),array_keys($items))) {
            throw ValidationException::withMessages(['answer'=>'El cuestionario contiene respuestas ajenas al intento.']);
        }
        $raw=[]; $answers=[]; $scores=[];
        foreach ($items as $i=>$item) {
            $value=$input[$i]??null;
            if (in_array($item['type'],['single','multiple','anatomy','matching','ordering'],true)) {
                $value=$value===null ? [] : (is_array($value)?$value:[$value]);
                if (!array_is_list($value) || count($value)>30) throw ValidationException::withMessages(['answer'=>'Respuesta inválida.']);
                $mapped=[];
                foreach ($value as $token) {
                    if ($token===null || $token==='') { $mapped[]=''; continue; }
                    if (!is_string($token) || !isset($item['map'][$token])) throw ValidationException::withMessages(['answer'=>'Opción inválida para este intento.']);
                    $mapped[]=$item['map'][$token];
                }
                $raw[$i]=$value; $answers[$i]=$mapped;
            } else {
                if ($value!==null && (!is_string($value) || mb_strlen($value)>5000)) throw ValidationException::withMessages(['answer'=>'La respuesta supera el tamaño permitido.']);
                $raw[$i]=$value; $answers[$i]=$value;
            }
            $scores[$i]=ExamScoring::score($item['type'],$item['schema'],$answers[$i],$item['points']);
        }
        return compact('raw','answers','scores');
    }

    public static function save(int $id, int $student, int $revision, array $answers): array
    {
        return DB::transaction(function () use ($id,$student,$revision,$answers) {
            $attempt=self::lock($id,$student);
            if ($attempt->status!=='in_progress') return ['closed'=>true,'revision'=>(int)$attempt->draft_revision];
            if (now()->gte(Carbon::parse($attempt->deadline))) {
                self::finishLocked($attempt); return ['closed'=>true,'revision'=>(int)$attempt->draft_revision];
            }
            abort_unless((int)$attempt->draft_revision===$revision,409,'Se guardó otro avance. Recargue el intento para continuar desde la versión más reciente.');
            $checked=self::evaluate(json_decode($attempt->snapshot,true,512,JSON_THROW_ON_ERROR),$answers);
            DB::table('lab_exam_attempts')->where('id',$id)->update(['draft_answers'=>json_encode($checked['raw'],JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR),'draft_revision'=>$revision+1,'draft_saved_at'=>now(),'updated_at'=>now()]);
            return ['closed'=>false,'revision'=>$revision+1,'saved_at'=>now()->toIso8601String()];
        },3);
    }

    public static function finish(int $id, ?int $student=null, ?array $answers=null): object
    {
        return DB::transaction(function () use ($id,$student,$answers) {
            $attempt=self::lock($id,$student);
            if ($attempt->status!=='in_progress') return $attempt;
            $expired=now()->gte(Carbon::parse($attempt->deadline));
            // Late requests can only submit a draft saved before the deadline.
            if (!$expired && $answers!==null) {
                $checked=self::evaluate(json_decode($attempt->snapshot,true,512,JSON_THROW_ON_ERROR),$answers);
                $attempt->draft_answers=json_encode($checked['raw'],JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR);
                $attempt->draft_saved_at=now()->toDateTimeString();
            }
            if (!$expired && $answers===null) return $attempt;
            return self::finishLocked($attempt);
        },3);
    }

    private static function lock(int $id, ?int $student): object
    {
        $query=DB::table('lab_exam_attempts')->where('id',$id);
        if ($student!==null) $query->where('student_id',$student);
        abort_unless((clone $query)->update(['id'=>DB::raw('id')]),404);
        return $query->first();
    }

    private static function finishLocked(object $attempt): object
    {
        $hasDraft=$attempt->draft_answers!==null;
        $evaluated=self::evaluate(json_decode($attempt->snapshot,true,512,JSON_THROW_ON_ERROR),$hasDraft?json_decode($attempt->draft_answers,true,512,JSON_THROW_ON_ERROR):[]);
        $pending=in_array(null,$evaluated['scores'],true);
        $status=$hasDraft ? ($pending?'pending_review':'submitted') : 'expired';
        DB::table('lab_exam_attempts')->where('id',$attempt->id)->where('status','in_progress')->update([
            'status'=>$status,'answers'=>json_encode($evaluated['answers'],JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR),
            'scores'=>json_encode($evaluated['scores'],JSON_THROW_ON_ERROR),'auto_points'=>array_sum($evaluated['scores']),
            'draft_answers'=>$attempt->draft_answers,'draft_saved_at'=>$attempt->draft_saved_at,
            'submitted_at'=>$hasDraft?now():null,'updated_at'=>now(),
        ]);
        return DB::table('lab_exam_attempts')->find($attempt->id);
    }
}
