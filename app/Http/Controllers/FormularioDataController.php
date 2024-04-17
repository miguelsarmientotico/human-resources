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
use App\Models\TempCvExpCargo;
use App\Models\TempCvExpDocencia;
use App\Models\TempCvExpEventoProfesional;
use App\Models\TempCvExpEventoSocial;
use App\Models\TempCvExpExterna;
use App\Models\TempCvExpMembresia;
use App\Models\TempCvExpPublicacion;
use App\Models\TempCvExpReconocimiento;
use App\Models\TempCvExpRegProfesional;
use App\Models\TempDocumentoIdentidad;
use App\Models\TempEstudio;
use App\Models\TempGradoEstudio;
use App\Models\TempInfoAnexo;
use App\Models\TempInfoDireccion;
use App\Models\TempInfoDiscapacidad;
use App\Models\TempInfoFamiliar;
use App\Models\TempInfoIdioma;
use App\Models\TempInfoNumero;
use App\Models\TempInfoTics;
use App\Models\TempInfoVacuna;
use App\Models\TempPersona;

class FormularioDataController extends Controller
{
  public function findHistorialByValidacion(Validacion $validacion)
  {
    $info = EstadoValidacione::select('*')
      ->where('validacion_id', $validacion->id)
      ->with('user')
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
    } elseif ($formulario === 'datos_capacitaciones') {
      return $this->infoCapacitaciones($info_validacion);
    } elseif ($formulario === 'datos_anexos') {
      return $this->infoAnexos($info_validacion);
    } elseif ($formulario === 'datos_direcciones') {
      return $this->infoDirecciones($info_validacion);
    } elseif ($formulario === 'experiencias_docentes') {
      return $this->infoExperienciasDocentes($info_validacion);
    } elseif ($formulario === 'experiencias_cargos') {
      return $this->infoExperienciasCargos($info_validacion);
    } elseif ($formulario === 'licencias_profesionales') {
      return $this->infoLicenciasProfesionales($info_validacion);
    } elseif ($formulario === 'reconocimientos_honores') {
      return $this->infoReconocimientosHonores($info_validacion);
    } elseif ($formulario === 'actividades_investigaciones') {
      return $this->infoActividadesInvestigaciones($info_validacion);
    } elseif ($formulario === 'datos_publicaciones') {
      return $this->infoDatosPublicaciones($info_validacion);
    } elseif ($formulario === 'movilidades_academicas') {
      return $this->infoMovilidadesAcademicas($info_validacion);
    } elseif ($formulario === 'experiencias_externas') {
      return $this->infoExperienciasExternas($info_validacion);
    } elseif ($formulario === 'datos_membresias') {
      return $this->infoDatosMembresias($info_validacion);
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
      ->with('idioma', 'documento_legajo.archivo')
      ->get();
    $temp_info_discapacidades = TempInfoDiscapacidad::select('*')
      ->where('info_validacion_id', $info_validacion->id)
      ->with('tipo_discapacidad', 'documento_legajo.archivo')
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
      ->with('grado', 'institucion', 'documento_legajo.archivo')
      ->get();
    return $info;
  }
  public function infoGradosAcademicos(InfoValidacion $info_validacion)
  {
    $info = TempGradoEstudio::select('*')
      ->where('info_validacion_id', $info_validacion->id)
      ->with('grado', 'institucion', 'documento_legajo.archivo')
      ->get();
    return $info;
  }
  public function infoDatosFamiliares(InfoValidacion $info_validacion)
  {
    $info = TempInfoFamiliar::select('*')
      ->where('info_validacion_id', $info_validacion->id)
      ->with('familiar_persona.info_numeros', 'tipo_familia', 'documento_legajo.archivo')
      ->get();
    return $info;
  }
  public function infoDatosVacunacion(InfoValidacion $info_validacion)
  {
    $info = TempInfoVacuna::select('*')
      ->where('info_validacion_id', $info_validacion->id)
      ->with('tipo_vacuna', 'documento_legajo.archivo')
      ->get();
    return $info;
  }
  public function infoCapacitaciones(InfoValidacion $info_validacion)
  {
    $info = TempInfoTics::select('*')
      ->where('info_validacion_id', $info_validacion->id)
      ->with('pais_estudio', 'centro_estudio', 'documento_legajo.archivo')
      ->get();
    return $info;
  }
  public function infoAnexos(InfoValidacion $info_validacion)
  {
    $info = TempInfoAnexo::select('*')
      ->where('info_validacion_id', $info_validacion->id)
      ->with('documento_cv.archivo', 'documento_fotografia.archivo')
      ->first();
    return $info;
  }
  public function infoDirecciones(InfoValidacion $info_validacion)
  {
    $info = TempInfoDireccion::select('*')
      ->where('info_validacion_id', $info_validacion->id)
      ->with('ubigeo_info.ubigeo_parent.ubigeo_parent')
      ->get();
    $ubicacion_dni = $info->first(function ($direccion) {
      return $direccion->tipo === 'D';
    });

    $pais = null;
    $region = null;
    $provincia = null;
    $distrito = null;

    if ($ubicacion_dni->ubigeo_info) {
      $distrito = $ubicacion_dni->ubigeo_info;
      $provincia = $distrito->ubigeo_parent;
      $region = $provincia->ubigeo_parent;
      $distrito = $distrito->description;
      $provincia = $provincia->description;
      $region = $region->description;
    } else {
      $pais = $ubicacion_dni->ubigeo_id;
      $pais = $pais->description;
    }
    $direccion_dni = [
      "pais" => $pais,
      "region" => $region,
      "provincia" => $provincia,
      "distrito" => $distrito,
      "distrito" => $distrito,
      "direccion" => $ubicacion_dni->direccion,
      "referencia" => $ubicacion_dni->referencia,
    ];

    $ubicacion_nacimiento = $info->first(function ($direccion) {
      return $direccion->tipo === 'N';
    });

    $pais = null;
    $region = null;
    $provincia = null;
    $distrito = null;

    if ($ubicacion_nacimiento->ubigeo_info) {
      $distrito = $ubicacion_nacimiento->ubigeo_info;
      $provincia = $distrito->ubigeo_parent;
      $region = $provincia->ubigeo_parent;
      $distrito = $distrito->description;
      $provincia = $provincia->description;
      $region = $region->description;
    } else {
      $pais = $ubicacion_nacimiento->ubigeo_id;
      $pais = $pais->description;
    }
    $direccion_nacimiento = [
      "pais" => $pais,
      "region" => $region,
      "provincia" => $provincia,
      "distrito" => $distrito,
      "distrito" => $distrito,
      "direccion" => $ubicacion_nacimiento->direccion,
      "referencia" => $ubicacion_nacimiento->referencia,
    ];

    $ubicacion_actual = $info->first(function ($direccion) {
      return $direccion->tipo === 'U';
    });

    $pais = null;
    $region = null;
    $provincia = null;
    $distrito = null;

    if ($ubicacion_actual->ubigeo_info) {
      $distrito = $ubicacion_actual->ubigeo_info;
      $provincia = $distrito->ubigeo_parent;
      $region = $provincia->ubigeo_parent;
      $distrito = $distrito->description;
      $provincia = $provincia->description;
      $region = $region->description;
    } else {
      $pais = $ubicacion_actual->ubigeo_id;
      $pais = $pais->description;
    }
    $direccion_actual = [
      "pais" => $pais,
      "region" => $region,
      "provincia" => $provincia,
      "distrito" => $distrito,
      "distrito" => $distrito,
      "direccion" => $ubicacion_actual->direccion,
      "referencia" => $ubicacion_actual->referencia,
    ];

    return [
      "direccion_dni" => $direccion_dni,
      "direccion_nacimiento" => $direccion_nacimiento,
      "direccion_actual" => $direccion_actual,
    ];
  }
  public function infoExperienciasDocentes(InfoValidacion $info_validacion)
  {
    $info = TempCvExpDocencia::select('*')
      ->where('info_validacion_id', $info_validacion->id)
      ->get();
    return $info;
  }
  public function infoExperienciasCargos(InfoValidacion $info_validacion)
  {
    $info = TempCvExpCargo::select('*')
      ->where('info_validacion_id', $info_validacion->id)
      ->get();
    return $info;
  }
  public function infoLicenciasProfesionales(InfoValidacion $info_validacion)
  {
    $info = TempCvExpRegProfesional::select('*')
      ->where('info_validacion_id', $info_validacion->id)
      ->get();
    return $info;
  }
  public function infoReconocimientosHonores(InfoValidacion $info_validacion)
  {
    $info = TempCvExpReconocimiento::select('*')
      ->where('info_validacion_id', $info_validacion->id)
      ->get();
    return $info;
  }
  public function infoActividadesInvestigaciones(InfoValidacion $info_validacion)
  {
    $info = TempCvExpEventoSocial::select('*')
      ->where('info_validacion_id', $info_validacion->id)
      ->get();
    return $info;
  }
  public function infoDatosPublicaciones(InfoValidacion $info_validacion)
  {
    $info = TempCvExpPublicacion::select('*')
      ->where('info_validacion_id', $info_validacion->id)
      ->get();
    return $info;
  }
  public function infoMovilidadesAcademicas(InfoValidacion $info_validacion)
  {
    ////TempCvExpPublicacion
    $info = TempCvExpEventoProfesional::select('*')
      ->where('info_validacion_id', $info_validacion->id)
      ->get();
    return $info;
    return [];
  }
  public function infoExperienciasExternas(InfoValidacion $info_validacion)
  {
    $info = TempCvExpExterna::select('*')
      ->where('info_validacion_id', $info_validacion->id)
      ->get();
    return $info;
  }
  public function infoDatosMembresias(InfoValidacion $info_validacion)
  {
    $info = TempCvExpMembresia::select('*')
      ->where('info_validacion_id', $info_validacion->id)
      ->get();
    return $info;
  }
}
