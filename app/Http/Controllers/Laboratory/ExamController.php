<?php
namespace App\Http\Controllers\Laboratory;
use App\Http\Controllers\Controller;
use App\Services\Neurolab\QuestionSchema;
use App\Services\Neurolab\ExamScoring;
use App\Services\Neurolab\ExamAttempts;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Carbon;
class ExamController extends Controller {
 private function labs(){return array_filter(config('neurolab_labs.labs',[]),fn($l)=>!empty($l['published']));}
 private function accessible(Request $r){return DB::table('lab_exams as e')->join('classrooms as c','c.id','=','e.classroom_id')->where('c.active',true)->whereColumn('c.teacher_id','e.teacher_id')->where('e.status','published')->whereExists(fn($q)=>$q->selectRaw('1')->from('enrollments')->whereColumn('classroom_id','c.id')->where('student_id',$r->user()->id));}
 public function teacher(Request $r){$classrooms=DB::table('classrooms')->where('teacher_id',$r->user()->id)->where('active',true)->get();$labs=$this->labs();$exams=DB::table('lab_exams')->where('teacher_id',$r->user()->id)->latest('id')->paginate(20);return view('exams.teacher',compact('classrooms','labs','exams'));}
 public function store(Request $r){
  $d=$r->validate(['classroom_id'=>'required|integer','lab_slug'=>['required',Rule::in(array_keys($this->labs()))],'title'=>'required|string|max:150','starts_at'=>'required|date_format:Y-m-d\TH:i','due_at'=>'required|date_format:Y-m-d\TH:i|after:starts_at|after:now','minutes'=>'required|integer|min:1|max:180','max_attempts'=>'required|integer|min:1|max:10','basic'=>'required|integer|min:0|max:30','medium'=>'required|integer|min:0|max:30','advanced'=>'required|integer|min:0|max:30']);
  abort_unless(DB::table('classrooms')->where('id',$d['classroom_id'])->where('teacher_id',$r->user()->id)->where('active',true)->exists(),404);
  $dist=array_intersect_key($d,array_flip(['basic','medium','advanced']));$n=array_sum($dist);if($n<1||$n>30)throw ValidationException::withMessages(['basic'=>'Seleccione entre 1 y 30 preguntas en total.']);
  $pool=[];foreach($dist as $level=>$count){if(!$count)continue;$rows=DB::table('lab_questions')->where('teacher_id',$r->user()->id)->where('lab_slug',$d['lab_slug'])->where('status','active')->where('difficulty',$level)->orderBy('id')->limit(501)->get();if($rows->count()<$count||$rows->count()>500)throw ValidationException::withMessages([$level=>'Cantidad insuficiente o banco superior a 500 preguntas por nivel.']);foreach($rows as $q){$pool[]=['id'=>$q->id,'type'=>$q->type,'prompt'=>$q->prompt,'points'=>(int)$q->points,'difficulty'=>$level,'schema'=>QuestionSchema::normalize($q->type,json_decode($q->answer_schema,true,32,JSON_THROW_ON_ERROR))];}}
  unset($d['basic'],$d['medium'],$d['advanced']);$d['starts_at']=Carbon::parse($d['starts_at']);$d['due_at']=Carbon::parse($d['due_at']);DB::table('lab_exams')->insert($d+['teacher_id'=>$r->user()->id,'pool'=>json_encode($pool,JSON_THROW_ON_ERROR),'distribution'=>json_encode($dist),'status'=>'published','created_at'=>now(),'updated_at'=>now()]);return back()->with('success','Evaluación publicada.');
 }
 public function student(Request $r){$exams=$this->accessible($r)->select('e.id','e.title','e.starts_at','e.due_at','e.minutes','e.max_attempts')->paginate(20);$attempts=DB::table('lab_exam_attempts')->where('student_id',$r->user()->id)->whereIn('lab_exam_id',$this->accessible($r)->select('e.id'))->select('id','lab_exam_id','attempt_number','status','deadline','auto_points','max_points')->get()->groupBy('lab_exam_id');return view('exams.student',compact('exams','attempts'));}
 public function start(Request $r,int $exam){$id=DB::transaction(function()use($r,$exam){
  // Escritura inicial serializa los inicios concurrentes en SQLite.
  DB::table('lab_exams')->where('id',$exam)->whereIn('id',$this->accessible($r)->select('e.id'))->update(['updated_at'=>now()]);
  $e=$this->accessible($r)->where('e.id',$exam)->select('e.*')->first();abort_unless($e,404);abort_unless(now()->gte(Carbon::parse($e->starts_at))&&now()->lt(Carbon::parse($e->due_at)),403);
  $q=DB::table('lab_exam_attempts')->where('lab_exam_id',$exam)->where('student_id',$r->user()->id);$last=(clone $q)->latest('attempt_number')->first();if($last&&$last->status==='in_progress'){if(now()->lt(Carbon::parse($last->deadline)))return $last->id;ExamAttempts::finish($last->id,$r->user()->id);}
  $num=($last->attempt_number??0)+1;abort_if($num>$e->max_attempts,403,'Intentos agotados.');$pool=json_decode($e->pool,true);$items=[];foreach(json_decode($e->distribution,true) as $level=>$count){$group=array_values(array_filter($pool,fn($p)=>$p['difficulty']===$level));shuffle($group);$items=array_merge($items,array_slice($group,0,$count));}shuffle($items);
  foreach($items as &$item){$opts=ExamScoring::publicOptions($item['type'],$item['schema']);$item['map']=[];$item['options']=[];foreach($opts as $o){$token=bin2hex(random_bytes(12));$item['map'][$token]=$o['id'];$item['options'][]=['token'=>$token,'label'=>$o['label']];}}unset($item);
  $deadline=now()->addMinutes($e->minutes);if($deadline->gt(Carbon::parse($e->due_at)))$deadline=Carbon::parse($e->due_at);
  return DB::table('lab_exam_attempts')->insertGetId(['lab_exam_id'=>$exam,'student_id'=>$r->user()->id,'attempt_number'=>$num,'status'=>'in_progress','deadline'=>$deadline,'snapshot'=>json_encode($items,JSON_THROW_ON_ERROR),'max_points'=>array_sum(array_column($items,'points')),'created_at'=>now(),'updated_at'=>now()]);});return redirect()->route('student.exams.show',$id);}
 private function own(Request $r,int $id){$a=DB::table('lab_exam_attempts')->where('id',$id)->where('student_id',$r->user()->id)->whereIn('lab_exam_id',$this->accessible($r)->select('e.id'))->first();abort_unless($a,404);return $a;}
 public function show(Request $r,int $attempt){
  $a=$this->own($r,$attempt);
  $a=ExamAttempts::finish($a->id,$r->user()->id);
  $items=[];
  if($a->status==='in_progress')foreach(json_decode($a->snapshot,true) as $p){$items[]=['prompt'=>$p['prompt'],'type'=>$p['type'],'points'=>$p['points'],'options'=>$p['options'],'left'=>$p['type']==='matching'?array_column($p['schema']['pairs'],'left'):[]];}
  $draft=$a->draft_answers?json_decode($a->draft_answers,true):[];
  return response()->view('exams.take',compact('a','items','draft'))->header('Cache-Control','no-store');
 }
 public function save(Request $r,int $attempt){
  $a=$this->own($r,$attempt);
  $data=$r->validate(['answer'=>'nullable|array|max:30','revision'=>'required|integer|min:0']);
  return response()->json(ExamAttempts::save($a->id,$r->user()->id,$data['revision'],$data['answer']??[]))->header('Cache-Control','no-store');
 }
 public function submit(Request $r,int $attempt){
  $a=$this->own($r,$attempt);
  $data=$r->validate(['answer'=>'nullable|array|max:30']);
  ExamAttempts::finish($a->id,$r->user()->id,$data['answer']??[]);
  $url=route('student.exams.show',$attempt);
  return $r->expectsJson()?response()->json(['redirect'=>$url]):redirect($url);
 }
 public function results(Request $r,int $exam){$e=DB::table('lab_exams as e')->join('classrooms as c','c.id','=','e.classroom_id')->where('e.id',$exam)->where('e.teacher_id',$r->user()->id)->where('c.teacher_id',$r->user()->id)->select('e.id','e.title')->first();abort_unless($e,404);$attempts=DB::table('lab_exam_attempts as a')->join('users as u','u.id','=','a.student_id')->where('a.lab_exam_id',$exam)->select('a.id','u.name','a.attempt_number','a.status','a.auto_points','a.max_points','a.submitted_at')->paginate(30);return view('exams.results',compact('e','attempts'));}
}
