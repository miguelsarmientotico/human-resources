<?php

namespace Database\Seeders;
use App\Models\TipoPapeleta;
use Illuminate\Database\Seeder;

class TipoPapeletaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        TipoPapeleta::create([
            'nombre' => 'Oficial',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        TipoPapeleta::create([
            'nombre' => 'Particular',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        TipoPapeleta::create([
            'nombre' => 'Salud',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        TipoPapeleta::create([
            'nombre' => 'Capacitación',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        TipoPapeleta::create([
            'nombre' => 'Gremial',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        
        

    }
}
