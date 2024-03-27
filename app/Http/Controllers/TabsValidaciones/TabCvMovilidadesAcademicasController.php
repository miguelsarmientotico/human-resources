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
use App\Models\CvExpEventoProfesional;
use App\Models\TempGradoEstudio;
use App\Models\Institucion;
use App\Models\TempInfoIdioma;
use App\Models\TempCvExpEventoProfesional;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;

class TabCvMovilidadesAcademicasController extends Controller
{
  public function finalizar(InfoValidacion $info_validacion)
  {
    //$info = TempCvExpEventoProfesional::select('*')
    try {
      $info_validacion->observacion = null;
      $info_validacion->update();
    } catch (\Exception $e) {
    }
    $info_validacion->load('validacion.persona');

    $temp_infos = TempCvExpEventoProfesional::select('*')
      ->where('info_validacion_id', $info_validacion->id)
      ->orderBy('id', 'ASC')
      ->get();

    $infos = CvExpEventoProfesional::select('*')
      ->where('persona_id', $info_validacion->validacion->persona_id)
      ->orderBy('id', 'ASC')
      ->get();

    $index = 0;
    foreach ($infos as $info) {
      if (isset($temp_infos[$index])) {
        CvExpEventoProfesional::updateOrCreate(
          ['id' => $info->id],
          [
            'tipo_actividad' => $temp_infos[$index]->tipo_actividad,
            'tipo_participacion' => $temp_infos[$index]->tipo_participacion,
            'fecha' => $temp_infos[$index]->fecha,
            'archivo_id' => $temp_infos[$index]->archivo_id,
            'financiamiento' => $temp_infos[$index]->financiamiento,
            'denominacion_convenio' => $temp_infos[$index]->denominacion_convenio,
            'institucion' => $temp_infos[$index]->institucion,
            'finalidad' => $temp_infos[$index]->finalidad,
            'resolucion' => $temp_infos[$index]->resolucion,
            'duracion' => $temp_infos[$index]->duracion,
            'participacion' => $temp_infos[$index]->participacion,
            'persona_id' => $info_validacion->validacion->persona_id,
          ]
        );
      } else {
        $info->delete();
      }
      $index++;
    }
    while (isset($temp_infos[$index])) {
      CvExpEventoProfesional::create([
        'tipo_actividad' => $temp_infos[$index]->tipo_actividad,
        'tipo_participacion' => $temp_infos[$index]->tipo_participacion,
        'fecha' => $temp_infos[$index]->fecha,
        'archivo_id' => $temp_infos[$index]->archivo_id,
        'financiamiento' => $temp_infos[$index]->financiamiento,
        'denominacion_convenio' => $temp_infos[$index]->denominacion_convenio,
        'institucion' => $temp_infos[$index]->institucion,
        'finalidad' => $temp_infos[$index]->finalidad,
        'resolucion' => $temp_infos[$index]->resolucion,
        'duracion' => $temp_infos[$index]->duracion,
        'participacion' => $temp_infos[$index]->participacion,
        'persona_id' => $info_validacion->validacion->persona_id,
      ]);
      $index++;
    }
  }
}