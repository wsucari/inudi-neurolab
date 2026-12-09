<?php
namespace App\Http\Controllers\Laboratory;

use App\Http\Controllers\Controller;
use App\Models\LabAssignment;
use App\Services\Neurolab\ProgressMetrics;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProgressController extends Controller
{
    public function index(Request $request)
    {
        // Solo se consultan aulas activas con matrícula del estudiante autenticado.
        $studentId = $request->user()->id;
        $assignments = LabAssignment::with('classroom')
            ->where('status', 'published')
            ->whereHas('classroom', fn ($q) => $q->where('active', true)
                ->whereIn('id', DB::table('enrollments')->select('classroom_id')->where('student_id', $studentId)))
            ->orderBy('due_at')->orderBy('id')->get();

        // Agregación de intentos propios; no se recuperan informes ni CSV sensibles.
        $attempts = DB::table('lab_attempts')
            ->where('student_id', $studentId)
            ->whereIn('lab_assignment_id', function ($q) use ($studentId) {
                $q->select('a.id')->from('lab_assignments as a')
                    ->join('classrooms as c', 'c.id', '=', 'a.classroom_id')
                    ->where('a.status', 'published')->where('c.active', true)
                    ->whereIn('c.id', DB::table('enrollments')->select('classroom_id')->where('student_id', $studentId));
            })
            ->selectRaw("lab_assignment_id, COUNT(*) as used, SUM(CASE WHEN status = 'submitted' THEN 1 ELSE 0 END) as submitted, SUM(CASE WHEN status = 'started' THEN 1 ELSE 0 END) as started")
            ->groupBy('lab_assignment_id')->get()->keyBy('lab_assignment_id');

        $labs = config('neurolab_labs.labs', []);
        $categories = config('neurolab_labs.categories', []);
        $rows = $assignments->map(function ($a) use ($attempts, $labs, $categories) {
            $t = $attempts->get($a->id);
            $availability = $a->availability();
            $category = $labs[$a->lab_slug]['category'] ?? '';
            return [
                'assignment' => $a, 'category' => $categories[$category] ?? 'Sin categoría',
                'used' => (int) ($t->used ?? 0),
                'submitted' => (int) ($t->submitted ?? 0),
                'started' => (int) ($t->started ?? 0),
                'availability' => $availability,
                'state' => ProgressMetrics::state((int) ($t->submitted ?? 0), (int) ($t->started ?? 0), $availability),
            ];
        });
        $counts = $rows->countBy('state');
        $total = $rows->count();
        $delivered = (int) $counts->get('entregada', 0);
        $progress = ProgressMetrics::percentage($delivered, $total);
        $areas = $rows->groupBy('category')->map(function ($group, $name) {
            $n = $group->where('state', 'entregada')->count();
            return ['name' => $name, 'total' => $group->count(), 'delivered' => $n,
                'percent' => ProgressMetrics::percentage($n, $group->count())];
        })->sortKeys();
        return view('progress.student', compact('rows', 'counts', 'total', 'delivered', 'progress', 'areas'));
    }
}
