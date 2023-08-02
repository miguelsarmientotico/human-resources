<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DocenteContratadoModalidadSeeder extends Seeder
{
  /**
     * Run the database seeds.
     *
     * @return void
     */
  public function run()
  {
    DB::table('docente_contratado_modalidades')->insert([
      [
        'codigo'=>'DCC',
        'concepto'=>'CONCURSO'
      ],
      [
        'codigo'=>'DCI',
        'concepto'=>'INVITACION'
      ],
      [
        'codigo'=>'DCR',
        'concepto'=>'RENOVACION'
      ],
    ]);
  }
}
