<?php

namespace Database\Seeders;

use App\Models\Colegio;
use Illuminate\Database\Seeder;

class ColegioExtranjeroSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Colegio::create([
            'codigo' => '0000',
            'nombre' => 'COLEGIO EXTRANJERO',
            'tipo' => 3,
            'ubig_dire_id' => '040101'
        ]);
    }
}
