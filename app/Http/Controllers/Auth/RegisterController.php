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
        return view('auth.register');
    }

    public function store(Request $request)
    {
        $request->merge([
            'email' => strtolower(trim((string) $request->input('email'))),
            'document_number' => trim((string) $request->input('document_number')),
        ]);

        $data = $request->validate([
            'first_names' => 'required|string|max:150',
            'last_names' => 'required|string|max:150',
            'document_type' => 'required|in:DNI,CE,PASSPORT,ID',
            'document_number' => 'required|string|max:50|unique:users,document_number',
            'email' => 'required|email|max:255|unique:users,email',
            'institution' => 'required|string|max:255',
            'password' => [
                'required', 'string', 'min:12', 'confirmed',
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
        $user->institution = $data['institution'];
        $user->password = Hash::make($data['password']);
        $user->role = 'teacher';
        $user->status = 'pending';

        $user->save();

        return redirect()->route('login')->with(
            'success',
            'Solicitud registrada. Espere la habilitacion del administrador.'
        );
    }
}