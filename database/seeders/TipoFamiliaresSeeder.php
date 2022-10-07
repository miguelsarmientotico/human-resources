<?php

namespace Database\Seeders;
use App\Models\TipoFamilia;
use Illuminate\Database\Seeder;

class TipoFamiliaresSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        TipoFamilia::create([
            'descripcion' => 'CÓNYUGE',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        TipoFamilia::create([
            'descripcion' => 'HIJO/HIJA',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        TipoFamilia::create([
            'descripcion' => 'DESCENDIENTE',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
