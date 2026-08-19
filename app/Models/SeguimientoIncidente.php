<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SeguimientoIncidente extends Model
{
    protected $fillable = [
        'incidente_id', 
        'estado_asignado', 
        'notas_resolucion', 
        'usuario_tecnico_id'
    ];
}