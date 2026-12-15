<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function mostrarLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credenciales = $request->validate([
            'correo' => 'required|email',
            'password' => 'required|string'
        ]);

        $recordarme = $request->boolean('recordarme');

        $clave = Str::lower($credenciales['correo'])
            . '|' . $request->ip();

        if (RateLimiter::tooManyAttempts($clave, 5)) {

            return back()->withErrors([
                'correo' => 'Demasiados intentos. Intente nuevamente en un minuto.'
            ])->onlyInput('correo');
        }

        $credenciales['activo'] = true;
        $credenciales['eliminado'] = false;

        Auth::guard('web')->setRememberDuration(43200);

        if (Auth::attempt($credenciales, $recordarme)) {

            RateLimiter::clear($clave);

            $request->session()->regenerate();

            return redirect()->route('dashboard');
        }

        RateLimiter::hit($clave, 60);

        return back()->withErrors([
            'correo' => 'Correo o contraseña incorrectos.'
        ])->onlyInput('correo');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
