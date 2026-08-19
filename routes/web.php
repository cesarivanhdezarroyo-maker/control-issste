<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UsuarioController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

// RUTAS PÚBLICAS Y DE AUTENTICACIÓN
Route::get('/', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/registro', [AuthController::class, 'showRegisterForm'])->name('registro');
Route::post('/registro', [AuthController::class, 'register'])->name('registro.post');

// LOGOUT
Route::post('/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect('/');
})->name('logout');

// RUTAS PROTEGIDAS (Admin)
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    
    // Gestión de usuarios
    Route::get('/admin/usuario/{id}/editar', [AdminController::class, 'editarUsuario'])->name('admin.usuario.editar');
    Route::put('/admin/usuario/{id}/actualizar', [AdminController::class, 'actualizarUsuario'])->name('admin.usuario.actualizar');
    Route::delete('/admin/usuario/{id}/eliminar', [AdminController::class, 'eliminarUsuario'])->name('admin.usuario.eliminar');
    
    // Formularios previos y generación de Formatos PDF Independientes
    Route::get('/admin/usuario/{id}/llenar-cedula', [AdminController::class, 'formCedulaPdf'])->name('admin.usuario.cedula.form');
    Route::post('/admin/usuario/{id}/generar-cedula', [AdminController::class, 'generarCedulaPdf'])->name('admin.usuario.cedula.generar');

    Route::get('/admin/usuario/{id}/llenar-oficio', [AdminController::class, 'formOficioPdf'])->name('admin.usuario.oficio.form');
    Route::post('/admin/usuario/{id}/generar-oficio', [AdminController::class, 'generarOficioPdf'])->name('admin.usuario.oficio.generar');
    
    // Seguridad y accesos
    Route::post('/admin/usuario/{id}/hacer-admin', [AdminController::class, 'hacerAdmin'])->name('admin.usuario.hacerAdmin');
    Route::post('/admin/usuario/{id}/restablecer-password', [AdminController::class, 'restablecerPassword'])->name('admin.usuario.restablecerPassword');
});

// RUTAS DE USUARIO NORMAL
Route::middleware(['auth'])->group(function () {
    Route::get('/home', function () {
        $puestos = DB::table('puestos')->get();
        return view('usuario.dashboard', compact('puestos'));
    })->name('home.usuario');

    Route::get('/enviar-id-correo', [UsuarioController::class, 'enviarIdPorCorreo'])->name('usuario.enviar.correo');
});