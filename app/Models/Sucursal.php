<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sucursal extends Model
{
    // Fuerza a Laravel a buscar 'sucursales' y no 'sucursals'
    protected $table = 'sucursales';

    protected $fillable = [
        'nombre', 
        'direccion', 
        'tipo_sede'
    ];
}