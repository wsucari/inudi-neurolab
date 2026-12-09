<?php
namespace App\Http\Controllers\Laboratory;

use App\Http\Controllers\Controller;
use App\Services\Neurolab\AnalyticsMetrics;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AcademicReportController extends Controller
{
    public function index(Request $request)
    { return $this->report($request, false); }
    public function export(Request $request)
    { return $this->report($request, true); }
    private function report(Request $request, bool $csv)
    { return DB::transaction(fn()=> $this->dataset($request,$csv)); }
    private function dataset(Request $request, bool $csv)
    {
        $data = $request->validate(['classroom_id' => 'nullable|integer|min:1']);
        $teacher = $request->user()->id;
        // Solo aulas propias; se incluyen las inactivas para consulta historica.
        $owned = DB::table('classrooms as c')->where('c.teacher_id', $teacher);
        $classrooms = (clone $owned)->join('academic_periods as p', 'p.id', '=', 'c.academic_period_id')
            ->select('c.id','c.name','c.section','c.active','p.name as period')->orderBy('p.name','desc')->orderBy('c.name')->get();
        $id = $data['classroom_id'] ?? $classrooms->first()->id ?? null;
        if ($id === null) { abort_if($csv,404); return response()->view('reports.academic', ['classrooms'=>$classrooms,'classroom'=>null])->header('Cache-Control','private, no-store'); }
        $classroom = $classrooms->firstWhere('id', $id);
        abort_unless($classroom, 404);

        // Universo: matriculas actuales con rol estudiante, incluso cuentas pendientes o suspendidas.
        $roster = DB::table('enrollments as en')->join('users as u','u.id','=','en.student_id')
            ->where('en.classroom_id',$id)->where('u.role','student');
        $students = (clone $roster)->count();
        $studentIds = (clone $roster)->select('u.id');
        // Solo actividades publicadas que ya iniciaron; las futuras no penalizan el avance.
        $assignments = DB::table('lab_assignments')->where('classroom_id',$id)->where('status','published')->where('starts_at','<=',now());
        $exams = DB::table('lab_exams')->where('classroom_id',$id)->where('teacher_id',$teacher)->where('status','published')->where('starts_at','<=',now());
        $nPractices = (clone $assignments)->count();
        $nExams = (clone $exams)->count();
        $practicePairs = DB::table('lab_attempts')->whereIn('student_id',clone $studentIds)
            ->whereIn('lab_assignment_id',(clone $assignments)->select('id'))->where('status','submitted')->whereNotNull('submitted_at')
            ->select('student_id','lab_assignment_id')->distinct();
        $examPairs = DB::table('lab_exam_attempts')->whereIn('student_id',clone $studentIds)
            ->whereIn('lab_exam_id',(clone $exams)->select('id'))->whereIn('status',['submitted','pending_review'])->whereNotNull('submitted_at')
            ->select('student_id','lab_exam_id')->distinct();
        $practiceDelivered = DB::query()->fromSub(clone $practicePairs,'pp')->count();
        $examDelivered = DB::query()->fromSub(clone $examPairs,'ep')->count();
        // Una nota por estudiante y examen: el ultimo intento con nota publicada, no la mejor nota.
        $gradeBase = DB::table('lab_exam_grades as g')->join('lab_exam_attempts as a','a.id','=','g.lab_exam_attempt_id')
            ->whereIn('a.student_id',clone $studentIds)->whereIn('a.lab_exam_id',(clone $exams)->select('id'))
            ->whereNotNull('g.published_at')->whereIn('a.status',['submitted','pending_review'])->whereNotNull('a.submitted_at');
        $latest = (clone $gradeBase)->select('a.student_id','a.lab_exam_id')->selectRaw('MAX(a.attempt_number) as latest_number')->groupBy('a.student_id','a.lab_exam_id');
        $grades = (clone $gradeBase)->joinSub($latest,'lg',function($join){
            $join->on('a.student_id','=','lg.student_id')->on('a.lab_exam_id','=','lg.lab_exam_id')->on('a.attempt_number','=','lg.latest_number');
        })->select('a.student_id','a.lab_exam_id','g.grade');
        $gradeCount = DB::query()->fromSub(clone $grades,'gr')->count();
        $average = DB::query()->fromSub(clone $grades,'gr')->avg('grade');
        $bins = [];
        foreach ([[0,5],[5,10],[10,15],[15,20]] as [$lo,$hi]) {
            $q = DB::query()->fromSub(clone $grades,'gr')->where('grade','>=',$lo)->where('grade',$hi===20?'<=':'<',$hi);
            $bins[] = ['label'=>$lo.' a '.($hi===20?'20':('< '.$hi)), 'count'=>$q->count()];
        }
        $pCount = DB::query()->fromSub(clone $practicePairs,'pp')->select('student_id')->selectRaw('COUNT(*) as delivered')->groupBy('student_id');
        $eCount = DB::query()->fromSub(clone $examPairs,'ep')->select('student_id')->selectRaw('COUNT(*) as delivered')->groupBy('student_id');
        $gCount = DB::query()->fromSub(clone $grades,'gr')->select('student_id')->selectRaw('COUNT(*) as graded, AVG(grade) as average')->groupBy('student_id');
        $rows = (clone $roster)->leftJoinSub($pCount,'pc','pc.student_id','=','u.id')->leftJoinSub($eCount,'ec','ec.student_id','=','u.id')->leftJoinSub($gCount,'gc','gc.student_id','=','u.id')
            ->select('u.id','u.name','u.status')->selectRaw('COALESCE(pc.delivered,0) as practices, COALESCE(ec.delivered,0) as exams, COALESCE(gc.graded,0) as graded, gc.average')
            ->orderBy('u.name')->orderBy('u.id')->get();
        $practiceRate = AnalyticsMetrics::rate($practiceDelivered,$students*$nPractices);
        $examRate = AnalyticsMetrics::rate($examDelivered,$students*$nExams);
        if ($csv) {
            return response()->streamDownload(function() use ($rows,$nPractices,$nExams) {
                $out=fopen('php://output','w');
                fwrite($out,"\xEF\xBB\xBF");
                fputcsv($out,['Estudiante','Estado','Practicas entregadas','Practicas disponibles','Evaluaciones entregadas','Evaluaciones disponibles','Evaluaciones calificadas','Promedio descriptivo'], ';', '"', '');
                foreach($rows as $row) fputcsv($out,[\App\Services\Neurolab\ReportCsv::safe($row->name),\App\Services\Neurolab\ReportCsv::safe($row->status),$row->practices,$nPractices,$row->exams,$nExams,$row->graded,$row->average===null?'':number_format($row->average,2,'.','')],';','"','');
                fclose($out);
            },'aula-'.(int)$id.'-seguimiento.csv',['Content-Type'=>'text/csv; charset=UTF-8','Cache-Control'=>'private, no-store']);
        }
        return response()->view('reports.academic' ,compact('classrooms','classroom','students','nPractices','nExams','practiceDelivered','examDelivered','gradeCount','average','bins','rows','practiceRate','examRate'))->header('Cache-Control','private, no-store');
    }
}
