<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AdministrativoNombradoGrupoOcupacionalSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
    DB::table('administrativo_nombrado_grupo_ocupacionales')->insert([
      [
        'codigo'=>'P',
        'concepto'=>'PROFESIONAL'
      ],
      [
        'codigo'=>'T',
        'concepto'=>'TECNICO'
      ],
      [
        'codigo'=>'A',
        'concepto'=>'AUXILIAR'
      ]
    ]);
    }
}
