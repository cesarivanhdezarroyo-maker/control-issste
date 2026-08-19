<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EsAdministrador
{
    public function handle(Request $request, Closure $next): Response
    {
        // Verifica si está logueado y si su rol es 'Admin'
        if (Auth::check() && Auth::user()->rol === 'Admin') {
            return $next($request);
        }

        // Si no es admin, cierra su sesión y lo manda al login con error
        Auth::logout();
        return redirect()->route('login')->withErrors([
            'numero_empleado' => 'Acceso denegado: Solo administradores pueden ver esta sección.'
        ]);
    }
}