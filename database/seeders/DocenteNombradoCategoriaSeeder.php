<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DocenteNombradoCategoriaSeeder extends Seeder
{
  /**
     * Run the database seeds.
     *
     * @return void
     */
  public function run()
  {
    DB::table('docente_nombrado_categorias')->insert([
      [
        'codigo'=>'PR',
        'concepto'=>'PRINCIPAL'
      ],
      [
        'codigo'=>'AS',
        'concepto'=>'ASOCIADO'
      ],
      [
        'codigo'=>'AU',
        'concepto'=>'AUXILIAR'
      ]
    ]);
  }
}
