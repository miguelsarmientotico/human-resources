<?php

namespace Database\Seeders;
use App\Models\TipoReconocimiento;
use Illuminate\Database\Seeder;

class TipoReconocimientosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        TipoReconocimiento::create([
            'descripcion' => 'QUINQUENIO',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        TipoReconocimiento::create([
            'descripcion' => 'VACACIONES',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        TipoReconocimiento::create([
            'descripcion' => 'HONORIS CAUSA',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        TipoReconocimiento::create([
            'descripcion' => 'PRENATAL',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
