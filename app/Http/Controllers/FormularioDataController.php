<?php

namespace App\Http\Controllers;

use App\Models\Validacione;
use App\Models\Persona;
use Illuminate\Http\Request;
use App\Models\Validacion;
use App\Models\InfoValidacion;
use App\Models\TipoValidacione;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;
use App\Jobs\EncolarObservacion;
use App\Jobs\EncolarValidacion;
use App\Models\EstadoValidacione;
use App\Models\TempDocumentoIdentidad;
use App\Models\TempEstudio;
use App\Models\TempGradoEstudio;
use App\Models\TempInfoDiscapacidad;
use App\Models\TempInfoFamiliar;
use App\Models\TempInfoIdioma;
use App\Models\TempInfoNumero;
use App\Models\TempInfoVacuna;
use App\Models\TempPersona;

class FormularioDataController extends Controller
{
  public function findHistorialByValidacion(Validacion $validacion)
  {
    $info = EstadoValidacione::select('*')
      ->where('validacion_id', $validacion->id)
      ->get();
    return $info;
  }

  public function updateEstadoByInfoValidacion(InfoValidacion $info_validacion, Request $request)
  {
    if ($request->estado === 'Completo') {
      InfoValidacion::updateOrCreate(
        ['id' => $info_validacion->id],
        ['estado_id' => 1]
      );
    } elseif ($request->estado === 'Incompleto') {
      InfoValidacion::updateOrCreate(
        ['id' => $info_validacion->id],
        ['estado_id' => 2]
      );
    }
  }

  public function updateObservacionByInfoValidacion(InfoValidacion $info_validacion, Request $request)
  {
    $info_validacion = InfoValidacion::updateOrCreate(
      ['id' => $info_validacion->id],
      ['observacion' => $request->observacion]
    );
    return $info_validacion;
  }

  public function findInfoByInfoValidacion(InfoValidacion $info_validacion, Request $request)
  {
    $formulario = $request->formulario;
    if ($formulario === 'datos_personales') {
      return $this->infoDatosPersonales($info_validacion);
    } elseif ($formulario === 'documento_identidades') {
      return $this->infoDocumentoIdentidades($info_validacion);
    } elseif ($formulario === 'idioma_discapacidades') {
      return $this->infoIdiomasDiscapacidades($info_validacion);
    } elseif ($formulario === 'estudios_realizados') {
      return $this->infoEstudiosRealizados($info_validacion);
    } elseif ($formulario === 'grados_academicos') {
      return $this->infoGradosAcademicos($info_validacion);
    } elseif ($formulario === 'datos_familiares') {
      return $this->infoDatosFamiliares($info_validacion);
    } elseif ($formulario === 'datos_vacunaciones') {
      return $this->infoDatosVacunacion($info_validacion);
    }
  }
  public function infoDatosPersonales(InfoValidacion $info_validacion)
  {
    $temp_persona = TempPersona::select('*')
      ->where('info_validacion_id', $info_validacion->id)
      ->first();
    $temp_info_numeros = TempInfoNumero::select('*')
      ->where('info_validacion_id', $info_validacion->id)
      ->orderBy('id', 'ASC')
      ->get();
    $info = [
      'persona' => $temp_persona,
      'numeros' => $temp_info_numeros,
    ];
    return $info;
  }
  public function infoDocumentoIdentidades(InfoValidacion $info_validacion)
  {
    $info = TempDocumentoIdentidad::select('*')
      ->where('info_validacion_id', $info_validacion->id)
      ->with('tipo_documento', 'documento_legajo.archivo')
      ->get();
    return $info;
  }
  public function infoIdiomasDiscapacidades(InfoValidacion $info_validacion)
  {
    $temp_info_idiomas = TempInfoIdioma::select('*')
      ->where('info_validacion_id', $info_validacion->id)
      ->get();
    $temp_info_discapacidades = TempInfoDiscapacidad::select('*')
      ->where('info_validacion_id', $info_validacion->id)
      ->get();
    $info = [
      'idiomas' => $temp_info_idiomas,
      'discapacidades' => $temp_info_discapacidades,
    ];
    return $info;
  }
  public function infoEstudiosRealizados(InfoValidacion $info_validacion)
  {
    $info = TempEstudio::select('*')
      ->where('info_validacion_id', $info_validacion->id)
      ->get();
    return $info;
  }
  public function infoGradosAcademicos(InfoValidacion $info_validacion)
  {
    $info = TempGradoEstudio::select('*')
      ->where('info_validacion_id', $info_validacion->id)
      ->get();
    return $info;
  }
  public function infoDatosFamiliares(InfoValidacion $info_validacion)
  {
    $info = TempInfoFamiliar::select('*')
      ->where('info_validacion_id', $info_validacion->id)
      ->get();
    return $info;
  }
  public function infoDatosVacunacion(InfoValidacion $info_validacion)
  {
    $info = TempInfoVacuna::select('*')
      ->where('info_validacion_id', $info_validacion->id)
      ->get();
    return $info;
  }
}
