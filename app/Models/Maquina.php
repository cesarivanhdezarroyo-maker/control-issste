<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Maquina extends Model
{
    protected $fillable = [
        'codigo_equipo', 
        'tipo_equipo', 
        'sucursal_id', 
        'area_especifica', 
        'fallas_recurrentes', 
        'estado_operativo'
    ];
}