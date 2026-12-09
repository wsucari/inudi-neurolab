<?php
namespace App\Http\Controllers\Laboratory;
use App\Http\Controllers\Controller;
use App\Services\Neurolab\GradeCalculator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use InvalidArgumentException;
class GradeController extends Controller {
 // Se verifica tanto el propietario del examen como el docente actual del aula.
 private function query(){return DB::table('lab_exam_attempts as a')->join('lab_exams as e','e.id','=','a.lab_exam_id')->join('classrooms as c','c.id','=','e.classroom_id')->join('users as u','u.id','=','a.student_id')->leftJoin('lab_exam_grades as g','g.lab_exam_attempt_id','=','a.id')->whereIn('a.status',['submitted','pending_review'])->whereNotNull('a.submitted_at');}
 private function owned(Request $r){return $this->query()->where('e.teacher_id',$r->user()->id)->where('c.teacher_id',$r->user()->id);}
 public function teacher(Request $r){$rows=$this->owned($r)->select('a.id','a.attempt_number','a.status','a.auto_points','a.max_points','e.title','u.name','g.grade','g.published_at')->orderByDesc('a.id')->paginate(25);return view('grades.teacher',compact('rows'));}
 private function attempt(Request $r,int $id){$a=$this->owned($r)->where('a.id',$id)->select('a.*','e.title','u.name','g.grade','g.feedback','g.manual_scores','g.published_at')->first();abort_unless($a,404);return $a;}
 public function review(Request $r,int $attempt){$a=$this->attempt($r,$attempt);$items=json_decode($a->snapshot,true,32,JSON_THROW_ON_ERROR);$answers=json_decode($a->answers,true,32,JSON_THROW_ON_ERROR);$scores=json_decode($a->scores,true,32,JSON_THROW_ON_ERROR);$manual=$a->manual_scores?json_decode($a->manual_scores,true):[];return response()->view('grades.review',compact('a','items','answers','scores','manual'))->header('Cache-Control','no-store');}
 public function publish(Request $r,int $attempt){
  $d=$r->validate(['manual'=>'sometimes|array|max:30','manual.*'=>'required|integer|min:0|max:100','feedback'=>'nullable|string|max:5000','confirm'=>'accepted']);
  DB::transaction(function()use($r,$attempt,$d){
   // Escritura inicial serializa publicaciones concurrentes en SQLite.
   DB::table('lab_exam_attempts')->where('id',$attempt)->whereIn('id',$this->owned($r)->select('a.id'))->update(['updated_at'=>now()]);
   $a=$this->attempt($r,$attempt);abort_if($a->published_at,409,'La nota ya fue publicada.');
   $items=json_decode($a->snapshot,true,32,JSON_THROW_ON_ERROR);$scores=json_decode($a->scores,true,32,JSON_THROW_ON_ERROR);
   $manual=array_map('intval',$d['manual']??[]);
   try{$result=GradeCalculator::calculate($items,$scores,$manual);}catch(InvalidArgumentException $e){throw ValidationException::withMessages(['manual'=>$e->getMessage()]);}
   abort_unless($result['max']===(int)$a->max_points&&$result['auto']===(int)$a->auto_points,409,'Puntajes originales inconsistentes.');
   DB::table('lab_exam_grades')->insert(['lab_exam_attempt_id'=>$a->id,'reviewed_by'=>$r->user()->id,'manual_scores'=>json_encode((object)$manual,JSON_THROW_ON_ERROR),'auto_points'=>$result['auto'],'manual_points'=>$result['manual'],'total_points'=>$result['total'],'max_points'=>$result['max'],'grade'=>$result['grade'],'feedback'=>$d['feedback']??null,'published_at'=>now(),'created_at'=>now(),'updated_at'=>now()]);
  });return redirect()->route('teacher.grades.review',$attempt)->with('success','Calificación publicada.');
 }
 public function student(Request $r){$rows=$this->query()->where('a.student_id',$r->user()->id)->whereNotNull('g.published_at')->select('e.title','a.attempt_number','g.total_points','g.max_points','g.grade','g.feedback','g.published_at')->orderByDesc('g.published_at')->paginate(20);return response()->view('grades.student',compact('rows'))->header('Cache-Control','no-store');}
}
