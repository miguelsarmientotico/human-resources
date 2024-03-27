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
use App\Models\CvExpPublicacion;
use App\Models\TempGradoEstudio;
use App\Models\Institucion;
use App\Models\TempCvExpPublicacion;
use App\Models\TempInfoIdioma;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;

class TabCvDatosPublicacionesController extends Controller
{
  public function finalizar(InfoValidacion $info_validacion)
  {
    //$info = TempCvExpPublicacion::select('*')
    try {
      $info_validacion->observacion = null;
      $info_validacion->update();
    } catch (\Exception $e) {
    }
    $info_validacion->load('validacion.persona');

    $temp_infos = TempCvExpPublicacion::select('*')
      ->where('info_validacion_id', $info_validacion->id)
      ->orderBy('id', 'ASC')
      ->get();

    $infos = CvExpPublicacion::select('*')
      ->where('persona_id', $info_validacion->validacion->persona_id)
      ->orderBy('id', 'ASC')
      ->get();

    $index = 0;
    foreach ($infos as $info) {
      if (isset($temp_infos[$index])) {
        CvExpPublicacion::updateOrCreate(
          ['id' => $info->id],
          [
            'titulo' => $temp_infos[$index]->titulo,
            'co_autores' => $temp_infos[$index]->co_autores,
            'DOI_URL' => $temp_infos[$index]->DOI_URL,
            'tipo_publicacion' => $temp_infos[$index]->tipo_publicacion,
            'fecha' => $temp_infos[$index]->fecha,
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
      CvExpPublicacion::create([
        'titulo' => $temp_infos[$index]->titulo,
        'co_autores' => $temp_infos[$index]->co_autores,
        'DOI_URL' => $temp_infos[$index]->DOI_URL,
        'tipo_publicacion' => $temp_infos[$index]->tipo_publicacion,
        'fecha' => $temp_infos[$index]->fecha,
        'archivo_id' => $temp_infos[$index]->archivo_id,
        'persona_id' => $info_validacion->validacion->persona_id,
      ]);
      $index++;
    }
  }
}