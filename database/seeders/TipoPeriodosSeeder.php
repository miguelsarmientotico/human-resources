<?php

namespace Database\Seeders;
use App\Models\TipoPeriodo;
use Illuminate\Database\Seeder;

class TipoPeriodosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        TipoPeriodo::create([
            'descripcion' => 'ANUAL',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        TipoPeriodo::create([
            'descripcion' => 'QUINQUENIO',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        TipoPeriodo::create([
            'descripcion' => 'QUINCENAL',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
