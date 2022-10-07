<?php

namespace Database\Seeders;
use App\Models\TipoTrabajador;
use Illuminate\Database\Seeder;

class TipoTrabajadoreSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        TipoTrabajador::create([
            'nombre' => 'ADMINISTRATIVO',
            'descripcion' => 'ADMINISTRATIVO',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        TipoTrabajador::create([
            'nombre' => 'DOCENTE',
            'descripcion' => 'DOCENTE',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
