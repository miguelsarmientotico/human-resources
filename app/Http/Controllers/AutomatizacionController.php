<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Persona;
use App\Models\Validacion;
use App\Models\InfoValidacion;
use App\Models\TipoValidacion;
use App\Models\UsersValidacionesAtencion;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;

class AutomatizacionController extends Controller
{
  //preceso de adicion automatica de la validacion
  //agregar una validacion con los datos de persona id y el estado de la validacion
  //agregar la info a la tabla de atencion users validaciones
  //agregar todas las info de validaciones
  public function AutomaticAditionValidation(User $user)
  {
    $finduser = Persona::where('correo_institucional', $user->email)->first();
    $validacione = $this->CreateValidacion($finduser);
    $this->CreateValidacionTipo($finduser, 2);
    $this->CreateUserValidacionAtencion($user, $validacione);
    //$info_validaciones = $this->AutomaticAditionInfoValidaciones($validacione,$temporales);
    $temporales =  array(
      "datos_personales",
      "documentos_identidad",
      "datos_ubicacion",
      "idiomas_discapacidades",
      "estudios_realizados",
      "datos_familiares",
      "datos_vacunaciones",
      "estudios_academicos",
      "capacitaciones",
    );
    $info_validaciones = $this->AutomaticAditionInfoValidaciones($validacione, $temporales);
    return $info_validaciones;
    //auth()->user()->info_validaciones = $info_validaciones;
    //\Log::info(auth()->user()->info_validaciones);

  }

  public function AutomaticAditionInfoValidaciones(Validacion $validacione, $elements)
  {
    $info_validaciones = collect([]);
    //dd($info_validaciones);
    foreach ($elements as $element) {
      $tipo_validacione = TipoValidacion::where('nombre', $element)->first();
      if ($tipo_validacione) {
        $info_validacion_id = $this->CreateInfoValidacion($validacione, $tipo_validacione);
        $temp_info_validacion = (object) array(
          'nombre' => $tipo_validacione->nombre,
          'info_validacion_id' => $info_validacion_id
        );
        $info_validaciones->push($temp_info_validacion);
      }
    }
    return $info_validaciones;
  }

  public function CreateValidacion(Persona $persona)
  {
    $validacione = new Validacion;
    $validacione->persona_id = $persona->id;
    $validacione->formulario_validacion_tipo_id = 1;
    if ($validacione->save()) {
      $result = ['successMessage' => 'Validacione creada con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo crear el Validacione'];
    }
    return $validacione;
  }
  public function CreateValidacionTipo(Persona $persona, $tipo)
  {
    $validacione = new Validacion;
    $validacione->persona_id = $persona->id;
    $validacione->formulario_validacion_tipo_id = $tipo;
    if ($validacione->save()) {
      $result = ['successMessage' => 'Validacione creada con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo crear el Validacione'];
    }
    return $validacione;
  }

  public function CreateUserValidacionAtencion(User $user, Validacion $validacione)
  {
    $atencion = new UsersValidacionesAtencion;
    $atencion->user_id = $user->id;
    $atencion->validacion_id = $validacione->id;
    if ($atencion->save()) {
      $result = ['successMessage' => 'Validacione creada con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo crear el Validacione'];
    }
    \Log::warning($result);
  }

  public function CreateInfoValidacion(Validacion $validacione, TipoValidacion $tipo_validacione)
  {

    $info_validacione = new InfoValidacion;
    $info_validacione->tipo_validacion_id = $tipo_validacione->id;
    $info_validacione->validacion_id = $validacione->id;
    if ($info_validacione->save()) {
      $result = ['successMessage' => 'Info Validacione creada con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo crear la Info Validacione'];
    }
    return $info_validacione->id;
    \Log::warning($result);
  }
}
