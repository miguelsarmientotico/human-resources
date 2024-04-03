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
use App\Models\InfoAnexo;
use App\Models\TempGradoEstudio;
use App\Models\Institucion;
use App\Models\TempInfoAnexo;
use App\Models\TempInfoIdioma;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;

class TabDatosAnexosController extends Controller
{
  public function finalizar(InfoValidacion $info_validacion)
  {
    try {
      $info_validacion->observacion = null;
      $info_validacion->update();
    } catch (\Exception $e) {
    }
    $info_validacion->load('validacion.persona');
    $validacion = Validacione::select('*')
      ->where('id', $info_validacion->validacion_id)
      ->with('persona')
      ->first();

    $temp_info_anexo = TempInfoAnexo::select('*')
      ->where('info_validacion_id', $info_validacion->id)
      ->first();

    $info_anexo = InfoAnexo::select('*')
      ->where('persona_id', $validacion->persona->id)
      ->first();

    if($info_anexo){
        InfoAnexo::updateOrCreate(
          ['id' => $info_anexo->id],
          [
            'documento_cv_id' => $temp_info_anexo->documento_cv_id,
            'documento_fotografia_id' => $temp_info_anexo->documento_fotografia_id,
            'documento_partida_id' => $temp_info_anexo->documento_partida_id,
            'persona_id' => $temp_info_anexo->persona_id,
          ]
        );
    }
    else{
        InfoAnexo::create(
          [
            'documento_cv_id' => $temp_info_anexo->documento_cv_id,
            'documento_fotografia_id' => $temp_info_anexo->documento_fotografia_id,
            'documento_partida_id' => $temp_info_anexo->documento_partida_id,
            'persona_id' => $temp_info_anexo->persona_id,
          ]
        );
    }
  }
}
