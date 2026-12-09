<?php
namespace App\Http\Controllers;
use App\Models\{Classroom,User};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{DB,Hash,Validator};
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use App\Services\Imports\SafeXlsx;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx as Writer;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
class StudentImportController extends Controller {
 private const HEADERS = ['DNI / ID','Apellidos','Nombres','Correo electrónico'];
 public function index(Request $r) {
  $admin = $r->user()->role === 'admin';
  $classes = $admin ? collect() : Classroom::where('teacher_id',$r->user()->id)->where('active',true)->get();
  $q = DB::table('student_imports')->join('classrooms','classrooms.id','=','student_imports.classroom_id')->select('student_imports.*','classrooms.name as classroom_name');
  if (!$admin) $q->where('student_imports.teacher_id',$r->user()->id);
  else $q->where('student_imports.status','!=','draft');
  return view('imports.index',['admin'=>$admin,'classes'=>$classes,'imports'=>$q->orderByDesc('student_imports.id')->paginate(15)]);
 }
 public function template() {
  $s = new Spreadsheet(); $sheet = $s->getActiveSheet(); $sheet->fromArray(self::HEADERS,null,'A1');
  $sheet->getStyle('A1:D1')->getFont()->setBold(true);
  $sheet->getStyle('A2:A501')->getNumberFormat()->setFormatCode('@');
  foreach (['A','B','C','D'] as $c) $sheet->getColumnDimension($c)->setWidth(28);
  $sheet->freezePane('A2');
  return response()->streamDownload(function() use ($s) { (new Writer($s))->save('php://output'); $s->disconnectWorksheets(); },'plantilla-estudiantes.xlsx',['Content-Type'=>'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet']);
 }
 private function fail(string $msg): never { throw ValidationException::withMessages(['file'=>$msg]); }
 public function upload(Request $r) {
  $r->validate(['classroom_id'=>'required|integer','file'=>'required|file|mimes:xlsx|extensions:xlsx|max:2048']);
  $class = Classroom::where('teacher_id',$r->user()->id)->where('active',true)->findOrFail($r->classroom_id);
  $file = $r->file('file')->getRealPath();
  try { $s=SafeXlsx::load($file,501,4); $sheet=$s->getSheet(0); }
  catch (\InvalidArgumentException $e) { $this->fail($e->getMessage()); }
  $rows=[]; $docs=[]; $emails=[];
  try {
   $headers=[]; foreach(['A','B','C','D'] as $c) $headers[]=trim((string)SafeXlsx::value($sheet->getCell($c.'1')));
   if($headers!==self::HEADERS) $this->fail('Los encabezados deben coincidir con la plantilla.');
   for($i=2;$i<=$sheet->getHighestDataRow();$i++) {
    $v=[]; foreach(['A','B','C','D'] as $c){$cell=$sheet->getCell($c.$i); if($cell->getDataType()===DataType::TYPE_FORMULA) $this->fail("Fila $i: no se permiten fórmulas."); $v[]=trim((string)SafeXlsx::value($cell));}
    if(implode('',$v)==='') continue;
    if($sheet->getCell('A'.$i)->getDataType()===DataType::TYPE_NUMERIC) $this->fail("Fila $i: el documento debe ser texto para preservar ceros.");
    $row=['document_number'=>$v[0],'last_names'=>$v[1],'first_names'=>$v[2],'email'=>strtolower($v[3])];
    $row=$this->validateRow($row,$i);
    $doc=strtolower($row['document_number']); $mail=$row['email'];
    if(isset($docs[$doc])||isset($emails[$mail])) $this->fail("Fila $i: documento o correo duplicado.");
    $docs[$doc]=true; $emails[$mail]=true; $this->existing($row,$i); $rows[]=$row;
   }
  } finally { $s->disconnectWorksheets(); }
  if(!$rows) $this->fail('La plantilla no contiene estudiantes.');
  $id=DB::table('student_imports')->insertGetId(['classroom_id'=>$class->id,'teacher_id'=>$r->user()->id,'rows'=>json_encode($rows,JSON_THROW_ON_ERROR),'status'=>'draft','created_at'=>now(),'updated_at'=>now()]);
  return redirect()->route('teacher.imports.show',$id);
 }
 private function validateRow(array $row,int $number): array {
  if(array_diff(array_keys($row),['document_number','last_names','first_names','email'])) $this->fail("Registro $number: campos no permitidos.");
  foreach(['document_number','last_names','first_names','email'] as $field) if(isset($row[$field])&&is_string($row[$field])) $row[$field]=trim($row[$field]);
  if(isset($row['email'])&&is_string($row['email'])) $row['email']=mb_strtolower($row['email']);
  $validator=Validator::make($row,[
   'document_number'=>['bail','required','string','max:50','regex:/^[a-zA-Z0-9-]+$/D'],
   'last_names'=>['bail','required','string','max:150','regex:/^(?![=+@-])[^<>\x00-\x1F\x7F]+$/uD'],
   'first_names'=>['bail','required','string','max:150','regex:/^(?![=+@-])[^<>\x00-\x1F\x7F]+$/uD'],
   'email'=>['bail','required','email','max:255'],
  ]);
  if($validator->fails()) $this->fail("Registro $number: ".$validator->errors()->first());
  if(mb_strlen($row['first_names'].' '.$row['last_names'])>255) $this->fail("Registro $number: el nombre completo supera los 255 caracteres.");
  return $validator->validated();
 }
 private function existing(array $row,int $i): ?User {
  $doc=User::whereRaw('LOWER(document_number) = ?', [strtolower($row['document_number'])])->get();
  $mail=User::whereRaw('LOWER(email) = ?',[$row['email']])->get();
  if($doc->isEmpty() && $mail->isEmpty()) return null;
  if($doc->count()!==1 || $mail->count()!==1 || $doc->first()->id!==$mail->first()->id || $doc->first()->role!=='student') $this->fail("Registro $i: conflicto de identidad o cuenta no estudiantil.");
  return $doc->first();
 }
 private function batch(Request $r,int $id) {
  $q=DB::table('student_imports')->where('id',$id);
  if($r->user()->role==='teacher') $q->where('teacher_id',$r->user()->id);
  else $q->where('status','!=','draft');
  $b=$q->first(); abort_unless($b,404); return $b;
 }
 public function show(Request $r,int $id) { $b=$this->batch($r,$id); return view('imports.show',['batch'=>$b,'rows'=>json_decode($b->rows,true,512,JSON_THROW_ON_ERROR),'admin'=>$r->user()->role==='admin']); }
 public function submit(Request $r,int $id) {
  $b=$this->batch($r,$id); abort_unless(Classroom::whereKey($b->classroom_id)->where('teacher_id',$r->user()->id)->where('active',true)->exists(),403);
  abort_unless(DB::table('student_imports')->where('id',$id)->where('status','draft')->update(['status'=>'pending','updated_at'=>now()])===1,409);
  return back()->with('success','Solicitud enviada.');
 }
 public function review(Request $r,int $id) {
  $r->validate(['decision'=>'required|in:approved,rejected']);
  DB::transaction(function() use($r,$id){
   $b=$this->batch($r,$id);
   abort_unless(DB::table('student_imports')->where('id',$id)->where('status','pending')->update(['status'=>$r->decision,'reviewed_by'=>$r->user()->id,'reviewed_at'=>now(),'updated_at'=>now()])===1,409);
   if($r->decision==='rejected') return;
   $class=Classroom::whereKey($b->classroom_id)->where('teacher_id',$b->teacher_id)->where('active',true)->firstOrFail();
   $institution=DB::table('academic_programs')->join('faculties','faculties.id','=','academic_programs.faculty_id')->join('institutions','institutions.id','=','faculties.institution_id')->where('academic_programs.id',$class->academic_program_id)->value('institutions.name');
   foreach(json_decode($b->rows,true,512,JSON_THROW_ON_ERROR) as $i=>$row){
    $row=$this->validateRow($row,$i+1);
    $u=$this->existing($row,$i+1);
    if(!$u){ $u=new User(); $u->document_number=$row['document_number']; $u->first_names=$row['first_names']; $u->last_names=$row['last_names']; $u->email=$row['email'];
     $u->name=$row['first_names'].' '.$row['last_names']; $u->document_type='ID'; $u->role='student'; $u->status='pending'; $u->institution=$institution; $u->institution_id=$class->program->faculty->institution_id; $u->password=Hash::make(Str::random(48)); $u->approved_by=$r->user()->id; $u->approved_at=now(); $u->save(); }
    DB::table('enrollments')->insertOrIgnore(['classroom_id'=>$class->id,'student_id'=>$u->id,'created_at'=>now(),'updated_at'=>now()]);
   }
  });
  return back()->with('success','Solicitud procesada. Las cuentas nuevas esperan activación.');
 }
}
