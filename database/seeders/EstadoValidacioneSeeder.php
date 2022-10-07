<?php

namespace Database\Seeders;
use App\Models\EstadoValidacione;
use Illuminate\Database\Seeder;

class EstadoValidacioneSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        EstadoValidacione::create([
            'nombre' => 'Por Atender',
            'descripcion' => 'Por Atender',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        EstadoValidacione::create([
            'nombre' => 'Atendido',
            'descripcion' => 'Atendido',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        EstadoValidacione::create([
            'nombre' => 'Observado',
            'descripcion' => 'Observado',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
