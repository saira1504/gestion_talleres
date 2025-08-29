<?php

namespace App\Http\Controllers;

use App\Models\Usuaria;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'correo' => 'required|email',
            'password' => 'required',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput($request->except('password'));
        }

        $credentials = $request->only('correo', 'password');

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect()->intended('/dashboard');
        }

        return back()->withErrors([
            'correo' => 'Las credenciales proporcionadas no coinciden con nuestros registros.',
        ])->withInput($request->except('password'));
    }

    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'tipo_identificacion' => 'required|string|max:50',
            'numero_identificacion' => 'required|string|max:20|unique:usuarias',
            'nombre_completo' => 'required|string|max:255',
            'correo' => 'required|string|email|max:255|unique:usuarias',
            'celular' => 'required|string|max:20',
            'intereses' => 'nullable|array',
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput($request->except('password', 'password_confirmation'));
        }

        $usuaria = Usuaria::create([
            'tipo_identificacion' => $request->tipo_identificacion,
            'numero_identificacion' => $request->numero_identificacion,
            'nombre_completo' => $request->nombre_completo,
            'correo' => $request->correo,
            'celular' => $request->celular,
            'intereses' => $request->intereses,
            'password' => Hash::make($request->password),
        ]);

        Auth::login($usuaria);

        return redirect('/dashboard')->with('success', '¡Bienvenida! Tu cuenta ha sido creada exitosamente.');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
