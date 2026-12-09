<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Institution;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Password;
use Illuminate\Validation\ValidationException;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'Docentes' => User::where('role', 'teacher')->count(),
            'Estudiantes' => User::where('role', 'student')->count(),
            'Pendientes' => User::where('role', 'teacher')
                ->where('status', 'pending')->count(),
            'Usuarios activos' => User::where('status', 'active')->count(),
        ];

        $teachers = User::where('role', 'teacher')->latest()->paginate(15);

        $institutions = Institution::orderBy('name')->get();

        return view('admin.dashboard', compact('stats', 'teachers', 'institutions'));
    }

    public function updateStatus(Request $request, User $user)
    {
        abort_unless($user->role === 'teacher', 403);

        $data = $request->validate([
            'status' => 'required|in:pending,active,observed,rejected,suspended',
            'institution_id' => 'nullable|integer|exists:institutions,id',
        ]);

        DB::transaction(function () use ($request, $user, $data) {
            $user->status = $data['status'];
            if (! empty($data['institution_id'])) {
                $user->institution_id = $data['institution_id'];
                $user->institution = Institution::findOrFail($data['institution_id'])->name;
            }

            if ($user->status === User::STATUS_ACTIVE) {
                if (! $user->institution_id) {
                    throw ValidationException::withMessages(['institution_id' => 'Seleccione la institución del docente antes de habilitarlo.']);
                }
                $user->approved_at = now();
                $user->approved_by = $request->user()->id;
            } else {
                $user->remember_token = null;
                DB::table('sessions')->where('user_id', $user->id)->delete();
                Password::deleteToken($user);
            }

            $user->save();
        }, 3);

        return back()->with('success', 'Estado actualizado correctamente.');
    }
}
