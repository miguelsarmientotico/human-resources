<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AdministrativoNombradoIngresoSeeder extends Seeder
{
  /**
     * Run the database seeds.
     *
     * @return void
     */
  public function run()
  {
    DB::table('administrativo_nombrado_ingresos')->insert([
      [
        'codigo'=>'ANC',
        'concepto'=>'CONCURSO'
      ]
    ]);
  }
}
