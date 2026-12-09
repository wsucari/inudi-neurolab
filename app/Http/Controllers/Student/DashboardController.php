<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function index(\Illuminate\Http\Request $request)
    {
        $id=$request->user()->id;
        $classIds=\Illuminate\Support\Facades\DB::table('classrooms as c')->join('enrollments as e','e.classroom_id','=','c.id')->where('e.student_id',$id)->where('c.active',true)->select('c.id');
        $cards=[
            ['label'=>'Mis aulas','route'=>'student.classrooms.index','value'=>\Illuminate\Support\Facades\DB::table('classrooms')->whereIn('id',clone $classIds)->where('active',true)->count(),'description'=>'Docentes, programas y periodos de mis aulas'],
            ['label'=>'Mis prácticas','route'=>'student.assignments.index','value'=>\Illuminate\Support\Facades\DB::table('lab_assignments')->whereIn('classroom_id',clone $classIds)->where('status','published')->where('starts_at','<=',now())->where('due_at','>=',now())->count(),'description'=>'Actividades con plazo disponible'],
            ['label'=>'Mis evaluaciones','route'=>'student.exams.index','value'=>\Illuminate\Support\Facades\DB::table('lab_exams')->whereIn('classroom_id',clone $classIds)->where('status','published')->where('starts_at','<=',now())->where('due_at','>',now())->count(),'description'=>'Iniciar o reanudar evaluaciones y avances guardados'],
            ['label'=>'Mi progreso','route'=>'student.progress.index','value'=>null,'description'=>'Prácticas entregadas, programadas y pendientes'],
            ['label'=>'Mis resultados','route'=>'student.attempts.index','value'=>null,'description'=>'Historial de prácticas y entregas'],
            ['label'=>'Mis calificaciones','route'=>'student.grades.index','value'=>null,'description'=>'Notas y retroalimentación publicadas'],
            ['label'=>'Mis evidencias','route'=>'student.reports.index','value'=>null,'description'=>'Autoevaluaciones y documentos PDF'],
            ['label'=>'Biblioteca científica','route'=>'labs.index','value'=>null,'description'=>'Explorar laboratorios y recursos científicos'],
        ];
        return view('student.dashboard',compact('cards'));
    }

    public function classrooms(\Illuminate\Http\Request $request)
    {
        $classrooms=\App\Models\Classroom::with(['program.faculty','period','teacher'])
            ->whereIn('id',\Illuminate\Support\Facades\DB::table('enrollments')->where('student_id',$request->user()->id)->select('classroom_id'))
            ->orderByDesc('active')->orderBy('name')->paginate(12);
        return view('student.classrooms',compact('classrooms'));
    }
}
