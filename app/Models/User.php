<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    // 1. Apuntamos a tu tabla real
    protected $table = 'usuarios';

    // 2. Permitimos que se guarden todos tus campos
    protected $fillable = [
        'nombre_completo',
        'numero_empleado',
        'correo_electronico',
        'contrasena',
        'puesto_id',
        'estado_cuenta',
        'codigo_sistema',
        'rol',
    ];

    protected $hidden = [
        'contrasena',
        'remember_token',
    ];

    // 3. Le enseñamos a Laravel cuál es tu columna de contraseña
    public function getAuthPassword()
    {
        return $this->contrasena;
    }
}