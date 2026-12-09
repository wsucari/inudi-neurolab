<?php
namespace App\Http\Controllers\Laboratory;
use App\Http\Controllers\Controller;
use App\Models\LabAssignment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
class AttemptController extends Controller {
    // La matrícula y el aula activa se comprueban en cada acceso estudiantil.
    private function assignment(Request $r, int $id): LabAssignment {
        return LabAssignment::with('classroom')->whereHas('classroom', fn($q)=>$q->where('active',true)->whereIn('id',DB::table('enrollments')->select('classroom_id')->where('student_id',$r->user()->id)))->findOrFail($id);
    }
    private function available(LabAssignment $a): void {
        abort_unless($a->availability()==='disponible',403,'Asignación fuera de disponibilidad.');
    }
    private function own(Request $r,int $id) {
        $row=DB::table('lab_attempts')->where('student_id',$r->user()->id)->where('id',$id)->first();
        abort_unless($row,404);
        return $row;
    }
    // Una escritura inicial serializa las operaciones en SQLite; no cambia el contenido.
    private function lockAssignment(int $id): void {
        DB::table('lab_assignments')->where('id',$id)->update(['id'=>DB::raw('id')]);
    }
    public function start(Request $r,int $assignment) {
        $id=DB::transaction(function() use($r,$assignment) {
            $this->lockAssignment($assignment);
            $a=$this->assignment($r,$assignment); $this->available($a);
            $q=DB::table('lab_attempts')->where('lab_assignment_id',$a->id)->where('student_id',$r->user()->id);
            $open=(clone $q)->where('status','started')->first();
            if($open) return $open->id;
            $n=(int)(clone $q)->max('attempt_number')+1;
            if($n>$a->max_attempts) throw ValidationException::withMessages(['attempt'=>'Ha alcanzado el límite de intentos.']);
            return DB::table('lab_attempts')->insertGetId(['lab_assignment_id'=>$a->id,'student_id'=>$r->user()->id,'attempt_number'=>$n,'status'=>'started','started_at'=>now(),'created_at'=>now(),'updated_at'=>now()]);
        },3);
        return redirect()->route('student.attempts.show',$id);
    }
    public function index(Request $r) {
        $attempts=DB::table('lab_attempts as t')->join('lab_assignments as a','a.id','=','t.lab_assignment_id')->where('t.student_id',$r->user()->id)->select('t.id','t.attempt_number','t.status','t.started_at','t.submitted_at','a.title')->latest('t.id')->paginate(20);
        return view('attempts.index',compact('attempts'));
    }
    public function show(Request $r,int $attempt) {
        $row=$this->own($r,$attempt);
        $assignment=$this->assignment($r,$row->lab_assignment_id);
        return view('attempts.show',compact('row','assignment'));
    }
    public function submit(Request $r,int $attempt) {
        $data=$r->validate(['report'=>'required|string|max:6000','csv'=>'nullable|string|max:200000']);
        // Evidencia declarada: no ejecutar ni interpretar fórmulas del archivo.
        $original=$this->own($r,$attempt);
        DB::transaction(function() use($r,$attempt,$data,$original) {
            $this->lockAssignment($original->lab_assignment_id);
            $row=$this->own($r,$attempt);
            $a=$this->assignment($r,$row->lab_assignment_id); $this->available($a);
            $updated=DB::table('lab_attempts')->where('id',$row->id)->where('student_id',$r->user()->id)->where('status','started')->update(['status'=>'submitted','report'=>$data['report'],'csv_evidence'=>$data['csv']??null,'submitted_at'=>now(),'updated_at'=>now()]);
            abort_unless($updated===1,409,'El intento ya fue entregado.');
        },3);
        return redirect()->route('student.attempts.show',$attempt)->with('success','Entrega registrada.');
    }
    private function teacherQuery(Request $r) {
        return DB::table('lab_attempts as t')->join('lab_assignments as a','a.id','=','t.lab_assignment_id')->join('classrooms as c','c.id','=','a.classroom_id')->join('users as u','u.id','=','t.student_id')->where('c.teacher_id',$r->user()->id);
    }
    public function teacherIndex(Request $r) {
        $attempts=$this->teacherQuery($r)->select('t.id','t.attempt_number','t.status','t.started_at','t.submitted_at','a.title','c.name as classroom','u.name as student')->latest('t.id')->paginate(20);
        return view('attempts.teacher',compact('attempts'));
    }
    public function teacherShow(Request $r,int $attempt) {
        $row=$this->teacherQuery($r)->where('t.id',$attempt)->select('t.*','a.title','c.name as classroom','u.name as student')->first();
        abort_unless($row,404);
        return view('attempts.detail',compact('row'));
    }
}
