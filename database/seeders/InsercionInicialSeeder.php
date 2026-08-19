<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Puesto;
use App\Models\Sucursal;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class InsercionInicialSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Crear la sucursal principal
        Sucursal::create([
            'nombre' => 'C.H. Xalapa',
            'direccion' => 'Av. Orizaba S/N', 
            'tipo_sede' => 'Hospital Central'
        ]);

        // 2. Crear el catálogo de puestos
        Puesto::create(['nombre_puesto' => 'Administrativo', 'nivel_acceso' => 'Básico']);
        Puesto::create(['nombre_puesto' => 'Médico', 'nivel_acceso' => 'Intermedio']);
        Puesto::create(['nombre_puesto' => 'Enfermería', 'nivel_acceso' => 'Básico']);
        $puestoTI = Puesto::create(['nombre_puesto' => 'Soporte TI', 'nivel_acceso' => 'Sistemas_Admin']);
        Puesto::create(['nombre_puesto' => 'Otro', 'nivel_acceso' => 'Sin Asignar']);

        // 3. Crear tu cuenta de Administrador del Sistema
        User::create([
            'nombre_completo' => 'César Iván Hernández Arroyo',
            'numero_empleado' => 'ADMIN001',
            'correo_electronico' => 'admin@issste.gob.mx',
            'contrasena' => Hash::make('admin123'), // Encripta la contraseña de forma segura
            'puesto_id' => $puestoTI->id,
            'maquina_id' => null,
            'estado_cuenta' => 'Activo'
        ]);
    }
}