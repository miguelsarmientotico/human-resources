<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class OtroSnpIngresoSeeder extends Seeder
{
  /**
     * Run the database seeds.
     *
     * @return void
     */
  public function run()
  {
    DB::table('otro_snp_ingresos')->insert([
      [
        'codigo'=>'IU',
        'concepto'=>'INGRESO UNICO'
      ],
    ]);
  }
}
