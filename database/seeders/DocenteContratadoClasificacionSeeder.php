<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DocenteContratadoClasificacionSeeder extends Seeder
{
  /**
     * Run the database seeds.
     *
     * @return void
     */
  public function run()
  {
    DB::table('docente_contratado_clasificaciones')->insert([
      [
        'codigo'=>'DCA1',
        'concepto'=>'GRADO DOCTOR A TIEMPO COMPLETO'
      ],
      [
        'codigo'=>'DCA2', 'concepto'=>'GRADO DOCTOR A TIEMPO PARCIAL 20 HORAS'
      ],
      [
        'codigo'=>'DCA3',
        'concepto'=>'GRADO DOCTOR A TIEMPO PARCIAL 10 HORAS'
      ],
      [
        'codigo'=>'DCB1',
        'concepto'=>'GRADO MAESTRO A TIEMPO COMPLETO'
      ],
      [
        'codigo'=>'DCB2',
        'concepto'=>'GRADO MAESTRO A TIEMPO PARCIAL 20 HORAS'
      ],
      [
        'codigo'=>'DCB3',
        'concepto'=>'GRADO MAESTRO A TIEMPO PARCIAL 10 HORAS'
      ],
    ]);
  }
}
