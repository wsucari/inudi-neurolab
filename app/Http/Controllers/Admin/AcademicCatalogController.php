<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\{Institution, Faculty, AcademicProgram, AcademicPeriod};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
class AcademicCatalogController extends Controller {
    public function index() {
        $programs = AcademicProgram::with('faculty.institution')->orderBy('name')->paginate(20);
        $periods = AcademicPeriod::orderByDesc('name')->get();
        return view('admin.academic-catalog', compact('programs','periods'));
    }
    public function store(Request $request) {
        $data = $request->validate([
            'institution'=>'required|string|max:255', 'faculty'=>'required|string|max:255',
            'program'=>'required|string|max:255', 'period'=>'required|string|max:50',
        ]);
        DB::transaction(function() use ($data) {
            $institution = Institution::firstOrCreate(['name'=>trim($data['institution'])]);
            $faculty = Faculty::firstOrCreate(['institution_id'=>$institution->id,'name'=>trim($data['faculty'])]);
            AcademicProgram::firstOrCreate(['faculty_id'=>$faculty->id,'name'=>trim($data['program'])]);
            AcademicPeriod::firstOrCreate(['name'=>trim($data['period'])]);
        });
        return back()->with('success','Catalogo academico actualizado.');
    }
}
