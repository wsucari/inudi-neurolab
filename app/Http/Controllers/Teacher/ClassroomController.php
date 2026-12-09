<?php
namespace App\Http\Controllers\Teacher;
use App\Http\Controllers\Controller;
use App\Models\{AcademicProgram, AcademicPeriod, Classroom};
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
class ClassroomController extends Controller {
    private function programs(Request $request) {
        return AcademicProgram::with('faculty.institution')->whereHas('faculty.institution',
            fn($q)=>$q->where('name', $request->user()->institution));
    }
    public function index(Request $request) {
        $classrooms = Classroom::with(['program.faculty','period'])->where('teacher_id',$request->user()->id)->latest()->paginate(20);
        $programs = $this->programs($request)->orderBy('name')->get();
        $periods = AcademicPeriod::orderByDesc('name')->get();
        return view('teacher.classrooms.index', compact('classrooms','programs','periods'));
    }
    public function store(Request $request) {
        $data = $request->validate([
            'academic_program_id'=>'required|integer',
            'academic_period_id'=>'required|integer|exists:academic_periods,id',
            'name'=>['required','string','max:150',Rule::unique('classrooms','name')->where(fn($q)=>$q
                ->where('teacher_id',$request->user()->id)->where('academic_program_id',$request->input('academic_program_id'))
                ->where('academic_period_id',$request->input('academic_period_id'))->where('section',$request->input('section')))],
            'section'=>'required|string|max:40',
        ]);
        abort_unless($this->programs($request)->whereKey($data['academic_program_id'])->exists(),403);
        Classroom::create($data + ['teacher_id'=>$request->user()->id]);
        return back()->with('success','Aula creada correctamente.');
    }
}
