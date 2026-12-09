<?php
namespace App\Http\Controllers\Laboratory;
use App\Http\Controllers\Controller;
use App\Services\Neurolab\ResearchRules;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
class ResearchController extends Controller {
    // La propiedad se verifica en cada operacion, no solo en el menu.
    private function owned(Request $r, int $id) {
        $p=DB::table('research_protocols')->where('id',$id)->where('teacher_id',$r->user()->id)->first();
        abort_unless($p,404); return $p;
    }
    // Adquirir el bloqueo de escritura antes de comprobar el estado en SQLite.
    private function locked(Request $r,int $id) {
        DB::table('research_protocols')->where('id',$id)->where('teacher_id',$r->user()->id)->update(['updated_at'=>now()]);
        return $this->owned($r,$id);
    }
    private function backTo(int $id,string $message) { return redirect()->route('teacher.research.show',$id)->with('success',$message); }
    public function index(Request $r) {
        $items=DB::table('research_protocols')->where('teacher_id',$r->user()->id)->latest('id')->paginate(20);
        $designs=ResearchRules::DESIGNS; return view('research.index',compact('items','designs'));
    }
    public function store(Request $r) {
        $data=$r->validate(['title'=>'required|string|max:180','design'=>['required',Rule::in(array_keys(ResearchRules::DESIGNS))],'objective'=>'required|string|max:3000','outcome'=>'required|string|max:150','unit'=>'required|string|max:40','procedure'=>'required|string|max:5000','outcome_b'=>'nullable|required_if:design,correlational|string|max:150','unit_b'=>'nullable|required_if:design,correlational|string|max:40']);
        if($data['design']!=='correlational'){ $data['outcome_b']=null; $data['unit_b']=null; }
        $id=DB::table('research_protocols')->insertGetId($data+['teacher_id'=>$r->user()->id,'status'=>'draft','created_at'=>now(),'updated_at'=>now()]);
        return $this->backTo($id,'Protocolo creado.');
    }
    public function show(Request $r,int $id) {
        $p=$this->owned($r,$id); $groups=DB::table('research_groups')->where('protocol_id',$id)->orderBy('id')->get();
        $participants=DB::table('research_participants as p')->join('research_groups as g','g.id','=','p.group_id')->where('p.protocol_id',$id)->select('p.*','g.name as group_name')->orderBy('p.id')->paginate(25);
        $measurements=DB::table('research_measurements')->whereIn('participant_id',$participants->getCollection()->pluck('id'))->orderBy('id')->get()->groupBy('participant_id');
        $phases=ResearchRules::phases($p->design); return view('research.show',compact('p','groups','participants','measurements','phases'));
    }
    public function group(Request $r,int $id) {
        $d=$r->validate(['name'=>'required|string|max:80']);
        DB::transaction(function()use($r,$id,$d){$p=$this->locked($r,$id); abort_unless($p->status==='draft',409); $q=DB::table('research_groups')->where('protocol_id',$id); abort_if($q->count()>=12,422,'Maximo 12 grupos.'); abort_if((clone $q)->where('name',$d['name'])->exists(),422,'Grupo repetido.'); DB::table('research_groups')->insert($d+['protocol_id'=>$id,'created_at'=>now(),'updated_at'=>now()]);});
        return $this->backTo($id,'Grupo registrado.');
    }
    public function activate(Request $r,int $id) {
        $d=$r->validate(['ethics_reference'=>'required|string|max:180','consent_version'=>'required|string|max:60','ethics_confirm'=>'accepted','adults_only'=>'accepted']);
        DB::transaction(function()use($r,$id,$d){$p=$this->locked($r,$id); abort_unless($p->status==='draft',409); abort_if(DB::table('research_groups')->where('protocol_id',$id)->count()<ResearchRules::minimumGroups($p->design),422,'Grupos insuficientes.'); DB::table('research_protocols')->where('id',$id)->update(['ethics_reference'=>$d['ethics_reference'],'consent_version'=>$d['consent_version'],'status'=>'active','activated_at'=>now(),'updated_at'=>now()]);});
        return $this->backTo($id,'Protocolo activado. La declaracion no sustituye la aprobacion etica.');
    }
    public function participant(Request $r,int $id) {
        $d=$r->validate(['group_id'=>'required|integer','consent_date'=>'required|date_format:Y-m-d|before_or_equal:today','consent_confirm'=>'accepted','adult_confirm'=>'accepted']);
        DB::transaction(function()use($r,$id,$d){$p=$this->locked($r,$id); abort_unless($p->status==='active',409); abort_unless(DB::table('research_groups')->where('protocol_id',$id)->where('id',$d['group_id'])->exists(),422); abort_if(DB::table('research_participants')->where('protocol_id',$id)->count()>=1000,422,'Maximo 1000 participantes.'); DB::table('research_participants')->insert(['protocol_id'=>$id,'group_id'=>$d['group_id'],'code'=>ResearchRules::participantCode(),'consent_date'=>$d['consent_date'],'consent_version'=>$p->consent_version,'created_at'=>now(),'updated_at'=>now()]);});
        return $this->backTo($id,'Participante registrado.');
    }
    public function measure(Request $r,int $id,int $participant) {
        $d=$r->validate(['phase'=>'required|string','value'=>'required|numeric|between:-1000000000,1000000000','observed_on'=>'required|date_format:Y-m-d|before_or_equal:today','value_b'=>'nullable|numeric|between:-1000000000,1000000000']);
        DB::transaction(function()use($r,$id,$participant,$d){$p=$this->locked($r,$id); abort_unless($p->status==='active',409); $person=DB::table('research_participants')->where('protocol_id',$id)->where('id',$participant)->first(); abort_unless($person,404); abort_if($person->withdrawn_at,409); abort_if($p->design==='correlational' && !isset($d['value_b']),422,'Se requiere la segunda variable.'); if($p->design!=='correlational') $d['value_b']=null; abort_unless(in_array($d['phase'],ResearchRules::phases($p->design),true),422); abort_if($d['observed_on']<$person->consent_date || $d['observed_on']<substr($p->activated_at,0,10),422,'Fecha anterior al consentimiento o activacion.'); $q=DB::table('research_measurements')->where('participant_id',$participant); abort_if((clone $q)->where('phase',$d['phase'])->exists(),409,'Fase ya registrada.'); if($d['phase']==='post'){ $pre=(clone $q)->where('phase','pre')->first(); abort_unless($pre && $pre->observed_on<=$d['observed_on'],422,'Registre primero el pretest.'); } DB::table('research_measurements')->insert($d+['participant_id'=>$participant,'recorded_by'=>$r->user()->id,'created_at'=>now(),'updated_at'=>now()]);});
        return $this->backTo($id,'Medicion registrada.');
    }
    public function withdraw(Request $r,int $id,int $participant) {
        $r->validate(['confirm'=>'accepted']);
        DB::transaction(function()use($r,$id,$participant){$this->locked($r,$id); $q=DB::table('research_participants')->where('protocol_id',$id)->where('id',$participant); abort_unless((clone $q)->exists(),404); $q->whereNull('withdrawn_at')->update(['withdrawn_at'=>now(),'updated_at'=>now()]);});
        return $this->backTo($id,'Retiro registrado. Excluir de analisis posteriores.');
    }
    public function close(Request $r,int $id) {
        $r->validate(['confirm'=>'accepted']); DB::transaction(function()use($r,$id){$p=$this->locked($r,$id); abort_unless($p->status==='active',409); DB::table('research_protocols')->where('id',$id)->update(['status'=>'closed','closed_at'=>now(),'updated_at'=>now()]);});
        return $this->backTo($id,'Protocolo cerrado.');
    }
}
