<?php

namespace App\Http\Controllers\TabsValidaciones;

use App\Http\Controllers\Controller;
use App\Models\Estudio;
use Illuminate\Http\Request;
use App\Models\Validacione;
use App\Models\InfoValidacion;
use App\Models\TipoValidacione;
use App\Models\TempEstudio;
use App\Models\Grado;
use App\Models\GradoEstudios;
use App\Models\InfoTics;
use App\Models\TempGradoEstudio;
use App\Models\Institucion;
use App\Models\TempInfoIdioma;
use App\Models\TempInfoTics;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;

class TabDatosCapacitacionesController extends Controller
{
  public function finalizar(InfoValidacion $info_validacion)
  {
    try {
      $info_validacion->observacion = null;
      $info_validacion->update();
    } catch (\Exception $e) {
    }
    $info_validacion->load('validacion.persona');

    $temp_info_tics = TempInfoTics::select('*')
      ->where('info_validacion_id', $info_validacion->id)
      ->orderBy('id', 'ASC')
      ->get();

    $info_tics = InfoTics::select('*')
      ->where('persona_id', $info_validacion->validacion->persona_id)
      ->orderBy('id', 'ASC')
      ->get();

    $index = 0;
    foreach ($info_tics as $info_tic) {
      if (isset($temp_info_tics[$index])) {
        InfoTics::updateOrCreate(
          ['id' => $info_tic->id],
          [
            'documento_legajo_id' => $temp_info_tics[$index]->documento_legajo_id,
            'persona_id' => $temp_info_tics[$index]->persona_id,
            'denominacion' => $temp_info_tics[$index]->denominacion,
            'tipo_tics' => $temp_info_tics[$index]->tipo_tics,
            'nivel_tics' => $temp_info_tics[$index]->nivel_tics,
            'certificado' => $temp_info_tics[$index]->certificado,
            'centro_estudio_id' => $temp_info_tics[$index]->centro_estudio_id,
            'pais_estudio_id' => $temp_info_tics[$index]->pais_estudio_id,
            'creditos' => $temp_info_tics[$index]->creditos,
            'nro_horas' => $temp_info_tics[$index]->nro_horas,
            'fecha_inicio' => $temp_info_tics[$index]->fecha_inicio,
            'fecha_fin' => $temp_info_tics[$index]->fecha_fin,
            'fecha_emision' => $temp_info_tics[$index]->fecha_emision,
          ]
        );
      } else {
        $info_tic->delete();
      }
      $index++;
    }
    while (isset($temp_info_tics[$index])) {
      InfoTics::create([
        'documento_legajo_id' => $temp_info_tics[$index]->documento_legajo_id,
        'persona_id' => $temp_info_tics[$index]->persona_id,
        'denominacion' => $temp_info_tics[$index]->denominacion,
        'tipo_tics' => $temp_info_tics[$index]->tipo_tics,
        'nivel_tics' => $temp_info_tics[$index]->nivel_tics,
        'certificado' => $temp_info_tics[$index]->certificado,
        'centro_estudio_id' => $temp_info_tics[$index]->centro_estudio_id,
        'pais_estudio_id' => $temp_info_tics[$index]->pais_estudio_id,
        'creditos' => $temp_info_tics[$index]->creditos,
        'nro_horas' => $temp_info_tics[$index]->nro_horas,
        'fecha_inicio' => $temp_info_tics[$index]->fecha_inicio,
        'fecha_fin' => $temp_info_tics[$index]->fecha_fin,
        'fecha_emision' => $temp_info_tics[$index]->fecha_emision,
      ]);
      $index++;
    }
  }
}
