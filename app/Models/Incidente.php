<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Incidente extends Model
{
    protected $fillable = [
        'nivel_importancia', 
        'descripcion', 
        'estado_actual', 
        'usuario_id', 
        'maquina_id'
    ];
}