<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Mail\EnviarCredencialesMail;

class UsuarioController extends Controller
{
    public function enviarIdPorCorreo()
    {
        $user = Auth::user();

        Mail::to($user->correo_electronico)->send(new EnviarCredencialesMail($user));

        return back()->with('success', '¡El correo con tu ID de sistema y credenciales ha sido enviado a ' . $user->correo_electronico . '!');
    }
}