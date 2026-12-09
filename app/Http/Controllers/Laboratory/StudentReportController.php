<?php
namespace App\Http\Controllers\Laboratory;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class StudentReportController extends Controller
{
    public function index(Request $request)
    {
        $labs=config('neurolab_labs.labs',[]);
        $filters=$request->validate(['module'=>['nullable','string',Rule::in(array_keys($labs))],'from'=>'nullable|date_format:Y-m-d','to'=>'nullable|date_format:Y-m-d|after_or_equal:from']);
        $grades=DB::table('lab_exam_attempts as a')->join('lab_exams as e','e.id','=','a.lab_exam_id')->join('lab_exam_grades as g','g.lab_exam_attempt_id','=','a.id')
            ->where('a.student_id',$request->user()->id)->whereIn('a.status',['submitted','pending_review'])->whereNotNull('a.submitted_at')->whereNotNull('g.published_at');
        $evidence=DB::table('autoevaluation_results')->where('student_id',$request->user()->id);
        if(!empty($filters['module'])){$grades->where('e.lab_slug',$filters['module']);$evidence->where('module_slug',$filters['module']);}
        if(!empty($filters['from'])){$grades->whereDate('g.published_at','>=',$filters['from']);$evidence->whereDate('completed_at','>=',$filters['from']);}
        if(!empty($filters['to'])){$grades->whereDate('g.published_at','<=',$filters['to']);$evidence->whereDate('completed_at','<=',$filters['to']);}
        $rows=$grades->select('e.title','a.attempt_number','g.total_points','g.max_points','g.grade','g.feedback','g.published_at')->orderByDesc('g.published_at')->orderByDesc('g.id')->paginate(15,['*'],'grades_page')->withQueryString();
        $autoevaluations=$evidence->orderByDesc('completed_at')->orderByDesc('id')->paginate(15,['*'],'evidence_page')->withQueryString();
        return response()->view('reports.student',compact('rows','autoevaluations','filters','labs'))->header('Cache-Control','private, no-store');
    }
}
