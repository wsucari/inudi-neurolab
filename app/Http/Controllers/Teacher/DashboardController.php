<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function index(\Illuminate\Http\Request $request)
    {
        $id=$request->user()->id;
        $classrooms=\Illuminate\Support\Facades\DB::table('classrooms')->where('teacher_id',$id)->where('active',true);
        $classIds=(clone $classrooms)->select('id');
        $cards=[
            ['label'=>'Mis aulas','route'=>'teacher.classrooms.index','value'=>$classrooms->count(),'description'=>'Aulas activas y programas académicos'],
            ['label'=>'Mis estudiantes','route'=>'teacher.imports.index','value'=>\Illuminate\Support\Facades\DB::table('enrollments')->whereIn('classroom_id',clone $classIds)->distinct()->count('student_id'),'description'=>'Consultar matrículas e importar estudiantes'],
            ['label'=>'Laboratorios asignados','route'=>'teacher.assignments.index','value'=>\Illuminate\Support\Facades\DB::table('lab_assignments')->whereIn('classroom_id',clone $classIds)->where('status','published')->count(),'description'=>'Publicar actividades y consultar entregas'],
            ['label'=>'Banco de preguntas','route'=>'teacher.questions.index','value'=>\Illuminate\Support\Facades\DB::table('lab_questions')->where('teacher_id',$id)->where('status','active')->count(),'description'=>'Preparar preguntas para las evaluaciones'],
            ['label'=>'Evaluaciones','route'=>'teacher.exams.index','value'=>\Illuminate\Support\Facades\DB::table('lab_exams')->where('teacher_id',$id)->where('status','published')->count(),'description'=>'Evaluaciones publicadas y sus resultados'],
            ['label'=>'Calificaciones','route'=>'teacher.grades.index','value'=>null,'description'=>'Revisar respuestas y publicar notas'],
            ['label'=>'Investigación','route'=>'teacher.research.index','value'=>null,'description'=>'Protocolos, participantes y mediciones'],
            ['label'=>'Seguimiento académico','route'=>'teacher.analytics.index','value'=>null,'description'=>'Avance de entregas y reportes por aula'],
        ];
        return view('teacher.dashboard',compact('cards'));
    }
}
