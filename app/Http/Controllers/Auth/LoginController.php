<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;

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

        $key = 'neurolab-login:'.hash(
            'sha256',
            strtolower($login).'|'.$request->ip()
        );

        if (RateLimiter::tooManyAttempts($key, 5)) {
            return back()->withErrors([
                'login' => 'Demasiados intentos. Espere un minuto.'
            ])->onlyInput('login');
        }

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
            RateLimiter::hit($key, 60);

            return back()->withErrors([
                'login' => 'Credenciales incorrectas o cuenta no habilitada.'
            ])->onlyInput('login');
        }

        RateLimiter::clear($key);

        $request->session()->regenerate();

        $user = Auth::user();
        $user->last_login_at = now();
        $user->save();

        return redirect()->route('dashboard');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}