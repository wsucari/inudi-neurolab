<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function show()
    {
        return view('auth.register', ['institutions'=>\App\Models\Institution::orderBy('name')->get()]);
    }

    public function store(Request $request)
    {
        $request->merge([
            'email' => is_string($request->input('email')) ? mb_strtolower(trim($request->input('email'))) : $request->input('email'),
            'document_number' => is_string($request->input('document_number')) ? trim($request->input('document_number')) : $request->input('document_number'),
        ]);

        $data = $request->validate([
            'first_names' => 'required|string|max:150',
            'last_names' => 'required|string|max:150',
            'document_type' => 'required|in:DNI,CE,PASSPORT,ID',
            'document_number' => 'required|string|max:50|unique:users,document_number',
            'email' => 'required|email|max:255|unique:users,email',
            'institution_id' => 'required|integer|exists:institutions,id',
            'password' => [
                'bail', 'required', 'string', 'min:12', 'confirmed',
                function ($attribute, $value, $fail) {
                    if (strlen($value) > 72) {
                        $fail('La contrasena supera los 72 bytes.');
                    }
                },
            ],
        ]);

        $user = new User();

        $user->name = $data['first_names'].' '.$data['last_names'];
        $user->first_names = $data['first_names'];
        $user->last_names = $data['last_names'];
        $user->document_type = $data['document_type'];
        $user->document_number = $data['document_number'];
        $user->email = $data['email'];
        $user->institution_id = $data['institution_id'];
        $user->institution = \App\Models\Institution::findOrFail($data['institution_id'])->name;
        $user->password = Hash::make($data['password']);
        $user->role = 'teacher';
        $user->status = 'pending';

        $user->save();

        try {
            event(new \Illuminate\Auth\Events\Registered($user));
        } catch (\Symfony\Component\Mailer\Exception\TransportExceptionInterface $exception) {
            \Illuminate\Support\Facades\Log::warning('NeuroLab: no se pudo enviar la verificación de una cuenta registrada.');
        }

        return redirect()->route('verification.notice')->with(
            'success',
            'Solicitud registrada. Confirme su correo con el enlace enviado y espere la habilitación del administrador.'
        );
    }
}
