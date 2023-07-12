<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AdministrativoPlazoFijoIngresoSeeder extends Seeder
{
  /**
     * Run the database seeds.
     *
     * @return void
     */
  public function run()
  {
    DB::table('administrativo_plazo_fijo_ingresos')->insert([
      [
        'codigo'=>'CONCURSO',
        'concepto'=>'INGRESO POR CONCURSO'
      ],
      [
        'codigo'=>'SUPLENCIA',
        'concepto'=>'INGRESO POR SUPLENCIA'
      ]
    ]);
  }
}
