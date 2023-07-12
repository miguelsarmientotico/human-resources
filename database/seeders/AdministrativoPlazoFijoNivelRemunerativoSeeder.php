<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AdministrativoPlazoFijoNivelRemunerativoSeeder extends Seeder
{
  /**
     * Run the database seeds.
     *
     * @return void
     */
  public function run()
  {
    DB::table('administrativo_plazo_fijo_nivel_remunerativos')->insert([
      [
        'codigo'=>'FF8',
        'concepto'=>'FUNCIONARIO NIVEL 8'
      ],
      [
        'codigo'=>'FF7',
        'concepto'=>'FUNCIONARIO NIVEL 7'
      ],
      [
        'codigo'=>'FF6',
        'concepto'=>'FUNCIONARIO NIVEL 6'
      ],
      [
        'codigo'=>'FF5',
        'concepto'=>'FUNCIONARIO NIVEL 5'
      ],
      [
        'codigo'=>'FF4',
        'concepto'=>'FUNCIONARIO NIVEL 4'
      ],
      [
        'codigo'=>'FF3',
        'concepto'=>'FUNCIONARIO NIVEL 3'
      ],
      [
        'codigo'=>'FF2',
        'concepto'=>'FUNCIONARIO NIVEL 2'
      ],
      [
        'codigo'=>'FF1',
        'concepto'=>'FUNCIONARIO NIVEL 1'
      ],
      [
        'codigo'=>'SPA',
        'concepto'=>'SERVIDOR PROFESIONAL NIVEL "A"'
      ],
      [
        'codigo'=>'SPB',
        'concepto'=>'SERVIDOR PROFESIONAL NIVEL "B"'
      ],
      [
        'codigo'=>'SPC',
        'concepto'=>'SERVIDOR PROFESIONAL NIVEL "C"'
      ],
      [
        'codigo'=>'SPD',
        'concepto'=>'SERVIDOR PROFESIONAL NIVEL "D"'
      ],
      [
        'codigo'=>'SPE',
        'concepto'=>'SERVIDOR PROFESIONAL NIVEL "E"'
      ],
      [
        'codigo'=>'SPF',
        'concepto'=>'SERVIDOR PROFESIONAL NIVEL "F"'
      ],
      [
        'codigo'=>'STA',
        'concepto'=>'SERVIDOR TECNICO     NIVEL "A"'
      ],
      [
        'codigo'=>'STB',
        'concepto'=>'SERVIDOR TECNICO     NIVEL "B"'
      ],
      [
        'codigo'=>'STC',
        'concepto'=>'SERVIDOR TECNICO     NIVEL "C"'
      ],
      [
        'codigo'=>'STD',
        'concepto'=>'SERVIDOR TECNICO     NIVEL "D"'
      ],
      [
        'codigo'=>'STE',
        'concepto'=>'SERVIDOR TECNICO     NIVEL "E"'
      ],
      [
        'codigo'=>'STF',
        'concepto'=>'SERVIDOR TECNICO     NIVEL "F"'
      ],
      [
        'codigo'=>'SAA',
        'concepto'=>'SERVIDOR AUXILIAR    NIVEL "A"'
      ],
      [
        'codigo'=>'SAB',
        'concepto'=>'SERVIDOR AUXILIAR    NIVEL "B"'
      ],
      [
        'codigo'=>'SAC',
        'concepto'=>'SERVIDOR AUXILIAR    NIVEL "C"'
      ],
      [
        'codigo'=>'SAD',
        'concepto'=>'SERVIDOR AUXILIAR    NIVEL "D"'
      ],
      [
        'codigo'=>'SAE',
        'concepto'=>'SERVIDOR AUXILIAR    NIVEL "E"'
      ],
      [
        'codigo'=>'SAF',
        'concepto'=>'SERVIDOR AUXILIAR    NIVEL "F"'
      ]
    ]);
  }
}
