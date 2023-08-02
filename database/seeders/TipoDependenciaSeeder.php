<?php

namespace Database\Seeders;
use App\Models\TipoDependencia;

use Illuminate\Database\Seeder;


class TipoDependenciaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        TipoDependencia::create([
            'descripcion' => 'Investigación',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        TipoDependencia::create([
            'descripcion' => 'Bienestar y empleabilidad',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        TipoDependencia::create([
            'descripcion' => 'Unidad de Posgrado/Facultad',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        TipoDependencia::create([
            'descripcion' => 'Biblioteca',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        TipoDependencia::create([
            'descripcion' => 'Responsabilidad Social/Áreas Culturales',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        TipoDependencia::create([
            'descripcion' => 'Centro Pre/Centro de Idiomas/Formación continua',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        TipoDependencia::create([
            'descripcion' => 'Admisión',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        TipoDependencia::create([
            'descripcion' => 'Centros de Producción',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        TipoDependencia::create([
            'descripcion' => 'Rectorado/Áreas de apoyo/Áreas de asesoramiento',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        TipoDependencia::create([
            'descripcion' => 'Áreas de Servicios Generales',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

    }
}
