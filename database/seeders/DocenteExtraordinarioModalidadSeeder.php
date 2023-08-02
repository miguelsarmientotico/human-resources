<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DocenteExtraordinarioModalidadSeeder extends Seeder
{
  /**
     * Run the database seeds.
     *
     * @return void
     */
  public function run()
  {
    DB::table('docente_extraordinario_modalidades')->insert([
      [
        'codigo'=>'DEI',
        'concepto'=>'INVITACION'
      ],
      [
        'codigo'=>'DER',
        'concepto'=>'RENOVACION'
      ],
    ]);
  }
}
