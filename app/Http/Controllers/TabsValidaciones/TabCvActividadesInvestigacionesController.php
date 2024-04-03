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
use App\Models\CvExpEventoSocial;
use App\Models\TempGradoEstudio;
use App\Models\Institucion;
use App\Models\TempInfoIdioma;
use App\Models\TempCvExpEventoSocial;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;

class TabCvActividadesInvestigacionesController extends Controller
{
  public function finalizar(InfoValidacion $info_validacion)
  {
    //$info = TempCvExpEventoSocial::select('*')
    try {
      $info_validacion->observacion = null;
      $info_validacion->update();
    } catch (\Exception $e) {
    }
    $info_validacion->load('validacion.persona');

    $temp_infos = TempCvExpEventoSocial::select('*')
      ->where('info_validacion_id', $info_validacion->id)
      ->orderBy('id', 'ASC')
      ->get();

    $infos = CvExpEventoSocial::select('*')
      ->where('persona_id', $info_validacion->validacion->persona_id)
      ->orderBy('id', 'ASC')
      ->get();

    $index = 0;
    foreach ($infos as $info) {
      if (isset($temp_infos[$index])) {
        CvExpEventoSocial::updateOrCreate(
          ['id' => $info->id],
          [
            'tipo_actividad' => $temp_infos[$index]->tipo_actividad,
            'tipo_participacion' => $temp_infos[$index]->tipo_participacion,
            'fecha' => $temp_infos[$index]->fecha,
            'archivo_id' => $temp_infos[$index]->archivo_id,
            'linea_investigacion' => $temp_infos[$index]->linea_investigacion,
            'docente_investigador' => $temp_infos[$index]->docente_investigador,
            'docente_renacyt' => $temp_infos[$index]->docente_renacyt,
            'codigo_registro' => $temp_infos[$index]->codigo_registro,
            'nivel' => $temp_infos[$index]->nivel,
            'asesor_tesis' => $temp_infos[$index]->asesor_tesis,
            'proyecto_investigacion' => $temp_infos[$index]->proyecto_investigacion,
            'produccion_cientifica' => $temp_infos[$index]->produccion_cientifica,
            'registro_propiedad_intelectual' => $temp_infos[$index]->registro_propiedad_intelectual,
            'patente_producto' => $temp_infos[$index]->patente_producto,
            'universidad' => $temp_infos[$index]->universidad,
            'titulo' => $temp_infos[$index]->titulo,
            'tesista' => $temp_infos[$index]->tesista,
            'linea_academica_profesional' => $temp_infos[$index]->linea_academica_profesional,
            'tipo_programa' => $temp_infos[$index]->tipo_programa,
            'fecha_aceptacion' => $temp_infos[$index]->fecha_aceptacion,
            'area_investigacion' => $temp_infos[$index]->area_investigacion,
            'investigador_principal' => $temp_infos[$index]->investigador_principal,
            'otros_investigador' => $temp_infos[$index]->otros_investigador,
            'entidad_financia' => $temp_infos[$index]->entidad_financia,
            'fecha_inicio' => $temp_infos[$index]->fecha_inicio,
            'fecha_fin' => $temp_infos[$index]->fecha_fin,
            'tipo_produccion' => $temp_infos[$index]->tipo_produccion,
            'primer_autor_editor' => $temp_infos[$index]->primer_autor_editor,
            'fecha_publicacion' => $temp_infos[$index]->fecha_publicacion,
            'editorial' => $temp_infos[$index]->editorial,
            'tipo_propiedad_intelectual' => $temp_infos[$index]->tipo_propiedad_intelectual,
            'titulo_propiedad_intelectual' => $temp_infos[$index]->titulo_propiedad_intelectual,
            'pais_registro' => $temp_infos[$index]->pais_registro,
            'tipo_desarrollo' => $temp_infos[$index]->tipo_desarrollo,
            'denominacion' => $temp_infos[$index]->denominacion,
            'persona_id' => $info_validacion->validacion->persona_id,
          ]
        );
      } else {
        $info->delete();
      }
      $index++;
    }
    while (isset($temp_infos[$index])) {
      CvExpEventoSocial::create([
        'tipo_actividad' => $temp_infos[$index]->tipo_actividad,
        'tipo_participacion' => $temp_infos[$index]->tipo_participacion,
        'fecha' => $temp_infos[$index]->fecha,
        'archivo_id' => $temp_infos[$index]->archivo_id,
        'linea_investigacion' => $temp_infos[$index]->linea_investigacion,
        'docente_investigador' => $temp_infos[$index]->docente_investigador,
        'docente_renacyt' => $temp_infos[$index]->docente_renacyt,
        'codigo_registro' => $temp_infos[$index]->codigo_registro,
        'nivel' => $temp_infos[$index]->nivel,
        'asesor_tesis' => $temp_infos[$index]->asesor_tesis,
        'proyecto_investigacion' => $temp_infos[$index]->proyecto_investigacion,
        'produccion_cientifica' => $temp_infos[$index]->produccion_cientifica,
        'registro_propiedad_intelectual' => $temp_infos[$index]->registro_propiedad_intelectual,
        'patente_producto' => $temp_infos[$index]->patente_producto,
        'universidad' => $temp_infos[$index]->universidad,
        'titulo' => $temp_infos[$index]->titulo,
        'tesista' => $temp_infos[$index]->tesista,
        'linea_academica_profesional' => $temp_infos[$index]->linea_academica_profesional,
        'tipo_programa' => $temp_infos[$index]->tipo_programa,
        'fecha_aceptacion' => $temp_infos[$index]->fecha_aceptacion,
        'area_investigacion' => $temp_infos[$index]->area_investigacion,
        'investigador_principal' => $temp_infos[$index]->investigador_principal,
        'otros_investigador' => $temp_infos[$index]->otros_investigador,
        'entidad_financia' => $temp_infos[$index]->entidad_financia,
        'fecha_inicio' => $temp_infos[$index]->fecha_inicio,
        'fecha_fin' => $temp_infos[$index]->fecha_fin,
        'tipo_produccion' => $temp_infos[$index]->tipo_produccion,
        'primer_autor_editor' => $temp_infos[$index]->primer_autor_editor,
        'fecha_publicacion' => $temp_infos[$index]->fecha_publicacion,
        'editorial' => $temp_infos[$index]->editorial,
        'tipo_propiedad_intelectual' => $temp_infos[$index]->tipo_propiedad_intelectual,
        'titulo_propiedad_intelectual' => $temp_infos[$index]->titulo_propiedad_intelectual,
        'pais_registro' => $temp_infos[$index]->pais_registro,
        'tipo_desarrollo' => $temp_infos[$index]->tipo_desarrollo,
        'denominacion' => $temp_infos[$index]->denominacion,
        'persona_id' => $info_validacion->validacion->persona_id,
      ]);
      $index++;
    }
  }
}