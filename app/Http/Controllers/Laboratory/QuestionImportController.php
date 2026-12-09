<?php
namespace App\Http\Controllers\Laboratory;
use App\Http\Controllers\Controller;
use App\Services\Neurolab\QuestionImport;
use App\Services\Neurolab\QuestionSchema;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Reader\Xlsx;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx as Writer;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
class QuestionImportController extends Controller
{
    private function labs(): array {return array_filter(config('neurolab_labs.labs',[]),fn($l)=>!empty($l['published']));}
    public function index(Request $r) {return view('questions.import', ['labs'=>$this->labs(),'types'=>QuestionSchema::TYPES,'batch'=>$r->session()->get('question_import')]);}
    public function template() {
        $s=new Spreadsheet();$sheet=$s->getActiveSheet();$sheet->setTitle('Preguntas');$sheet->fromArray(QuestionImport::HEADERS,null,'A1');
        $sheet->getStyle('A1:G1')->getFont()->setBold(true);$sheet->freezePane('A2');
        foreach(['A'=>24,'B'=>18,'C'=>65,'D'=>16,'E'=>12,'F'=>55,'G'=>75] as $col=>$width)$sheet->getColumnDimension($col)->setWidth($width);
        $guide=$s->createSheet();$guide->setTitle('Guia');$guide->fromArray([['Campo','Indicacion'],['lab_slug',implode(', ',array_keys($this->labs()))],['type',implode(', ',array_keys(QuestionSchema::TYPES))],['difficulty','basic, medium, advanced'],['points','Entero 1 a 100'],['single / multiple / anatomy','{"options":["A","B"],"correct":[0]}'],['boolean','{"correct":true}'],['fill','{"accepted":["hipocampo"]}'],['ordering','{"order":["Primero","Segundo"]}'],['matching','{"pairs":[{"left":"A","right":"1"},{"left":"B","right":"2"}]}'],['open','{"rubric":"Criterios de evaluacion"}']],null,'A1');$guide->getColumnDimension('A')->setWidth(30);$guide->getColumnDimension('B')->setWidth(100);$s->setActiveSheetIndex(0);
        return response()->streamDownload(function()use($s){(new Writer($s))->save('php://output');$s->disconnectWorksheets();},'plantilla-preguntas.xlsx',['Content-Type'=>'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet']);
    }
    public function preview(Request $r) {
        $r->session()->forget('question_import');$r->validate(['file'=>'required|file|mimes:xlsx|max:2048']);$path=$r->file('file')->getRealPath();
        // Limites antes de descomprimir el libro.
        $zip=new \ZipArchive();if($zip->open($path)!==true)return back()->with('error','Archivo XLSX invalido.');$size=0;for($i=0;$i<$zip->numFiles;$i++){$size+=$zip->statIndex($i)['size'];} $entries=$zip->numFiles;$zip->close();if($size>20000000||$entries>500)return back()->with('error','Libro demasiado grande.');
        $reader=new Xlsx();$reader->setReadDataOnly(true);$reader->setLoadSheetsOnly('Preguntas');
        try{$info=$reader->listWorksheetInfo($path);$meta=collect($info)->firstWhere('worksheetName','Preguntas');if(!$meta||$meta['totalRows']>201||$meta['totalColumns']>7)throw new \RuntimeException();$book=$reader->load($path);$sheet=$book->getSheetByName('Preguntas');if(!$sheet)throw new \RuntimeException();}catch(\Throwable $e){return back()->with('error','No se pudo leer la hoja Preguntas (maximo 200 filas y 7 columnas).');}
        $rows=[];$errors=[];$seen=[];$labs=array_keys($this->labs());
        $existing=DB::table('lab_questions')->where('teacher_id',$r->user()->id)->select('lab_slug','type','prompt')->get();foreach($existing as $q)$seen[QuestionImport::key((array)$q)]=true;
        try{for($i=1;$i<=$meta['totalRows'];$i++){$cells=[];$formula=false;foreach(range('A','G') as $col){$c=$sheet->getCell($col.$i);$formula=$formula||$c->getDataType()===DataType::TYPE_FORMULA;$cells[]=$c->getValue();}if($i===1){if($formula||$cells!==QuestionImport::HEADERS)throw new \RuntimeException();continue;}if(count(array_filter($cells,fn($v)=>$v!==null&&trim((string)$v)!==''))===0)continue;
            try{if($formula)throw new \InvalidArgumentException('No se permiten formulas.');$d=QuestionImport::row($cells,$labs);$key=QuestionImport::key($d);if(isset($seen[$key]))throw new \InvalidArgumentException('Pregunta duplicada.');$seen[$key]=true;$rows[]=$d;}catch(\InvalidArgumentException|\JsonException $e){$errors[]=['row'=>$i,'message'=>$e->getMessage()];}}
        }catch(\Throwable $e){return back()->with('error','Encabezados incorrectos o libro no valido.');}finally{$book->disconnectWorksheets();}
        $r->session()->put('question_import',['owner'=>$r->user()->id,'token'=>bin2hex(random_bytes(16)),'expires'=>time()+900,'rows'=>$rows,'errors'=>$errors]);return redirect()->route('teacher.question-import.index');
    }
    public function confirm(Request $r){$b=$r->session()->get('question_import');abort_unless($b&&$b['owner']===$r->user()->id&&$b['expires']>=time()&&is_string($r->input('token'))&&hash_equals($b['token'],$r->input('token')),403);if($b['errors']||!$b['rows'])return back()->with('error','Corrija las filas antes de confirmar.');
        try{DB::transaction(function()use($r,$b){$seen=[];foreach(DB::table('lab_questions')->where('teacher_id',$r->user()->id)->select('lab_slug','type','prompt')->get() as $q)$seen[QuestionImport::key((array)$q)]=true;foreach($b['rows'] as $d){$d=QuestionImport::row(array_map(fn($k)=>$d[$k],QuestionImport::HEADERS),array_keys($this->labs()));$key=QuestionImport::key($d);if(isset($seen[$key]))throw new \InvalidArgumentException('Duplicado detectado.');$seen[$key]=true;DB::table('lab_questions')->insert($d+['teacher_id'=>$r->user()->id,'status'=>'active','created_at'=>now(),'updated_at'=>now()]);}});}catch(\InvalidArgumentException|\JsonException $e){return back()->with('error','El banco cambio; vuelva a importar el archivo.');}
        $r->session()->forget('question_import');return redirect()->route('teacher.questions.index')->with('success',count($b['rows']).' preguntas importadas.');}
}
