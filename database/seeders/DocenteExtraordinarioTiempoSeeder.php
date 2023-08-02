<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DocenteExtraordinarioTiempoSeeder extends Seeder
{
  /**
     * Run the database seeds.
     *
     * @return void
     */
  public function run()
  {
    DB::table('docente_extraordinario_tiempos')->insert([
      [
        'codigo'=>'TC',
        'concepto'=>'TIEMPO COMPLETO'
      ],
      [
        'codigo'=>'10',
        'concepto'=>'PARCIAL 10 HORAS'
      ],
      [
        'codigo'=>'20',
        'concepto'=>'PARCIAL 20 HORAS'
      ]
    ]);
  }
}
