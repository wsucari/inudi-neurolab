<?php

namespace App\Http\Controllers\Laboratory;

use App\Http\Controllers\Controller;
use Dompdf\Dompdf;
use Dompdf\Options;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\LabAssignment;
use App\Services\Neurolab\AutoevaluationQuestions;
use App\Services\Neurolab\AutoevaluationIntegrity;

class AutoevaluationController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'module' => ['required','string','max:80','regex:/^[a-z0-9-]+$/'],
            'submission_id' => ['required','uuid'],
            'quiz_version' => ['required','string','size:64'],
            'answers' => ['required','array','max:100'],
            'answers.*' => ['required','string','max:500'],
            'lab_attempt_id' => ['nullable','integer','min:1'],
            'score' => ['prohibited'], 'max_score' => ['prohibited'], 'feedback' => ['prohibited'],
        ]);
        $lab = config('neurolab_labs.labs.'.$data['module']);
        abort_unless(is_array($lab) && ($lab['published'] ?? false), 422, 'Módulo no disponible.');

        $calculated = AutoevaluationQuestions::score($data['module'], $data['quiz_version'], $data['answers']);
        $result = DB::transaction(function () use ($request, $data, $lab, $calculated) {
            DB::table('users')->where('id', $request->user()->id)->update(['id'=>DB::raw('id')]);
            $existing = DB::table('autoevaluation_results')->where('student_id',$request->user()->id)->where('submission_id',$data['submission_id'])->first();
            if ($existing) {
                abort_unless($existing->module_slug === $data['module'] && $existing->quiz_version === $data['quiz_version'] && json_decode($existing->answers,true) == $data['answers'] && (int)$existing->lab_attempt_id === (int)($data['lab_attempt_id']??0), 409, 'El identificador ya pertenece a otro envío.');
                return $existing;
            }
            $attempt = (int) DB::table('autoevaluation_results')
                ->where('student_id', $request->user()->id)
                ->where('module_slug', $data['module'])->max('attempt_number') + 1;
            $labAttempt = null;
            if (!empty($data['lab_attempt_id'])) {
                $attemptRow = DB::table('lab_attempts')->where('id',$data['lab_attempt_id'])->where('student_id',$request->user()->id)->where('status','started')->first();
                abort_unless($attemptRow,422,'El intento no está disponible.');
                $assignment = LabAssignment::with('classroom')->find($attemptRow->lab_assignment_id);
                abort_unless($assignment && $assignment->lab_slug === $data['module'] && $assignment->availability() === 'disponible'
                    && DB::table('enrollments')->where('classroom_id',$assignment->classroom_id)->where('student_id',$request->user()->id)->exists(),422,'La asignación fue retirada, venció o ya no está disponible.');
                $labAttempt = $attemptRow->id;
            }
            $percentage = round($calculated['score'] * 100 / $calculated['max_score'], 2);
            do { $code = 'NL-'.now()->format('ymd').'-'.Str::upper(Str::random(10)); }
            while (DB::table('autoevaluation_results')->where('verification_code', $code)->exists());
            $completed = now();
            $id = DB::table('autoevaluation_results')->insertGetId([
                'student_id'=>$request->user()->id,
                'lab_attempt_id'=>$labAttempt,
                'module_slug'=>$data['module'],
                'module_title'=>$lab['title'],
                'attempt_number'=>$attempt,
                'score'=>$calculated['score'],
                'max_score'=>$calculated['max_score'],
                'achievement_percentage'=>$percentage,
                'feedback'=>$calculated['feedback'],
                'completed_at'=>$completed,
                'verification_code'=>$code,
                'integrity_hash'=>str_repeat('0',64),
                'submission_id'=>$data['submission_id'],
                'answers'=>json_encode($data['answers'],JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR),
                'quiz_version'=>$data['quiz_version'], 'server_scored'=>true,
                'created_at'=>$completed,
                'updated_at'=>$completed,
            ]);
            $row = DB::table('autoevaluation_results')->find($id);
            DB::table('autoevaluation_results')->where('id',$id)->update(['integrity_hash'=>AutoevaluationIntegrity::hash($row)]);
            return $row;
        }, 3);

        $request->attributes->set('neurolab.audit_refs',['autoevaluation'=>(int)$result->id]);
        return response()->json([
            'message'=>'Resultado registrado como evidencia verificable.',
            'code'=>$result->verification_code,
            'attempt'=>$result->attempt_number,
            'percentage'=>(float) $result->achievement_percentage,
            'score'=>(int)$result->score, 'max_score'=>(int)$result->max_score,
            'pdf_url'=>route('student.autoevaluations.pdf', $result->id),
            'verify_url'=>route('autoevaluations.verify', $result->verification_code),
        ], 201)->header('Cache-Control', 'private, no-store');
    }

    public function pdf(Request $request, int $result)
    {
        $row = DB::table('autoevaluation_results as r')->join('users as u','u.id','=','r.student_id')
            ->where('r.id',$result)->where('r.student_id',$request->user()->id)
            ->select('r.*','u.name as student')->first();
        abort_unless($row, 404);
        abort_unless(hash_equals($row->integrity_hash,$this->hashFor($row)),409,'La integridad del registro no es válida.');
        return $this->pdfResponse($row);
    }

    public function verify(string $code)
    {
        $row = DB::table('autoevaluation_results as r')->join('users as u','u.id','=','r.student_id')
            ->where('r.verification_code',$code)->select('r.*','u.name as student')->first();
        abort_unless($row, 404);
        $valid = hash_equals($row->integrity_hash, $this->hashFor($row));
        $initials = collect(preg_split('/\s+/u', trim($row->student)))->filter()->map(fn($part)=>mb_strtoupper(mb_substr($part,0,1)).'.')->join(' ');
        return response()->view('reports.autoevaluation-verify', compact('row','valid','initials'))
            ->header('Cache-Control','public, max-age=300');
    }

    private function pdfResponse(object $row)
    {
        $options = new Options();
        $options->set('isRemoteEnabled', false);
        $options->set('defaultFont', 'DejaVu Sans');
        $dompdf = new Dompdf($options);
        $dompdf->loadHtml(view('reports.autoevaluation-pdf', ['row'=>$row,'verifyUrl'=>route('autoevaluations.verify',$row->verification_code)])->render(), 'UTF-8');
        $dompdf->setPaper('A4');
        $dompdf->render();
        $name = 'neurolab-autoevaluacion-'.strtolower($row->verification_code).'.pdf';
        return response($dompdf->output(), 200, [
            'Content-Type'=>'application/pdf',
            'Content-Disposition'=>'attachment; filename="'.$name.'"',
            'Cache-Control'=>'private, no-store',
        ]);
    }

    private function hashFor(object $row): string
    {
        return AutoevaluationIntegrity::hash($row);
    }
}
