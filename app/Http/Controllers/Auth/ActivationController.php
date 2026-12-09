<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\Auth\StudentActivationService;
use Illuminate\Http\Request;

/**
 * Controlador público de activación estudiantil.
 */
class ActivationController extends Controller
{
    /**
     * Mostrar el formulario de activación.
     */
    public function show(
        string $token,
        StudentActivationService $service
    ) {
        $record = $service->findValid($token);

        return response()
            ->view('auth.activate', [
                'token' => $token,
                'record' => $record,
            ], $record ? 200 : 410)
            ->header('Cache-Control', 'no-store')
            ->header('Referrer-Policy', 'no-referrer');
    }

    /**
     * Validar la contraseña y activar la cuenta.
     */
    public function store(
        Request $request,
        string $token,
        StudentActivationService $service
    ) {
        $data = $request->validate([
            'password' => [
                'bail',
                'required',
                'string',
                'min:12',
                'confirmed',
                function ($attribute, $value, $fail) {
                    if (strlen($value) > 72) {
                        $fail('La contraseña supera los 72 bytes.');
                    }
                },
            ],
        ], [
            'password.required' => 'Ingrese una contraseña.',
            'password.min' => 'La contraseña debe tener al menos 12 caracteres.',
            'password.confirmed' => 'Las contraseñas no coinciden.',
        ]);

        $service->activate($token, $data['password']);

        return redirect()->route('login')->with(
            'success',
            'Su cuenta ha sido activada correctamente. Ya puede iniciar sesión.'
        );
    }
}
