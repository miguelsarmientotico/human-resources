<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class OtroJefePracticaTiempoSeeder extends Seeder
{
  /**
     * Run the database seeds.
     *
     * @return void
     */
  public function run()
  {
    DB::table('otro_jefe_practica_tiempos')->insert([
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
