<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Persona;
use App\Models\Validacion;
use App\Models\InfoDireccion;
use App\Models\TempPersona;
use App\Models\InfoValidacion;
use App\Models\TipoValidacion;
use App\Models\TempPersonaFamilia;
use App\Models\InfoDiscapacidad;
use App\Models\Estudio;
use App\Models\Familia;
use App\Models\InfoIdioma;
use App\Models\InfoVacuna;
use App\Models\TempInfoDireccion;
use App\Models\TempDocumentoIdentidad;
use App\Models\TempInfoDiscapacidad;
use App\Models\TempEstudio;
use App\Models\TempInfoFamiliar;
use App\Models\TempInfoIdioma;
use App\Models\TempInfoVacuna;
use App\Models\DocumentoIdentidad;
use App\Models\UsersValidacionesAtencion;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;

class TemporalesController extends Controller
{
  public function CrearTempPersona(Persona $finduser,$info_validacion_id){
    // $finduser = Persona::where('correo_institucional',$correo_institucional)->first();
    if($finduser){
        $temp_personas =  new TempPersona();
        $temp_personas->info_validacion_id =  $info_validacion_id;
        $temp_personas->observaciones = "undefined";
        $temp_personas->estado = "ND";
        $temp_personas->nombres = $finduser->nombres;
        $temp_personas->apellido_paterno = $finduser->apellido_paterno;
        $temp_personas->apellido_materno = $finduser->apellido_materno;
        $temp_personas->nacionalidad = $finduser->nacionalidad;
        $temp_personas->fecha_nacimiento = $finduser->fecha_nacimiento;
        $temp_personas->correo_institucional = $finduser->correo_institucional;
        $temp_personas->correo_principal = $finduser->correo_principal;
        $temp_personas->grupo_sanguineo = trim($finduser->grupo_sanguineo);
        $temp_personas->path = $finduser->path;
        $temp_personas->sexo = $finduser->sexo;
        $temp_personas->estado_civil = $finduser->estado_civil;
        if($temp_personas->save())
          \Log::info("Persona Creada");
    }
    return  $finduser;
  }

  public function CrearTempDocumentoIdentidad(Persona $finduser,$info_validacion_id){
    // $finduser = Persona::where('correo_institucional',$correo_institucional)->first();
    $list_documento= DocumentoIdentidad::where('persona_id',$finduser->id)->get();
    if($list_documento){
        foreach ($list_documento as $key => $documento_persona){
            $temp_documento = new TempDocumentoIdentidad();
            $temp_documento->info_validacion_id = $info_validacion_id;
            $temp_documento->observaciones="undefined";
            $temp_documento->estado = "ND";
            $temp_documento->tipo_documento_id =$documento_persona->tipo_documento_id;
            $temp_documento->numero_documento = $documento_persona->numero_documento;
            $temp_documento->servicio_militar = $documento_persona->servicio_militar;
            $temp_documento->arma_militar = $documento_persona->arma_militar;
            $temp_documento->clase_militar = $documento_persona->clase_militar;
            $temp_documento->grado_militar = $documento_persona->grado_militar;
            $temp_documento->persona_id = $documento_persona->persona_id;
            $temp_documento->fecha_vencimiento = $documento_persona->fecha_vencimiento;
            $temp_documento->es_principal = $documento_persona->es_principal;
            $temp_documento->categoria_licencia= $documento_persona->categoria_licencia;
            // $temp_documento->save();
            if($temp_documento->save())
              \Log::info("Documento Creado");
          }
    }
  }

  public function CrearTempUbicacion(Persona $finduser,$info_validacion_id){
    $list_ubicacion= InfoDireccion::where('persona_id',$finduser->id)->get();
    \Log::info($list_ubicacion);
    if($list_ubicacion->count()!=0){
        foreach ($list_ubicacion as $key => $ubicacion){
            $temp_direccion = new TempInfoDireccion();
            $temp_direccion->info_validacion_id = $info_validacion_id;
            $temp_direccion->observaciones="undefined";
            $temp_direccion->estado = "ND";
            $temp_direccion->ubigeo_id = $ubicacion->ubigeo_id;
            $temp_direccion->direccion = $ubicacion->direccion;
            $temp_direccion->referencia = $ubicacion->referencia;
            $temp_direccion->tipo = $ubicacion->tipo;
            $temp_direccion->persona_id = $ubicacion->persona_id;
            // $temp_direccion->save();
            if($temp_direccion->save())
              \Log::info("Ubicacion Creada");
          }
    }else{
      \Log::info("No hay Ubicación");
    }
  }

  public function CreateTempDiscapacidadesIdiomas(Persona $finduser, $info_validacion_id){
    $list_idioma= InfoIdioma::where('persona_id',$finduser->id)->get();
    if($list_idioma->count()!=0){
        foreach ($list_idioma as $key => $idioma){
            $temp_idioma = new TempInfoIdioma();
            $temp_idioma->info_validacion_id = $info_validacion_id;
            $temp_idioma->observaciones="undefined";
            $temp_idioma->estado = "ND";
            $temp_idioma->idioma_id = $idioma->idioma_id;
            $temp_idioma->es_principal = $idioma->es_principal;
            $temp_idioma->nivel_conversacion = $idioma->nivel_conversacion;
            $temp_idioma->nivel_escritura = $idioma->nivel_escritura;
            $temp_idioma->persona_id = $idioma->persona_id;
            $temp_idioma->documento_legajo_id = $idioma->documento_legajo_id;
            // $temp_idioma->save();
            if($temp_idioma->save())
              \Log::info("Idioma Creado");
        }
    }

    $list_discapacidades= InfoDiscapacidad::where('persona_id',$finduser->id)->get();
    if($list_discapacidades->count()!=0){
        foreach ($list_discapacidades as $key => $discapacidade){
            $temp_discapacidade = new TempInfoDiscapacidad();
            $temp_discapacidade->info_validacion_id = $info_validacion_id;
            $temp_discapacidade->observaciones="undefined";
            $temp_discapacidade->estado = "ND";
            $temp_discapacidade->tipo_discapacidad_id = $discapacidade->tipo_discapacidad_id;
            $temp_discapacidade->documento_legajo_id = $discapacidade->documento_legajo_id;
            $temp_discapacidade->persona_id = $discapacidade->persona_id;
            $temp_discapacidade->save();
            if($temp_discapacidade->save())
              \Log::info("Discapacidad Creada");
        }
    }

  }

  public function CreateTempEstudios(Persona $finduser, $info_validacion_id){
    $list_estudios= Estudio::where('persona_id',$finduser->id)->get();
    if($list_estudios->count()!=0){
        foreach ($list_estudios as $key => $estudios){
            $temp_estudios = new TempEstudio();
            $temp_estudios->info_validacion_id = $info_validacion_id;
            $temp_estudios->observaciones="undefined";
            $temp_estudios->estado = "ND";
            $temp_estudios->grado_id = $estudios->grado_id;
            $temp_estudios->persona_id = $estudios->persona_id;
            $temp_estudios->escuela_grado = $estudios->escuela_grado;
            $temp_estudios->institucion_id = $estudios->institucion_id;
            $temp_estudios->fecha_obtencion = $estudios->fecha_obtencion;
            $temp_estudios->validado_sunedu = $estudios->validado_sunedu;
            $temp_estudios->documento_legajo_id = $estudios->documento_legajo_id;
            // $temp_estudios->save();
            if($temp_estudios->save())
              \Log::info("Estudio Creado");
        }
    }
  }

  
  public function CreateTempFamiliares(Persona $finduser, $info_validacion_id){
    $list_familiar = Familia::where('titular_persona_id',$finduser->id)->first();
    $list_ubicacion= InfoDireccion::where('persona_id',$finduser->id)->first();
    \Log::info("finduser");
    \Log::info($finduser);
    \Log::info("info_validacion_id");
    \Log::info($info_validacion_id);
    \Log::info("datos_familia");
    \Log::info($list_familiar);
    \Log::info("list_ubicacion");
    \Log::info($list_ubicacion);

    try{
    \DB::beginTransaction();


    } catch (\Exception $e) {
      \DB::rollBack();
      \Log::warning('registrarTempFamiliares, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());
    }

    // try{
    //   \DB::beginTransaction();

    //     $datos_familia = Familia::where('titular_persona_id',$finduser->id)->first();
    //     $temp_info_familia = new TempInfoFamiliar();
    //     $temp_info_familia->info_validacion_id = $info_validacion_id;
    //     $temp_info_familia->observaciones="undefined";
    //     $temp_info_familia->estado = "ND";
    //     $temp_info_familia->titular_persona_id = $datos_familia->titular_persona_id;
    //     $temp_info_familia->familiar_persona_id = $datos_familia->familiar_persona_id;
    //     $temp_info_familia->tipo_familiar_id = $datos_familia->tipo_familiar_id;
    //     $temp_info_familia->save();

    //     $persona_familia = TempPersonaFamilia::where('id',$finduser->id)->get();
    //     if($persona_familia->count()!=0){
    //         foreach ($persona_familia as $key => $familia){
    //           $temp_personas = new TempPersonaFamilia();
    //           $temp_personas->nombres = $familia->nombres;
    //           $temp_personas->apellido_paterno = $familia->apellido_paterno;
    //           $temp_personas->apellido_materno = $familia->apellido_materno;
    //           $temp_personas->nacionalidad = $familia->nacionalidad;
    //           $temp_personas->fecha_nacimiento = $familia->fecha_nacimiento;
    //           $temp_personas->correo_institucional = $familia->correo_institucional;
    //           $temp_personas->correo_principal = $familia->correo_principal;
    //           $temp_personas->grupo_sanguineo = trim($familia->grupo_sanguineo);
    //           $temp_personas->path = $familia->path;
    //           $temp_personas->sexo = 'S';
    //           $temp_personas->estado_civil = 'D';
    //           $temp_personas->save();
    //         }
    //     }
    //   \DB::commit();
    //   \Log::info("Registro de TempFamiliares exitosa!");
    // } catch (\Exception $e) {
    //   \DB::rollBack();
    //   \Log::warning('registrarTempFamiliares, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());
    // }

  }
   
  public function CreateTempVacunaciones(Persona $finduser, $info_validacion_id){
    $list_vacuna = InfoVacuna::where('persona_id',$finduser->id)->get();
    if($list_vacuna->count()!=0){
        foreach ($list_vacuna as $key => $vacuna){
            $temp_vacuna = new TempInfoVacuna();
            $temp_vacuna->info_validacion_id = $info_validacion_id;
            $temp_vacuna->observaciones="undefined";
            $temp_vacuna->estado = "ND";
            $temp_vacuna->tipo_vacuna_id = $vacuna->tipo_vacuna_id;
            $temp_vacuna->persona_id = $vacuna->persona_id;
            $temp_vacuna->fecha_vacuna = $vacuna->fecha_vacuna;
            $temp_vacuna->numero_dosis = $vacuna->numero_dosis;
            $temp_vacuna->fabricante_lote = $vacuna->fabricante_lote;
            $temp_vacuna->lugar_direccion = $vacuna->lugar_direccion;
            // $temp_vacuna->save();
            if($temp_vacuna->save())
              \Log::info("Vacuna Creada");
        }
    }
  }
  

}
