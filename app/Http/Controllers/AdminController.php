<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    // Carga la vista principal del panel con la lista de usuarios
    public function dashboard()
    {
        $usuarios = User::all();
        return view('admin.dashboard', compact('usuarios'));
    }

    public function editarUsuario($id)
    {
        if (auth()->user()->numero_empleado !== 'ADMIN001') {
            return redirect()->route('dashboard')->with('error', 'Acceso denegado.');
        }

        $usuario = User::findOrFail($id);
        $puestos = DB::table('puestos')->get();
        return view('admin.edit-usuario', compact('usuario', 'puestos'));
    }

    public function actualizarUsuario(Request $request, $id)
    {
        if (auth()->user()->numero_empleado !== 'ADMIN001') {
            return redirect()->route('dashboard')->with('error', 'Acceso denegado.');
        }

        $usuario = User::findOrFail($id);

        $request->validate([
            'nombre_completo' => 'required|string|max:255',
            'numero_empleado' => 'required|string|unique:usuarios,numero_empleado,' . $usuario->id,
            'correo_electronico' => 'required|string|email|max:255|unique:usuarios,correo_electronico,' . $usuario->id,
            'puesto_id' => 'required|integer',
            'rol' => 'required|string|in:Admin,Usuario',
            'estado_cuenta' => 'required|string|in:Activo,Pendiente',
            'codigo_sistema' => 'nullable|string|max:50',
            'nueva_contrasena' => 'nullable|string|min:6',
        ]);

        $datosActualizar = [
            'nombre_completo' => $request->nombre_completo,
            'numero_empleado' => $request->numero_empleado,
            'correo_electronico' => $request->correo_electronico,
            'puesto_id' => $request->puesto_id,
            'rol' => $request->rol,
            'estado_cuenta' => $request->estado_cuenta,
            'codigo_sistema' => $request->codigo_sistema,
        ];

        if ($request->filled('nueva_contrasena')) {
            $datosActualizar['contrasena'] = Hash::make($request->nueva_contrasena);
        }

        $usuario->update($datosActualizar);

        if ($request->estado_cuenta === 'Activo' && !empty($request->codigo_sistema)) {
            $passTexto = $request->filled('nueva_contrasena') ? $request->nueva_contrasena : '(La asignada previamente)';
            Mail::raw("Hola {$usuario->nombre_completo},\n\nTu trámite institucional ha sido APROBADO.\n\nTus credenciales son:\n- ID de Sistema: {$request->codigo_sistema}\n- Contraseña: {$passTexto}", function ($message) use ($usuario) {
                $message->to($usuario->correo_electronico)
                        ->subject('Credenciales Aprobadas - Soporte TI ISSSTE');
            });
        }

        return redirect()->route('dashboard')->with('success', 'Información del usuario actualizada correctamente.');
    }

    public function eliminarUsuario($id)
    {
        if (auth()->user()->numero_empleado !== 'ADMIN001') {
            return redirect()->route('dashboard')->with('error', 'Acceso denegado.');
        }

        $usuario = User::findOrFail($id);
        $usuario->delete();
        return redirect()->route('dashboard')->with('success', 'Usuario eliminado correctamente.');
    }

    // --- FORMULARIOS PREVIOS Y GENERACIÓN DE PDF ---
    public function formCedulaPdf($id)
    {
        if (auth()->user()->numero_empleado !== 'ADMIN001') {
            return redirect()->route('dashboard')->with('error', 'Acceso denegado.');
        }
        $usuario = User::findOrFail($id);
        $puesto = DB::table('puestos')->where('id', $usuario->puesto_id)->first();
        return view('admin.form-cedula', compact('usuario', 'puesto'));
    }

    public function generarCedulaPdf(Request $request, $id)
    {
        $usuario = User::findOrFail($id);
        $puesto = DB::table('puestos')->where('id', $usuario->puesto_id)->first();
        $datos = $request->all();
        return view('admin.pdf-cedula', compact('usuario', 'puesto', 'datos'));
    }

    public function formOficioPdf($id)
    {
        if (auth()->user()->numero_empleado !== 'ADMIN001') {
            return redirect()->route('dashboard')->with('error', 'Acceso denegado.');
        }
        $usuario = User::findOrFail($id);
        $puesto = DB::table('puestos')->where('id', $usuario->puesto_id)->first();
        return view('admin.form-oficio', compact('usuario', 'puesto'));
    }

    public function generarOficioPdf(Request $request, $id)
    {
        $usuario = User::findOrFail($id);
        $puesto = DB::table('puestos')->where('id', $usuario->puesto_id)->first();
        $datos = $request->all();
        return view('admin.pdf-oficio', compact('usuario', 'puesto', 'datos'));
    }

    public function hacerAdmin($id)
    {
        if (auth()->user()->numero_empleado !== 'ADMIN001') {
            return redirect()->route('dashboard')->with('error', 'Acceso denegado.');
        }

        $usuario = User::findOrFail($id);
        $usuario->rol = 'Admin';
        $usuario->estado_cuenta = 'Activo'; 
        $usuario->save();

        return redirect()->route('dashboard')->with('success', 'El usuario ahora es Administrador.');
    }

    public function restablecerPassword($id)
    {
        if (auth()->user()->numero_empleado !== 'ADMIN001') {
            return redirect()->route('dashboard')->with('error', 'Acceso denegado.');
        }

        $usuario = User::findOrFail($id);
        $nuevaPassword = Str::random(8);
        $usuario->contrasena = Hash::make($nuevaPassword);
        $usuario->save();

        Mail::raw("Hola {$usuario->nombre_completo},\n\nTu nueva contraseña temporal es: {$nuevaPassword}", function ($message) use ($usuario) {
            $message->to($usuario->correo_electronico)
                    ->subject('Restablecimiento de Contraseña - Soporte TI ISSSTE');
        });

        return redirect()->route('dashboard')->with('success', "Contraseña restablecida correctamente para {$usuario->nombre_completo}.");
    }
}