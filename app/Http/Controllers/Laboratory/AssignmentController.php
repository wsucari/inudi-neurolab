<?php
namespace App\Http\Controllers\Laboratory;

use App\Http\Controllers\Controller;
use App\Models\Classroom;
use App\Models\LabAssignment;
use Illuminate\Http\Request;

class AssignmentController extends Controller {
    // Siempre limitar las consultas docentes a aulas propias.
    public function teacherIndex(Request $request) {
        $classrooms = Classroom::where('teacher_id', $request->user()->id)->where('active', true)->with('period')->orderBy('name')->get();
        $labs = collect(config('neurolab_labs.labs', []))->filter(fn($lab) => ($lab['published'] ?? false) === true);
        $assignments = LabAssignment::with('classroom')->whereHas('classroom', fn($q) => $q->where('teacher_id', $request->user()->id))->latest('id')->paginate(20);
        return view('assignments.teacher', compact('classrooms','labs','assignments'));
    }
    public function store(Request $request) {
        $data = $request->validate([
            'classroom_id'=>'required|integer', 'lab_slug'=>'required|string|max:80|regex:/^[a-z0-9-]+$/',
            'title'=>'required|string|max:150', 'instructions'=>'nullable|string|max:3000',
            'starts_at'=>'required|date_format:Y-m-d\TH:i', 'due_at'=>'required|date_format:Y-m-d\TH:i|after:starts_at|after:now',
            'max_attempts'=>'required|integer|min:1|max:20', 'max_score'=>'required|integer|min:1|max:100',
        ]);
        $classroom = Classroom::where('teacher_id', $request->user()->id)->where('active', true)->findOrFail($data['classroom_id']);
        $labs = config('neurolab_labs.labs', []);
        abort_unless(($labs[$data['lab_slug']]['published'] ?? false) === true, 422, 'Laboratorio no disponible.');
        $data['classroom_id'] = $classroom->id;
        $data['status'] = 'published';
        LabAssignment::create($data);
        return redirect()->route('teacher.assignments.index')->with('success','Laboratorio asignado correctamente.');
    }
    public function withdraw(Request $request, int $assignment) {
        $item = LabAssignment::whereHas('classroom', fn($q) => $q->where('teacher_id', $request->user()->id))->findOrFail($assignment);
        $item->update(['status'=>'withdrawn']);
        return redirect()->route('teacher.assignments.index')->with('success','Asignación retirada.');
    }
    // La matricula existente determina la visibilidad estudiantil.
    private function studentQuery(Request $request) {
        return LabAssignment::with('classroom')->where('status','published')->whereHas('classroom', function ($q) use ($request) {
            $q->where('active',true)->whereIn('id', function ($sub) use ($request) {
                $sub->select('classroom_id')->from('enrollments')->where('student_id',$request->user()->id);
            });
        });
    }
    public function studentIndex(Request $request) {
        $assignments = $this->studentQuery($request)->orderBy('due_at')->paginate(20);
        return view('assignments.student', compact('assignments'));
    }
    public function launch(Request $request, int $assignment) {
        $item = $this->studentQuery($request)->findOrFail($assignment);
        abort_unless($item->availability() === 'disponible', 403, 'Asignación fuera de disponibilidad.');
        // La biblioteca sigue siendo de libre exploracion para cuentas activas.
        // El registro de intentos oficiales se implementara en el modulo 20.
        return redirect()->route('labs.show', ['slug'=>$item->lab_slug]);
    }
}
