<?php

namespace App\Http\Controllers\TabsValidaciones;

use App\Http\Controllers\Controller;
use App\Models\CvExpRegProfesional;
use App\Models\Estudio;
use Illuminate\Http\Request;
use App\Models\Validacione;
use App\Models\InfoValidacion;
use App\Models\TipoValidacione;
use App\Models\TempEstudio;
use App\Models\Grado;
use App\Models\GradoEstudios;
use App\Models\TempGradoEstudio;
use App\Models\Institucion;
use App\Models\TempInfoIdioma;
use App\Models\TempCvExpRegProfesional;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;

class TabCvRegistrosLicenciasController extends Controller
{
  public function finalizar(InfoValidacion $info_validacion)
  {
    //$info = TempCvExpRegProfesional::select('*')
    try {
      $info_validacion->observacion = null;
      $info_validacion->update();
    } catch (\Exception $e) {
    }
    $info_validacion->load('validacion.persona');

    $temp_infos = TempCvExpRegProfesional::select('*')
      ->where('info_validacion_id', $info_validacion->id)
      ->orderBy('id', 'ASC')
      ->get();

    $infos = CvExpRegProfesional::select('*')
      ->where('persona_id', $info_validacion->validacion->persona_id)
      ->orderBy('id', 'ASC')
      ->get();

    $index = 0;
    foreach ($infos as $info) {
      if (isset($temp_infos[$index])) {
        CvExpRegProfesional::updateOrCreate(
          ['id' => $info->id],
          [
            'organizacion' => $temp_infos[$index]->organizacion,
            'nro_registro' => $temp_infos[$index]->nro_registro,
            'estado' => $temp_infos[$index]->estado,
            'colegio_profesional' => $temp_infos[$index]->colegio_profesional,
            'codigo_colegio' => $temp_infos[$index]->codigo_colegio,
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
      CvExpRegProfesional::create([
        'organizacion' => $temp_infos[$index]->organizacion,
        'nro_registro' => $temp_infos[$index]->nro_registro,
        'estado' => $temp_infos[$index]->estado,
        'colegio_profesional' => $temp_infos[$index]->colegio_profesional,
        'codigo_colegio' => $temp_infos[$index]->codigo_colegio,
        'archivo_id' => $temp_infos[$index]->archivo_id,
        'persona_id' => $info_validacion->validacion->persona_id,
      ]);
      $index++;
    }
  }
}