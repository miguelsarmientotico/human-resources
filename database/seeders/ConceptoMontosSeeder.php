<?php

namespace Database\Seeders;

use App\Models\ConceptoMonto;
use Illuminate\Database\Seeder;

class ConceptoMontosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        ConceptoMonto::create([
            'proceso_id' => 1,
            'tipo_postulante' => 1,
            'tipo_colegio' => 1,
            'concepto_id' => 1,
            'monto' => 10,
            'estado' => true,
        ]);
        ConceptoMonto::create([
            'proceso_id' => 1,
            'tipo_postulante' => 1,
            'tipo_colegio' => 2,
            'concepto_id' => 1,
            'monto' => 20,
            'estado' => true,
        ]);
        ConceptoMonto::create([
            'proceso_id' => 1,
            'tipo_postulante' => 1,
            'tipo_colegio' => 3,
            'concepto_id' => 1,
            'monto' => 30,
            'estado' => true,
        ]);
        ConceptoMonto::create([
            'proceso_id' => 1,
            //'tipo_postulante' => 1,
            //'tipo_colegio' => 1,
            'concepto_id' => 5,
            'monto' => 15,
            'estado' => true,
        ]);
    }
}
