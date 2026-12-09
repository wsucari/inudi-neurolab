<?php

namespace App\Http\Controllers\Laboratory;

use App\Http\Controllers\Controller;
use Dompdf\Dompdf;
use Dompdf\Options;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AutoevaluationController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'module' => ['required','string','max:80','regex:/^[a-z0-9-]+$/'],
            'score' => ['required','integer','min:0','max:500'],
            'max_score' => ['required','integer','min:1','max:500'],
            'feedback' => ['nullable','string','max:6000'],
        ]);
        abort_unless($data['score'] <= $data['max_score'], 422, 'La puntuación supera el máximo.');
        $lab = config('neurolab_labs.labs.'.$data['module']);
        abort_unless(is_array($lab) && ($lab['published'] ?? false), 422, 'Módulo no disponible.');

        $result = DB::transaction(function () use ($request, $data, $lab) {
            DB::table('users')->where('id', $request->user()->id)->update(['id'=>DB::raw('id')]);
            $attempt = (int) DB::table('autoevaluation_results')
                ->where('student_id', $request->user()->id)
                ->where('module_slug', $data['module'])->max('attempt_number') + 1;
            $labAttempt = DB::table('lab_attempts as t')
                ->join('lab_assignments as a', 'a.id', '=', 't.lab_assignment_id')
                ->join('enrollments as e', function ($join) use ($request) {
                    $join->on('e.classroom_id', '=', 'a.classroom_id')->where('e.student_id', '=', $request->user()->id);
                })
                ->where('t.student_id', $request->user()->id)
                ->where('t.status', 'started')->where('a.lab_slug', $data['module'])
                ->orderByDesc('t.id')->value('t.id');
            $percentage = round($data['score'] * 100 / $data['max_score'], 2);
            do { $code = 'NL-'.now()->format('ymd').'-'.Str::upper(Str::random(10)); }
            while (DB::table('autoevaluation_results')->where('verification_code', $code)->exists());
            $completed = now();
            $payload = implode('|', [$request->user()->id,$data['module'],$attempt,$data['score'],$data['max_score'],$percentage,$completed->toIso8601String(),$code]);
            $hash = hash_hmac('sha256', $payload, (string) config('app.key'));
            $id = DB::table('autoevaluation_results')->insertGetId([
                'student_id'=>$request->user()->id,
                'lab_attempt_id'=>$labAttempt,
                'module_slug'=>$data['module'],
                'module_title'=>$lab['title'],
                'attempt_number'=>$attempt,
                'score'=>$data['score'],
                'max_score'=>$data['max_score'],
                'achievement_percentage'=>$percentage,
                'feedback'=>trim($data['feedback'] ?? '') ?: null,
                'completed_at'=>$completed,
                'verification_code'=>$code,
                'integrity_hash'=>$hash,
                'created_at'=>$completed,
                'updated_at'=>$completed,
            ]);
            return DB::table('autoevaluation_results')->find($id);
        }, 3);

        return response()->json([
            'message'=>'Resultado registrado como evidencia verificable.',
            'code'=>$result->verification_code,
            'attempt'=>$result->attempt_number,
            'percentage'=>(float) $result->achievement_percentage,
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
        $completed = \Illuminate\Support\Carbon::parse($row->completed_at)->toIso8601String();
        $payload = implode('|', [$row->student_id,$row->module_slug,$row->attempt_number,$row->score,$row->max_score,(float)$row->achievement_percentage,$completed,$row->verification_code]);
        return hash_hmac('sha256', $payload, (string) config('app.key'));
    }
}
