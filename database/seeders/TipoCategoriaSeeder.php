<?php

namespace Database\Seeders;
use App\Models\TipoCategoria;
use Illuminate\Database\Seeder;

class TipoCategoriaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        TipoCategoria::create([
            'descripcion' => 'CAS',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        TipoCategoria::create([
            'descripcion' => 'CONTRATADO',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        TipoCategoria::create([
            'descripcion' => 'HONORARIOS',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
