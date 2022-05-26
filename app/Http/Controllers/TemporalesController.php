<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Persona;
use App\Models\Validacion;
use App\Models\TempPersona;
use App\Models\InfoValidacion;
use App\Models\TipoValidacion;
use App\Models\UsersValidacionesAtencion;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;

class TemporalesController extends Controller
{
  //preceso de adicion automatica de la validacion
  //agregar una validacion con los datos de persona id y el estado de la validacion
  //agregar la info a la tabla de atencion users validaciones
  //agregar todas las info de validaciones
  public function TemporalPersona($correo_institucional ){
    $finduser = Persona::where('correo_institucional',$correo_institucional)->first();;
    \Log::info($finduser);

    // $finduser  = 'ingrese';
    // \Log::info($finduser);
    // if(!$finduser){
    //     $temp_personas =  new TempPersona();
    //     $temp_personas->info_validacion_id = $id_persona[0]->id;
    //     $temp_personas->observaciones = "undefined";
    //     $temp_personas->estado = "ND";
    //     $temp_personas->nombres = $finduser->nombres;
    //     $temp_personas->apellido_paterno = $finduser->apellido_paterno;
    //     $temp_personas->apellido_materno = $finduser->apellido_materno;
    //     $temp_personas->nacionalidad = $finduser->nacionalidad;
    //     $temp_personas->fecha_nacimiento = $finduser->fecha_nacimiento;
    //     $temp_personas->correo_institucional = $finduser->correo_institucional;
    //     $temp_personas->correo_principal = $finduser->correo_principal;
    //     $temp_personas->grupo_sanguineo = trim($finduser->grupo_sanguineo);
    //     $temp_personas->path = $finduser->path;
    //     $temp_personas->sexo = $finduser->sexo;
    //     $temp_personas->estado_civil = $finduser->estado_civil;
    //     $temp_personas->save();
    // }
    return  $finduser;
  }

  public function AutomaticAditionInfoValidaciones(Validacion $validacione, $elements){
  
  }

  public function CreateValidacion(Persona $persona){

  }

  public function CreateUserValidacionAtencion(User $user, Validacion $validacione){
 

  }

  public function CreateInfoValidacion(Validacion $validacione, TipoValidacion $tipo_validacione){

  }

}
