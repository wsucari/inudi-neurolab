<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PasswordResetController extends Controller
{
    public function request()
    {
        return view('auth.forgot-password');
    }

    public function email(Request $request)
    {
        $data=$request->validate(['email'=>'required|email|max:255']);
        try {
            Password::sendResetLink(['email'=>mb_strtolower(trim($data['email'])),'status'=>'active']);
        } catch (\Symfony\Component\Mailer\Exception\TransportExceptionInterface $exception) {
            \Illuminate\Support\Facades\Log::warning('NeuroLab: no se pudo enviar un correo de recuperación.');
        }
        return back()->with('success','Si existe una cuenta activa con ese correo, recibirá un enlace de recuperación.');
    }

    public function reset(Request $request, string $token)
    {
        $data = $request->validate(['email'=>'nullable|email|max:255']);
        return response()->view('auth.reset-password',['token'=>$token,'email'=>$data['email'] ?? ''])->header('Cache-Control','no-store')->header('Referrer-Policy','no-referrer');
    }

    public function update(Request $request)
    {
        $data=$request->validate(['token'=>'required|string|max:255','email'=>'required|email|max:255','password'=>['bail','required','string','min:12','confirmed',function($attribute,$value,$fail){if(strlen($value)>72)$fail('La contraseña supera los 72 bytes.');}]]);
        $data['email']=mb_strtolower(trim($data['email']));$data['status']='active';
        $status=Password::reset($data,function($user,$password){
            DB::transaction(function()use($user,$password){
                $user->password=Hash::make($password);$user->remember_token=Str::random(60);$user->save();
                DB::table('sessions')->where('user_id',$user->id)->delete();
            });
            event(new \Illuminate\Auth\Events\PasswordReset($user));
        });
        if($status!==Password::PASSWORD_RESET)return back()->withErrors(['email'=>'El enlace no es válido, ya fue utilizado o venció. Solicite uno nuevo.'])->onlyInput('email');
        return redirect()->route('login')->with('success','Contraseña actualizada. Inicie sesión con su nueva contraseña.');
    }
}
