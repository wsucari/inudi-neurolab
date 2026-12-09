<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Verified;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;

class EmailVerificationController extends Controller
{
    private function eligible(User $user): bool
    {
        return $user->status === User::STATUS_ACTIVE
            || ($user->role === User::ROLE_TEACHER && $user->status === User::STATUS_PENDING);
    }

    public function notice(Request $request)
    {
        if ($request->user()?->hasVerifiedEmail() && $request->user()->isActive()) {
            return redirect()->route('dashboard');
        }
        return response()->view('auth.verify-email')->header('Cache-Control','private, no-store');
    }

    public function send(Request $request)
    {
        if ($request->user()) $user = $request->user();
        else {
            $data = $request->validate(['email'=>'required|email|max:255']);
            $user = User::where('email', mb_strtolower(trim($data['email'])))->first();
        }
        if ($user && $this->eligible($user) && !$user->hasVerifiedEmail()) {
            try {
                RateLimiter::attempt('neurolab-email-verification:'.hash('sha256',(string)$user->id),1,
                    fn () => $user->sendEmailVerificationNotification(),60);
            }
            catch (TransportExceptionInterface $exception) {
                Log::warning('NeuroLab: no se pudo enviar un correo de verificación.');
            }
        }
        return redirect()->route('verification.notice')->with('success','Si el correo corresponde a una cuenta que requiere confirmación, recibirá un enlace. Revise también la carpeta de correo no deseado.')->withInput($request->only('email'));
    }

    public function verify(Request $request, int $id, string $hash)
    {
        if ($request->user() && $request->user()->id !== $id) {
            return response()->view('auth.verification-invalid',['differentAccount'=>true],403)->header('Cache-Control','no-store')->header('Referrer-Policy','no-referrer');
        }
        $user = User::findOrFail($id);
        if (!$this->eligible($user) || !hash_equals(sha1($user->getEmailForVerification()), $hash)) {
            return response()->view('auth.verification-invalid',[],403)->header('Cache-Control','no-store')->header('Referrer-Policy','no-referrer');
        }
        $updated = User::whereKey($id)->where('email',$user->email)->whereNull('email_verified_at')
            ->update(['email_verified_at'=>now(),'updated_at'=>now()]);
        if ($updated) event(new Verified($user->fresh()));
        elseif (!User::whereKey($id)->where('email',$user->email)->whereNotNull('email_verified_at')->exists()) {
            return response()->view('auth.verification-invalid',[],409)->header('Cache-Control','no-store')->header('Referrer-Policy','no-referrer');
        }
        $user->refresh();
        if ($request->user()) Auth::setUser($user);
        if ($request->user() && $user->isActive()) {
            return redirect()->intended(route('dashboard'))->with('success','Correo electrónico confirmado.')->header('Cache-Control','no-store')->header('Referrer-Policy','no-referrer');
        }
        return redirect()->route('login')->with('success', $user->isActive()
            ? 'Correo electrónico confirmado. Ya puede iniciar sesión.'
            : 'Correo electrónico confirmado. Su cuenta continúa pendiente de aprobación por el administrador.')->header('Cache-Control','no-store')->header('Referrer-Policy','no-referrer');
    }
}
