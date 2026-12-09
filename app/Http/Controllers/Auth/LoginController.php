<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function show()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'login' => 'required|string|max:255',
            'password' => 'required|string|max:255',
        ]);

        $login = trim($data['login']);

        $field = filter_var($login, FILTER_VALIDATE_EMAIL)
            ? 'email'
            : 'document_number';

        if ($field === 'email') {
            $login = strtolower($login);
        }

        if (!Auth::attempt([
            $field => $login,
            'password' => $data['password'],
            'status' => 'active',
        ])) {
            return back()->withErrors([
                'login' => 'Credenciales incorrectas o cuenta no habilitada.'
            ])->onlyInput('login');
        }

        $request->session()->regenerate();

        $user = Auth::user();
        $user->last_login_at = now();
        $user->save();

        return redirect()->route($user->hasVerifiedEmail() ? 'dashboard' : 'verification.notice');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
