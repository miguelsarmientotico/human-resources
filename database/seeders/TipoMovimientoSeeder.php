<?php

namespace Database\Seeders;
use App\Models\TipoMovimiento;

use Illuminate\Database\Seeder;

class TipoMovimientoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        TipoMovimiento::create([
            'descripcion' => 'Egreso',
            'razon' => -1,
        ]);
        TipoMovimiento::create([
            'descripcion' => 'Ingreso',
            'razon' => 1,
        ]);
    }
}
