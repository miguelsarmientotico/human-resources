<?php

namespace Database\Seeders;
use App\Models\TipoInstitucion;
use Illuminate\Database\Seeder;

class TipoInstitucionesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // $tipo = new TipoInstitucion();
        // $tipo->descripcion = "BÁSICA";
        // $tipo->save();
        TipoInstitucion::create([
            'descripcion' => 'SUPERIOR',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        TipoInstitucion::create([
            'descripcion' => 'BÁSICA',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        TipoInstitucion::create([
            'descripcion' => 'TECNICO',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        TipoInstitucion::create([
            'descripcion' => 'PRIVADA',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
