<?php
namespace App\Services\Neurolab;

use Illuminate\Support\Carbon;

final class AutoevaluationIntegrity
{
    public static function hash(object $row): string
    {
        $completed = Carbon::parse($row->completed_at)->toIso8601String();
        $values = [$row->student_id,$row->module_slug,$row->attempt_number,$row->score,$row->max_score,(float)$row->achievement_percentage,$completed,$row->verification_code];
        if ($row->server_scored ?? false) {
            $values = ['v2', ...$values, $row->module_title, $row->feedback, $row->quiz_version, $row->answers, $row->submission_id, $row->lab_attempt_id];
            $payload = json_encode($values, JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR);
        } else $payload = implode('|', $values);
        return hash_hmac('sha256', $payload, (string) config('app.key'));
    }
}
