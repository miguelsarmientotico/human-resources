<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AdministrativoCasIngresoSeeder extends Seeder
{
  /**
     * Run the database seeds.
     *
     * @return void
     */
  public function run()
  {
    DB::table('administrativo_cas_ingresos')->insert([
      [
        'codigo'=>'CONCURSO',
        'concepto'=>'INGRESO POR CONCURSO'
      ],
      [
        'codigo'=>'CONFIANZA',
        'concepto'=>'INGRESO POR CONFIANZA'
      ]
    ]);
  }
}
