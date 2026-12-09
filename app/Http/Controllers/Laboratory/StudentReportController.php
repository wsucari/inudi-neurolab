<?php
namespace App\Http\Controllers\Laboratory;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
class StudentReportController extends Controller {
    public function index(Request $r) {
        // Solo notas publicadas del usuario autenticado, por intento.
        $rows=DB::table('lab_exam_attempts as a')->join('lab_exams as e','e.id','=','a.lab_exam_id')->join('lab_exam_grades as g','g.lab_exam_attempt_id','=','a.id')->where('a.student_id',$r->user()->id)->whereIn('a.status',['submitted','pending_review'])->whereNotNull('a.submitted_at')->whereNotNull('g.published_at')->select('e.title','a.attempt_number','g.total_points','g.max_points','g.grade','g.feedback','g.published_at')->orderByDesc('g.published_at')->orderByDesc('g.id')->get();
        $autoevaluations=DB::table('autoevaluation_results')->where('student_id',$r->user()->id)
            ->orderByDesc('completed_at')->orderByDesc('id')->get();
        return response()->view('reports.student',compact('rows','autoevaluations'))->header('Cache-Control','private, no-store');
    }
}
