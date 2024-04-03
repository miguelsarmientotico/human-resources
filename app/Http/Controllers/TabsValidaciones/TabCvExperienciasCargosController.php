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
use App\Models\CvExpCargo;
use App\Models\TempGradoEstudio;
use App\Models\Institucion;
use App\Models\TempInfoIdioma;
use App\Models\TempCvExpCargo;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;

class TabCvExperienciasCargosController extends Controller
{
  public function finalizar(InfoValidacion $info_validacion)
  {
    //$info = TempCvExpCargo::select('*')
    try {
      $info_validacion->observacion = null;
      $info_validacion->update();
    } catch (\Exception $e) {
    }
    $info_validacion->load('validacion.persona');

    $temp_infos = TempCvExpCargo::select('*')
      ->where('info_validacion_id', $info_validacion->id)
      ->orderBy('id', 'ASC')
      ->get();

    $infos = CvExpCargo::select('*')
      ->where('persona_id', $info_validacion->validacion->persona_id)
      ->orderBy('id', 'ASC')
      ->get();

    $index = 0;
    foreach ($infos as $info) {
      if (isset($temp_infos[$index])) {
        CvExpCargo::updateOrCreate(
          ['id' => $info->id],
          [
            'institucion' => $temp_infos[$index]->institucion,
            'cargo' => $temp_infos[$index]->cargo,
            'fecha_inicio' => $temp_infos[$index]->fecha_inicio,
            'fecha_fin' => $temp_infos[$index]->fecha_fin,
            'archivo_id' => $temp_infos[$index]->archivo_id,
            'persona_id' => $info_validacion->validacion->persona_id,
          ]
        );
      } else {
        $info->delete();
      }
      $index++;
    }
    while (isset($temp_infos[$index])) {
      CvExpCargo::create([
        'institucion' => $temp_infos[$index]->institucion,
        'cargo' => $temp_infos[$index]->cargo,
        'fecha_inicio' => $temp_infos[$index]->fecha_inicio,
        'fecha_fin' => $temp_infos[$index]->fecha_fin,
        'archivo_id' => $temp_infos[$index]->archivo_id,
        'persona_id' => $info_validacion->validacion->persona_id,
      ]);
      $index++;
    }
  }
}