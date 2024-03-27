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
use App\Models\CvExpMembresia;
use App\Models\TempGradoEstudio;
use App\Models\Institucion;
use App\Models\TempInfoIdioma;
use App\Models\TempCvExpMembresia;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;

class TabCvDatosMembresias extends Controller
{
  public function finalizar(InfoValidacion $info_validacion)
  {
    //$info = TempCvExpMembresia::select('*')
    try {
      $info_validacion->observacion = null;
      $info_validacion->update();
    } catch (\Exception $e) {
    }
    $info_validacion->load('validacion.persona');

    $temp_infos = TempCvExpMembresia::select('*')
      ->where('info_validacion_id', $info_validacion->id)
      ->orderBy('id', 'ASC')
      ->get();

    $infos = CvExpMembresia::select('*')
      ->where('persona_id', $info_validacion->validacion->persona_id)
      ->orderBy('id', 'ASC')
      ->get();

    $index = 0;
    foreach ($infos as $info) {
      if (isset($temp_infos[$index])) {
        CvExpMembresia::updateOrCreate(
          ['id' => $info->id],
          [
            'organizacion' => $temp_infos[$index]->organizacion,
            'pais' => $temp_infos[$index]->pais,
            'estado' => $temp_infos[$index]->estado,
            'codigo_afiliacion' => $temp_infos[$index]->codigo_afiliacion,
            'anio_suscripcion' => $temp_infos[$index]->anio_suscripcion,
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
      CvExpMembresia::create([
        'organizacion' => $temp_infos[$index]->organizacion,
        'pais' => $temp_infos[$index]->pais,
        'estado' => $temp_infos[$index]->estado,
        'codigo_afiliacion' => $temp_infos[$index]->codigo_afiliacion,
        'anio_suscripcion' => $temp_infos[$index]->anio_suscripcion,
        'archivo_id' => $temp_infos[$index]->archivo_id,
        'persona_id' => $info_validacion->validacion->persona_id,
      ]);
      $index++;
    }
  }
}