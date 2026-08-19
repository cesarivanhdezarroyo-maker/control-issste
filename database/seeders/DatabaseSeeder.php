<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Llamamos al seeder que creaste con los datos del hospital
        $this->call([
            InsercionInicialSeeder::class,
        ]);
    }
}