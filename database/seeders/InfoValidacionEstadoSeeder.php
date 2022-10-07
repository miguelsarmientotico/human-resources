<?php

namespace Database\Seeders;
use App\Models\InfoValidacionEstado;
use Illuminate\Database\Seeder;

class InfoValidacionEstadoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        InfoValidacionEstado::create([
            'nombre' => 'Completo',
            'descripcion' => 'Completo',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        InfoValidacionEstado::create([
            'nombre' => 'Incompleto',
            'descripcion' => 'Incompleto',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
