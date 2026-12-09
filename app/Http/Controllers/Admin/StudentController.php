<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\StudentActivationMail;
use App\Models\User;
use App\Services\Auth\AccountUrls;
use App\Services\Auth\StudentActivationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Password;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;

/**
 * Administración de cuentas estudiantiles.
 */
class StudentController extends Controller
{
    /**
     * Listar estudiantes y estadísticas de cuentas.
     */
    public function index(Request $request)
    {
        $data = $request->validate(['search' => 'nullable|string|max:255']);
        $search = trim($data['search'] ?? '');

        $query = User::where('role', 'student');

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('document_number', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $students = $query
            ->orderBy('last_names')
            ->paginate(20)
            ->withQueryString();

        $stats = [
            'total' => User::where('role', 'student')->count(),

            'active' => User::where('role', 'student')
                ->where('status', 'active')->count(),

            'pending' => User::where('role', 'student')
                ->where('status', 'pending')->count(),

            'suspended' => User::where('role', 'student')
                ->where('status', 'suspended')->count(),
        ];

        return view(
            'admin.students.index',
            compact('students', 'stats', 'search')
        );
    }

    /**
     * Generar y enviar un enlace de activación.
     */
    public function sendActivation(
        Request $request,
        User $user,
        StudentActivationService $service
    ) {
        abort_unless(
            $user->role === 'student' &&
            $user->status === 'pending',
            403
        );

        $token = $service->generate(
            $user,
            $request->user()->id
        );

        $url = AccountUrls::activation($token);

        try {
            Mail::to($user->email)->send(
                new StudentActivationMail(
                    $user->first_names ?? $user->name,
                    $url
                )
            );
        } catch (TransportExceptionInterface $exception) {
            Log::warning('NeuroLab: no se pudo enviar un correo de activación estudiantil.');

            return back()->with('error', 'No se pudo enviar el correo de activación. La cuenta sigue pendiente. Reintente el envío o revise el servicio de correo.');
        }

        return back()->with(
            'success',
            config('mail.default') === 'log'
                ? 'Enlace generado en el registro de correo de desarrollo.'
                : 'Mensaje de activación procesado por el servicio de correo.'
        );
    }

    /**
     * Suspender o rehabilitar una cuenta estudiantil.
     */
    public function updateStatus(Request $request, User $user)
    {
        abort_unless($user->role === 'student', 403);

        $data = $request->validate([
            'status' => 'required|in:active,suspended',
        ]);

        DB::transaction(function () use ($user, $data) {

            $student = User::where('id', $user->id)
                ->where('role', 'student')
                ->firstOrFail();

            if ($data['status'] === 'active') {

                // Solo rehabilitar estudiantes previamente activados.
                abort_unless(
                    $student->status === 'suspended' &&
                    $student->email_verified_at !== null,
                    403
                );

                $student->status = 'active';

            } else {

                abort_unless(
                    in_array($student->status, ['active', 'pending'], true),
                    403
                );

                $student->status = 'suspended';

                // Invalidar enlaces de activación anteriores.
                DB::table('student_activation_tokens')
                    ->where('user_id', $student->id)
                    ->delete();

                // Eliminar sesiones abiertas del estudiante.
                DB::table('sessions')
                    ->where('user_id', $student->id)
                    ->delete();
                Password::deleteToken($student);
            }

            $student->remember_token = null;
            $student->save();

        }, 3);

        return back()->with(
            'success',
            'Estado del estudiante actualizado correctamente.'
        );
    }

    /**
     * Devolver una cuenta suspendida sin activar al estado pendiente.
     */
    public function restorePending(User $user)
    {
        abort_unless(
            $user->role === 'student' &&
            $user->status === 'suspended' &&
            $user->email_verified_at === null,
            403
        );

        $user->status = 'pending';
        $user->save();

        return back()->with(
            'success',
            'El estudiante puede recibir un nuevo enlace de activación.'
        );
    }
}
