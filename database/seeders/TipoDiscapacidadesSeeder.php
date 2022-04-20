<?php

namespace Database\Seeders;
use App\Models\TipoDiscapacidad;

use Illuminate\Database\Seeder;

class TipoDiscapacidadesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        TipoDiscapacidad::create([
            'descripcion' => 'DISCAPACIDAD AUDITIVA',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        TipoDiscapacidad::create([
            'descripcion' => 'DISCAPACIDAD MOVIL',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        TipoDiscapacidad::create([
            'descripcion' => 'DISCAPACIDAD MOVIL',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        TipoDiscapacidad::create([
            'descripcion' => 'DISCAPACIDAD VISUAL',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        TipoDiscapacidad::create([
            'descripcion' => 'DISCAPACIDAD PSÍQUICA',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
