<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EnsureUserIsActive
{
    public function handle(Request $request, Closure $next)
    {
        if (!$request->user() || $request->user()->status !== 'active') {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')
                ->withErrors(['login' => 'Su cuenta no esta habilitada.']);
        }

        if (!$request->user()->hasVerifiedEmail()) {
            if ($request->expectsJson()) return response()->json([
                'message'=>'Confirme su correo electrónico antes de utilizar el sistema.',
                'verification_url'=>route('verification.notice'),
            ],403);
            return redirect()->guest(route('verification.notice'));
        }
        return $next($request);
    }
}
