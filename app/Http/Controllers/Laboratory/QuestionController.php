<?php
namespace App\Http\Controllers\Laboratory;
use App\Http\Controllers\Controller;
use App\Services\Neurolab\QuestionSchema;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class QuestionController extends Controller
{
    private function labs(): array { return array_filter(config('neurolab_labs.labs',[]),fn($l)=>!empty($l['published'])); }
    private function owned(Request $r,int $id) { $q=DB::table('lab_questions')->where('teacher_id',$r->user()->id)->where('id',$id)->first(); abort_unless($q,404);return $q; }
    public function index(Request $r) {
        $labs=$this->labs();$types=QuestionSchema::TYPES;
        $filters=$r->validate(['lab'=>'nullable|string|max:100','type'=>'nullable|string|max:50']);
        $query=DB::table('lab_questions')->where('teacher_id',$r->user()->id);
        if(array_key_exists($filters['lab'] ?? '',$labs))$query->where('lab_slug',$filters['lab']);
        if(array_key_exists($filters['type'] ?? '',$types))$query->where('type',$filters['type']);
        $questions=$query->orderByDesc('id')->paginate(20)->withQueryString();
        return view('questions.index',compact('labs','types','questions'));
    }
    public function edit(Request $r,int $question) { $item=$this->owned($r,$question);$labs=$this->labs();$types=QuestionSchema::TYPES;return view('questions.edit',compact('item','labs','types')); }
    private function data(Request $r): array {
        $d=$r->validate(['lab_slug'=>['required',Rule::in(array_keys($this->labs()))],'type'=>['required',Rule::in(array_keys(QuestionSchema::TYPES))],'prompt'=>'required|string|max:5000','difficulty'=>['required',Rule::in(['basic','medium','advanced'])],'points'=>'required|integer|min:1|max:100','feedback'=>'nullable|string|max:5000','answer_schema'=>'required|string|max:24000']);
        try { $raw=json_decode($d['answer_schema'],true,32,JSON_THROW_ON_ERROR);if(!is_array($raw))throw new \InvalidArgumentException();$d['answer_schema']=json_encode(QuestionSchema::normalize($d['type'],$raw),JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR); }
        catch(\JsonException|\InvalidArgumentException $e){throw ValidationException::withMessages(['answer_schema'=>'Revise el formato JSON y las respuestas exigidas por el tipo seleccionado.']);}
        return $d;
    }
    public function store(Request $r) { DB::table('lab_questions')->insert($this->data($r)+['teacher_id'=>$r->user()->id,'status'=>'active','created_at'=>now(),'updated_at'=>now()]);return redirect()->route('teacher.questions.index')->with('success','Pregunta registrada.'); }
    public function update(Request $r,int $question) { $this->owned($r,$question); DB::table('lab_questions')->where('teacher_id',$r->user()->id)->where('id',$question)->update($this->data($r)+['updated_at'=>now()]);return redirect()->route('teacher.questions.index')->with('success','Pregunta actualizada.'); }
    public function archive(Request $r,int $question) { $this->owned($r,$question); DB::table('lab_questions')->where('teacher_id',$r->user()->id)->where('id',$question)->update(['status'=>'archived','updated_at'=>now()]);return back()->with('success','Pregunta archivada.'); }
}
