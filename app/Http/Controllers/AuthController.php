<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function showRegisterForm()
    {
        $puestos = DB::table('puestos')->get();
        return view('auth.register', compact('puestos')); 
    }

    public function register(Request $request)
    {
        $request->validate([
            'nombre_completo' => 'required|string|max:255',
            'numero_empleado' => 'required|string|unique:usuarios,numero_empleado',
            'correo_electronico' => 'required|string|email|max:255|unique:usuarios,correo_electronico',
            'puesto_id' => 'required|integer'
        ]);

        User::create([
            'nombre_completo' => $request->nombre_completo,
            'numero_empleado' => $request->numero_empleado,
            'correo_electronico' => $request->correo_electronico,
            'puesto_id' => $request->puesto_id,
            'estado_cuenta' => 'Pendiente', 
            'rol' => 'Usuario', 
        ]);

        return redirect()->route('login')->with('status', '¡Registro exitoso! Tu cuenta ha sido creada pero se encuentra en espera de validación y trámite de formato institucional.');
    }

    public function login(Request $request)
    {
        $passwordField = $request->has('contrasena') ? 'contrasena' : 'password';

        $request->validate([
            'codigo_sistema' => ['required'],
            $passwordField => ['required'], 
        ]);

        $identificador = $request->codigo_sistema;
        $password = $request->$passwordField;

        if (Auth::attempt(['codigo_sistema' => $identificador, 'password' => $password]) || 
            Auth::attempt(['numero_empleado' => $identificador, 'password' => $password])) {
            
            if (Auth::user()->estado_cuenta === 'Pendiente') {
                Auth::logout();
                return back()->withErrors(['codigo_sistema' => 'Tu cuenta se encuentra en espera de validación y entrega de formato institucional.']);
            }

            $request->session()->regenerate();
            return Auth::user()->rol === 'Admin' ? redirect()->route('dashboard') : redirect()->route('home.usuario');
        }

        return back()->withErrors([
            'codigo_sistema' => 'El ID de Sistema o la contraseña son incorrectos.',
        ]);
    }
}