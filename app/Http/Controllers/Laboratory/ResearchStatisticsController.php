<?php
namespace App\Http\Controllers\Laboratory;
use App\Http\Controllers\Controller;
use App\Services\Neurolab\ResearchStatistics as S;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ResearchStatisticsController extends Controller
{
    public function index(Request $r)
    {
        $items=DB::table('research_protocols')->where('teacher_id',$r->user()->id)->whereIn('status',['active','closed'])->orderByDesc('id')->paginate(20);
        return view('research_stats.index',compact('items'));
    }
    // Lectura coherente dentro de una transaccion. No se incluyen retirados.
    private function dataset(Request $r,int $id): array
    {
        return DB::transaction(function()use($r,$id){
            $p=DB::table('research_protocols')->where('id',$id)->where('teacher_id',$r->user()->id)->whereIn('status',['active','closed'])->first();abort_unless($p,404);
            $groups=DB::table('research_groups')->where('protocol_id',$id)->orderBy('id')->get();
            $people=DB::table('research_participants')->where('protocol_id',$id)->whereNull('withdrawn_at')->orderBy('id')->get();
            $withdrawn=DB::table('research_participants')->where('protocol_id',$id)->whereNotNull('withdrawn_at')->count();
            $measure=DB::table('research_measurements')->whereIn('participant_id',$people->pluck('id'))->get()->groupBy('participant_id');
            $rows=[];
            foreach($people as $person){
                $m=$measure->get($person->id,collect())->keyBy('phase');
                $pre=$m->get('pre');$post=$m->get('post');$single=$m->get('single');
                $rows[]=['code'=>$person->code,'group_id'=>$person->group_id,'pre'=>$pre?(float)$pre->value:null,'post'=>$post?(float)$post->value:null,'x'=>$single?(float)$single->value:null,'y'=>$single && $single->value_b!==null?(float)$single->value_b:null];
            }
            return [$p,$groups,$rows,$withdrawn];
        });
    }
    public function show(Request $r,int $id)
    {
        [$p,$groups,$rows,$withdrawn]=$this->dataset($r,$id);$cor=$p->design==='correlational';$summaries=[];$changes=[];$complete=0;
        foreach($groups as $g){
            $members=array_values(array_filter($rows,fn($row)=>(int)$row['group_id']===(int)$g->id));
            $pairs=array_values(array_filter($members,fn($row)=>$cor?($row['x']!==null&&$row['y']!==null):($row['pre']!==null&&$row['post']!==null)));
            $a=array_column($pairs,$cor?'x':'pre');$b=array_column($pairs,$cor?'y':'post');$complete+=count($pairs);
            $delta=[];if(!$cor)foreach($a as $i=>$v)$delta[]=$b[$i]-$v;
            $changes[$g->id]=$delta;
            $summaries[]=['name'=>$g->name,'total'=>count($members),'a'=>S::describe($a),'b'=>S::describe($b),'delta'=>S::describe($delta),'test'=>$cor?S::correlation($a,$b):S::paired($a,$b)];
        }
        $between=null;
        if(in_array($p->design,['experimental','quasiexperimental'],true)&&count($groups)===2){$between=S::welch($changes[$groups[0]->id],$changes[$groups[1]->id]);}
        $overall=null;if($cor){$pairs=array_values(array_filter($rows,fn($row)=>$row['x']!==null&&$row['y']!==null));$overall=S::correlation(array_column($pairs,'x'),array_column($pairs,'y'));}
        return response()->view('research_stats.show',compact('p','groups','summaries','withdrawn','rows','complete','cor','between','overall'))->header('Cache-Control','private, no-store');
    }
    public function export(Request $r,int $id)
    {
        [$p,$groups,$rows]=$this->dataset($r,$id);$cor=$p->design==='correlational';
        // Solo codigos y columnas numericas; sin campos libres que puedan ejecutar formulas.
        return response()->streamDownload(function()use($rows,$cor){
            $out=fopen('php://output','w');fputcsv($out,$cor?['participant_code','group_id','value','value_b']:['participant_code','group_id','pre','post'],';','"','');
            foreach($rows as $row)fputcsv($out,[$row['code'],$row['group_id'],$row[$cor?'x':'pre'],$row[$cor?'y':'post']],';','"','');fclose($out);
        },'protocolo-'.$id.'-mediciones.csv',['Content-Type'=>'text/csv; charset=UTF-8','Cache-Control'=>'private, no-store']);
    }
}
