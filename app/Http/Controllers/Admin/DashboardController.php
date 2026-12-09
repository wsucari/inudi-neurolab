<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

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

        return view('admin.dashboard', compact('stats', 'teachers'));
    }

    public function updateStatus(Request $request, User $user)
    {
        abort_unless($user->role === 'teacher', 403);

        $data = $request->validate([
            'status' => 'required|in:pending,active,observed,rejected,suspended',
        ]);

        $user->status = $data['status'];

        if ($user->status === 'active') {
            $user->approved_at = now();
            $user->approved_by = $request->user()->id;
        }

        $user->save();

        return back()->with('success', 'Estado actualizado correctamente.');
    }
}