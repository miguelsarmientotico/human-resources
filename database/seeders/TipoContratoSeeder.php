<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\TipoTrabajador;
use App\Models\TipoContrato;
use App\Models\TipoDetalle;
use App\Models\Detalle;

class TipoContratoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //TipoTrabajador::create([
            //'nombre' => 'OTRO',
            //'descripcion' => 'OTRO',
            //'created_at' => now(),
            //'updated_at' => now(),
        //]);
        $docente_nombrado = TipoContrato::create([
            'nombre' => 'NOMBRADO',
            'descripcion' => 'NOMBRADO',
            'tipo_trabajador_id' => 2,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $docente_contratado = TipoContrato::create([
            'nombre' => 'CONTRATADO',
            'descripcion' => 'CONTRATADO',
            'tipo_trabajador_id' => 2,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $docente_extraordinario = TipoContrato::create([
            'nombre' => 'EXTRAORDINARIO',
            'descripcion' => 'EXTRAORDINARIO',
            'tipo_trabajador_id' => 2,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $administrativo_nombrado = TipoContrato::create([
            'nombre' => 'NOMBRADO',
            'descripcion' => 'NOMBRADO',
            'tipo_trabajador_id' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $administrativo_cas = TipoContrato::create([
            'nombre' => 'CAS',
            'descripcion' => 'CAS',
            'tipo_trabajador_id' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $administrativo_plazo_fijo = TipoContrato::create([
            'nombre' => 'PLAZO FIJO',
            'descripcion' => 'PLAZO FIJO',
            'tipo_trabajador_id' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $otro_jefe_practica = TipoContrato::create([
            'nombre' => 'JEFE DE PRACTICA',
            'descripcion' => 'JEFE DE PRACTICA',
            'tipo_trabajador_id' => 3,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $otro_snp = TipoContrato::create([
            'nombre' => 'SNP',
            'descripcion' => 'SNP',
            'tipo_trabajador_id' => 3,
            'created_at' => now(),
            'updated_at' => now(),
        ]);


        $adm_cas_ingreso = TipoDetalle::create([
            'nombre' => 'INGRESO',
            'descripcion' => 'INGRESO',
            'tipo_contrato_id' => $administrativo_cas->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $adm_nombrado_grupo = TipoDetalle::create([
            'nombre' => 'GRUPO OCUPACIONAL',
            'descripcion' => 'GRUPO OCUPACIONAL',
            'tipo_contrato_id' => $administrativo_nombrado->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $adm_nombrado_ingreso = TipoDetalle::create([
            'nombre' => 'INGRESO',
            'descripcion' => 'INGRESO',
            'tipo_contrato_id' => $administrativo_nombrado->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $adm_nombrado_nivel = TipoDetalle::create([
            'nombre' => 'NIVEL REMUNERATIVO',
            'descripcion' => 'NIVEL REMUNERATIVO',
            'tipo_contrato_id' => $administrativo_nombrado->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $adm_plazo_grupo = TipoDetalle::create([
            'nombre' => 'GRUPO OCUPACIONAL',
            'descripcion' => 'GRUPO OCUPACIONAL',
            'tipo_contrato_id' => $administrativo_plazo_fijo->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $adm_plazo_ingreso = TipoDetalle::create([
            'nombre' => 'INGRESO',
            'descripcion' => 'INGRESO',
            'tipo_contrato_id' => $administrativo_plazo_fijo->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $adm_plazo_nivel = TipoDetalle::create([
            'nombre' => 'NIVEL REMUNERATIVO',
            'descripcion' => 'NIVEL REMUNERATIVO',
            'tipo_contrato_id' => $administrativo_plazo_fijo->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $doc_nombrado_categoria = TipoDetalle::create([
            'nombre' => 'CATEGORIAS',
            'descripcion' => 'CATEGORIAS',
            'tipo_contrato_id' => $docente_nombrado->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $doc_nombrado_regimen = TipoDetalle::create([
            'nombre' => 'REGIMENES',
            'descripcion' => 'REGIMENES',
            'tipo_contrato_id' => $docente_nombrado->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $doc_contratado_clasificacion = TipoDetalle::create([
            'nombre' => 'CLASIFICACIONES',
            'descripcion' => 'CLASIFICACIONES',
            'tipo_contrato_id' => $docente_contratado->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $doc_contratado_modalidad = TipoDetalle::create([
            'nombre' => 'MODALIDADES',
            'descripcion' => 'MODALIDADES',
            'tipo_contrato_id' => $docente_contratado->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $doc_extraordinario_modalidad = TipoDetalle::create([
            'nombre' => 'MODALIDADES',
            'descripcion' => 'MODALIDADES',
            'tipo_contrato_id' => $docente_extraordinario->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $doc_extraordinario_tiempo = TipoDetalle::create([
            'nombre' => 'TIEMPO',
            'descripcion' => 'TIEMPO',
            'tipo_contrato_id' => $docente_extraordinario->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $otro_jefe_tiempo = TipoDetalle::create([
            'nombre' => 'TIEMPO',
            'descripcion' => 'TIEMPO',
            'tipo_contrato_id' => $otro_jefe_practica->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $otro_snp_ingreso = TipoDetalle::create([
            'nombre' => 'INGRESO',
            'descripcion' => 'INGRESO',
            'tipo_contrato_id' => $otro_snp->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);


        Detalle::create([
            'codigo' => 'PR',
            'nombre' => 'PR',
            'descripcion' => 'PR',
            'tipo_detalle_id' => $doc_nombrado_categoria->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Detalle::create([
            'codigo' => 'AS',
            'nombre' => 'AS',
            'descripcion' => 'AS',
            'tipo_detalle_id' => $doc_nombrado_categoria->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Detalle::create([
            'codigo' => 'AU',
            'nombre' => 'AU',
            'descripcion' => 'AU',
            'tipo_detalle_id' => $doc_nombrado_categoria->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        Detalle::create([
            'codigo' => 'DE',
            'nombre' => 'DE',
            'descripcion' => 'DE',
            'tipo_detalle_id' => $doc_nombrado_regimen->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Detalle::create([
            'codigo' => 'TC',
            'nombre' => 'TC',
            'descripcion' => 'TC',
            'tipo_detalle_id' => $doc_nombrado_regimen->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Detalle::create([
            'codigo' => '20',
            'nombre' => '20',
            'descripcion' => '20',
            'tipo_detalle_id' => $doc_nombrado_regimen->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Detalle::create([
            'codigo' => '10',
            'nombre' => '10',
            'descripcion' => '10',
            'tipo_detalle_id' => $doc_nombrado_regimen->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);


        Detalle::create([
            'codigo' => 'DCA1',
            'nombre' => 'DCA1',
            'descripcion' => 'DCA1',
            'tipo_detalle_id' => $doc_contratado_clasificacion->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Detalle::create([
            'codigo' => 'DCA2',
            'nombre' => 'DCA2',
            'descripcion' => 'DCA2',
            'tipo_detalle_id' => $doc_contratado_clasificacion->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Detalle::create([
            'codigo' => 'DCA3',
            'nombre' => 'DCA3',
            'descripcion' => 'DCA3',
            'tipo_detalle_id' => $doc_contratado_clasificacion->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Detalle::create([
            'codigo' => 'DCB1',
            'nombre' => 'DCB1',
            'descripcion' => 'DCB1',
            'tipo_detalle_id' => $doc_contratado_clasificacion->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Detalle::create([
            'codigo' => 'DCB2',
            'nombre' => 'DCB2',
            'descripcion' => 'DCB2',
            'tipo_detalle_id' => $doc_contratado_clasificacion->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Detalle::create([
            'codigo' => 'DCB3',
            'nombre' => 'DCB3',
            'descripcion' => 'DCB3',
            'tipo_detalle_id' => $doc_contratado_clasificacion->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Detalle::create([
            'codigo' => 'DCC',
            'nombre' => 'CONCURSO',
            'descripcion' => 'CONCURSO',
            'tipo_detalle_id' => $doc_contratado_modalidad->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Detalle::create([
            'codigo' => 'DCR',
            'nombre' => 'RENOVACION',
            'descripcion' => 'RENOVACION',
            'tipo_detalle_id' => $doc_contratado_modalidad->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Detalle::create([
            'codigo' => 'DCI',
            'nombre' => 'INVITACION',
            'descripcion' => 'INVITACION',
            'tipo_detalle_id' => $doc_contratado_modalidad->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);


        Detalle::create([
            'codigo' => 'DEI',
            'nombre' => 'INVITACION',
            'descripcion' => 'INVITACION',
            'tipo_detalle_id' => $doc_extraordinario_modalidad->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Detalle::create([
            'codigo' => 'DEV',
            'nombre' => 'VISITA',
            'descripcion' => 'VISITA',
            'tipo_detalle_id' => $doc_extraordinario_modalidad->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Detalle::create([
            'codigo' => 'TC',
            'nombre' => 'TC',
            'descripcion' => 'TC',
            'tipo_detalle_id' => $doc_extraordinario_tiempo->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Detalle::create([
            'codigo' => '20',
            'nombre' => '20',
            'descripcion' => '20',
            'tipo_detalle_id' => $doc_extraordinario_tiempo->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Detalle::create([
            'codigo' => '10',
            'nombre' => '10',
            'descripcion' => '10',
            'tipo_detalle_id' => $doc_extraordinario_tiempo->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);


        Detalle::create([
            'codigo' => 'CONCURSO',
            'nombre' => 'CONCURSO',
            'descripcion' => 'CONCURSO',
            'tipo_detalle_id' => $adm_cas_ingreso->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Detalle::create([
            'codigo' => 'CONFIANZA',
            'nombre' => 'CONFIANZA',
            'descripcion' => 'CONFIANZA',
            'tipo_detalle_id' => $adm_cas_ingreso->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        Detalle::create([
            'codigo' => 'P',
            'nombre' => 'PROFECIONAL',
            'descripcion' => 'PROFECIONAL',
            'tipo_detalle_id' => $adm_nombrado_grupo->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Detalle::create([
            'codigo' => 'T',
            'nombre' => 'TECNICO',
            'descripcion' => 'TECNICO',
            'tipo_detalle_id' => $adm_nombrado_grupo->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Detalle::create([
            'codigo' => 'A',
            'nombre' => 'AUXILIAR',
            'descripcion' => 'AUXILIAR',
            'tipo_detalle_id' => $adm_nombrado_grupo->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Detalle::create([
            'codigo' => 'CONCURSO',
            'nombre' => 'CONCURSO',
            'descripcion' => 'CONCURSO',
            'tipo_detalle_id' => $adm_nombrado_ingreso->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Detalle::create([
            'codigo' => 'FF1',
            'nombre' => 'FF1',
            'descripcion' => 'FF1',
            'tipo_detalle_id' => $adm_nombrado_nivel->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Detalle::create([
            'codigo' => 'FF2',
            'nombre' => 'FF2',
            'descripcion' => 'FF2',
            'tipo_detalle_id' => $adm_nombrado_nivel->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Detalle::create([
            'codigo' => 'FF3',
            'nombre' => 'FF3',
            'descripcion' => 'FF3',
            'tipo_detalle_id' => $adm_nombrado_nivel->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Detalle::create([
            'codigo' => 'FF4',
            'nombre' => 'FF4',
            'descripcion' => 'FF4',
            'tipo_detalle_id' => $adm_nombrado_nivel->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Detalle::create([
            'codigo' => 'FF5',
            'nombre' => 'FF5',
            'descripcion' => 'FF5',
            'tipo_detalle_id' => $adm_nombrado_nivel->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Detalle::create([
            'codigo' => 'FF6',
            'nombre' => 'FF6',
            'descripcion' => 'FF6',
            'tipo_detalle_id' => $adm_nombrado_nivel->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Detalle::create([
            'codigo' => 'FF7',
            'nombre' => 'FF7',
            'descripcion' => 'FF7',
            'tipo_detalle_id' => $adm_nombrado_nivel->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Detalle::create([
            'codigo' => 'FF8',
            'nombre' => 'FF8',
            'descripcion' => 'FF8',
            'tipo_detalle_id' => $adm_nombrado_nivel->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Detalle::create([
            'codigo' => 'SPA',
            'nombre' => 'SPA',
            'descripcion' => 'SPA',
            'tipo_detalle_id' => $adm_nombrado_nivel->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Detalle::create([
            'codigo' => 'SPB',
            'nombre' => 'SPB',
            'descripcion' => 'SPB',
            'tipo_detalle_id' => $adm_nombrado_nivel->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Detalle::create([
            'codigo' => 'SPC',
            'nombre' => 'SPC',
            'descripcion' => 'SPC',
            'tipo_detalle_id' => $adm_nombrado_nivel->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Detalle::create([
            'codigo' => 'SPD',
            'nombre' => 'SPD',
            'descripcion' => 'SPD',
            'tipo_detalle_id' => $adm_nombrado_nivel->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Detalle::create([
            'codigo' => 'SPE',
            'nombre' => 'SPE',
            'descripcion' => 'SPE',
            'tipo_detalle_id' => $adm_nombrado_nivel->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Detalle::create([
            'codigo' => 'SPF',
            'nombre' => 'SPF',
            'descripcion' => 'SPF',
            'tipo_detalle_id' => $adm_nombrado_nivel->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Detalle::create([
            'codigo' => 'STA',
            'nombre' => 'STA',
            'descripcion' => 'STA',
            'tipo_detalle_id' => $adm_nombrado_nivel->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Detalle::create([
            'codigo' => 'STB',
            'nombre' => 'STB',
            'descripcion' => 'STB',
            'tipo_detalle_id' => $adm_nombrado_nivel->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Detalle::create([
            'codigo' => 'STC',
            'nombre' => 'STC',
            'descripcion' => 'STC',
            'tipo_detalle_id' => $adm_nombrado_nivel->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Detalle::create([
            'codigo' => 'STD',
            'nombre' => 'STD',
            'descripcion' => 'STD',
            'tipo_detalle_id' => $adm_nombrado_nivel->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Detalle::create([
            'codigo' => 'STE',
            'nombre' => 'STE',
            'descripcion' => 'STE',
            'tipo_detalle_id' => $adm_nombrado_nivel->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Detalle::create([
            'codigo' => 'STF',
            'nombre' => 'STF',
            'descripcion' => 'STF',
            'tipo_detalle_id' => $adm_nombrado_nivel->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Detalle::create([
            'codigo' => 'SAA',
            'nombre' => 'SAA',
            'descripcion' => 'SAA',
            'tipo_detalle_id' => $adm_nombrado_nivel->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Detalle::create([
            'codigo' => 'SAB',
            'nombre' => 'SAB',
            'descripcion' => 'SAB',
            'tipo_detalle_id' => $adm_nombrado_nivel->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Detalle::create([
            'codigo' => 'SAC',
            'nombre' => 'SAC',
            'descripcion' => 'SAC',
            'tipo_detalle_id' => $adm_nombrado_nivel->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Detalle::create([
            'codigo' => 'SAD',
            'nombre' => 'SAD',
            'descripcion' => 'SAD',
            'tipo_detalle_id' => $adm_nombrado_nivel->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Detalle::create([
            'codigo' => 'SAE',
            'nombre' => 'SAE',
            'descripcion' => 'SAE',
            'tipo_detalle_id' => $adm_nombrado_nivel->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Detalle::create([
            'codigo' => 'SAF',
            'nombre' => 'SAF',
            'descripcion' => 'SAF',
            'tipo_detalle_id' => $adm_nombrado_nivel->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        Detalle::create([
            'codigo' => 'P',
            'nombre' => 'PROFECIONAL',
            'descripcion' => 'PROFECIONAL',
            'tipo_detalle_id' => $adm_plazo_grupo->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Detalle::create([
            'codigo' => 'T',
            'nombre' => 'TECNICO',
            'descripcion' => 'TECNICO',
            'tipo_detalle_id' => $adm_plazo_grupo->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Detalle::create([
            'codigo' => 'A',
            'nombre' => 'AUXILIAR',
            'descripcion' => 'AUXILIAR',
            'tipo_detalle_id' => $adm_plazo_grupo->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Detalle::create([
            'codigo' => 'CONCURSO',
            'nombre' => 'CONCURSO',
            'descripcion' => 'CONCURSO',
            'tipo_detalle_id' => $adm_plazo_ingreso->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Detalle::create([
            'codigo' => 'SUPLENCIA',
            'nombre' => 'SUPLENCIA',
            'descripcion' => 'SUPLENCIA',
            'tipo_detalle_id' => $adm_plazo_ingreso->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Detalle::create([
            'codigo' => 'FF1',
            'nombre' => 'FF1',
            'descripcion' => 'FF1',
            'tipo_detalle_id' => $adm_plazo_nivel->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Detalle::create([
            'codigo' => 'FF2',
            'nombre' => 'FF2',
            'descripcion' => 'FF2',
            'tipo_detalle_id' => $adm_plazo_nivel->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Detalle::create([
            'codigo' => 'FF3',
            'nombre' => 'FF3',
            'descripcion' => 'FF3',
            'tipo_detalle_id' => $adm_plazo_nivel->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Detalle::create([
            'codigo' => 'FF4',
            'nombre' => 'FF4',
            'descripcion' => 'FF4',
            'tipo_detalle_id' => $adm_plazo_nivel->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Detalle::create([
            'codigo' => 'FF5',
            'nombre' => 'FF5',
            'descripcion' => 'FF5',
            'tipo_detalle_id' => $adm_plazo_nivel->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Detalle::create([
            'codigo' => 'FF6',
            'nombre' => 'FF6',
            'descripcion' => 'FF6',
            'tipo_detalle_id' => $adm_plazo_nivel->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Detalle::create([
            'codigo' => 'FF7',
            'nombre' => 'FF7',
            'descripcion' => 'FF7',
            'tipo_detalle_id' => $adm_plazo_nivel->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Detalle::create([
            'codigo' => 'FF8',
            'nombre' => 'FF8',
            'descripcion' => 'FF8',
            'tipo_detalle_id' => $adm_plazo_nivel->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Detalle::create([
            'codigo' => 'SPA',
            'nombre' => 'SPA',
            'descripcion' => 'SPA',
            'tipo_detalle_id' => $adm_plazo_nivel->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Detalle::create([
            'codigo' => 'SPB',
            'nombre' => 'SPB',
            'descripcion' => 'SPB',
            'tipo_detalle_id' => $adm_plazo_nivel->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Detalle::create([
            'codigo' => 'SPC',
            'nombre' => 'SPC',
            'descripcion' => 'SPC',
            'tipo_detalle_id' => $adm_plazo_nivel->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Detalle::create([
            'codigo' => 'SPD',
            'nombre' => 'SPD',
            'descripcion' => 'SPD',
            'tipo_detalle_id' => $adm_plazo_nivel->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Detalle::create([
            'codigo' => 'SPE',
            'nombre' => 'SPE',
            'descripcion' => 'SPE',
            'tipo_detalle_id' => $adm_plazo_nivel->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Detalle::create([
            'codigo' => 'SPF',
            'nombre' => 'SPF',
            'descripcion' => 'SPF',
            'tipo_detalle_id' => $adm_plazo_nivel->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Detalle::create([
            'codigo' => 'STA',
            'nombre' => 'STA',
            'descripcion' => 'STA',
            'tipo_detalle_id' => $adm_plazo_nivel->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Detalle::create([
            'codigo' => 'STB',
            'nombre' => 'STB',
            'descripcion' => 'STB',
            'tipo_detalle_id' => $adm_plazo_nivel->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Detalle::create([
            'codigo' => 'STC',
            'nombre' => 'STC',
            'descripcion' => 'STC',
            'tipo_detalle_id' => $adm_plazo_nivel->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Detalle::create([
            'codigo' => 'STD',
            'nombre' => 'STD',
            'descripcion' => 'STD',
            'tipo_detalle_id' => $adm_plazo_nivel->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Detalle::create([
            'codigo' => 'STE',
            'nombre' => 'STE',
            'descripcion' => 'STE',
            'tipo_detalle_id' => $adm_plazo_nivel->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Detalle::create([
            'codigo' => 'STF',
            'nombre' => 'STF',
            'descripcion' => 'STF',
            'tipo_detalle_id' => $adm_plazo_nivel->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Detalle::create([
            'codigo' => 'SAA',
            'nombre' => 'SAA',
            'descripcion' => 'SAA',
            'tipo_detalle_id' => $adm_plazo_nivel->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Detalle::create([
            'codigo' => 'SAB',
            'nombre' => 'SAB',
            'descripcion' => 'SAB',
            'tipo_detalle_id' => $adm_plazo_nivel->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Detalle::create([
            'codigo' => 'SAC',
            'nombre' => 'SAC',
            'descripcion' => 'SAC',
            'tipo_detalle_id' => $adm_plazo_nivel->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Detalle::create([
            'codigo' => 'SAD',
            'nombre' => 'SAD',
            'descripcion' => 'SAD',
            'tipo_detalle_id' => $adm_plazo_nivel->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Detalle::create([
            'codigo' => 'SAE',
            'nombre' => 'SAE',
            'descripcion' => 'SAE',
            'tipo_detalle_id' => $adm_plazo_nivel->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Detalle::create([
            'codigo' => 'SAF',
            'nombre' => 'SAF',
            'descripcion' => 'SAF',
            'tipo_detalle_id' => $adm_plazo_nivel->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        Detalle::create([
            'codigo' => 'TC',
            'nombre' => 'TC',
            'descripcion' => 'TC',
            'tipo_detalle_id' => $otro_jefe_tiempo->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Detalle::create([
            'codigo' => '20',
            'nombre' => '20',
            'descripcion' => '20',
            'tipo_detalle_id' => $otro_jefe_tiempo->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Detalle::create([
            'codigo' => '10',
            'nombre' => '10',
            'descripcion' => '10',
            'tipo_detalle_id' => $otro_jefe_tiempo->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        Detalle::create([
            'codigo' => 'UNICO',
            'nombre' => 'UNICO',
            'descripcion' => 'UNICO',
            'tipo_detalle_id' => $otro_snp_ingreso->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
