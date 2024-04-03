<?php

namespace App\Http\Controllers\TabsValidaciones;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Validacione;
use App\Models\InfoValidacion;
use App\Models\InfoNumeros;
use App\Models\TipoValidacione;
use App\Models\TempPersona;
use App\Models\Persona;
use App\Models\TempInfoNumero;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;

class TabDatosPersonalesController extends Controller
{
  public function finalizar(InfoValidacion $info_validacion)
  {
    try {
      $info_validacion->observacion = null;
      $info_validacion->update();
    } catch (\Exception $e) {
    }
    $validacion = Validacione::select('*')
      ->where('id', $info_validacion->validacion_id)
      ->with('persona')
      ->first();
    $persona = Persona::select('*')
      ->where('id', $validacion->persona_id)
      ->first();
    $temp_persona = TempPersona::select('*')
      ->where('info_validacion_id', $info_validacion->id)
      ->first();
    $persona->nombres = $temp_persona->nombres;
    $persona->apellido_paterno = $temp_persona->apellido_paterno;
    $persona->apellido_materno = $temp_persona->apellido_materno;
    $persona->nacionalidad = $temp_persona->nacionalidad;
    $persona->fecha_nacimiento = $temp_persona->fecha_nacimiento;
    $persona->correo_institucional = $temp_persona->correo_institucional;
    $persona->correo_principal = $temp_persona->correo_principal;
    $persona->grupo_sanguineo = $temp_persona->grupo_sanguineo;
    $persona->sexo = $temp_persona->sexo;
    $persona->estado_civil = $temp_persona->estado_civil;
    $persona->resumen_ejecutivo = $temp_persona->resumen_ejecutivo;
    //dd($temp_persona->estado_civil);
    /**
     *  Actualizacion de la tabla de personas 
     */
    if ($persona->update()) {
      $result = ['successMessage' => 'Actualizado con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo actualizar datos personales'];
    }

    $temp_info_numeros = TempInfoNumero::select('*')
      ->where('info_validacion_id', $info_validacion->id)
      ->orderBy('id', 'ASC')
      ->get();
    //dd($temp_info_numeros);
    $info_numeros = InfoNumeros::select('*')
      ->where('persona_id', $persona->id)
      ->orderBy('id', 'ASC')
      ->get();
    //dd($info_numeros);
    $index = 0;
    foreach ($info_numeros as $info_numero) {
      if ($temp_info_numeros->has($index)) {
        $info_numero->persona_id = $persona->id;
        $info_numero->numero = $temp_info_numeros[$index]->numero;
        $info_numero->descripcion = $temp_info_numeros[$index]->descripcion;
        $info_numero->estado = $temp_info_numeros[$index]->estado_numero;;
        if ($info_numero->update()) {
          $result = ['successMessage' => 'Dependencia eliminada con éxito'];
        } else {
          $result = ['errorMessage' => 'No se pudo eliminar el Dependencia'];
        }
      } else {
        if ($info_numero->delete()) {
          $result = ['successMessage' => 'Dependencia eliminada con éxito'];
        } else {
          $result = ['errorMessage' => 'No se pudo eliminar el Dependencia'];
        }
      }
      $index++;
    }

    $info_numero = new InfoNumeros;
    while ($temp_info_numeros->has($index)) {
      //while(array_key_exists($index, $temp_info_numeros)){
      $info_numero->persona_id = $persona->id;
      $info_numero->numero = $temp_info_numeros[$index]->numero;
      $info_numero->descripcion = $temp_info_numeros[$index]->descripcion;
      $info_numero->estado = $temp_info_numeros[$index]->estado_numero;;
      if ($info_numero->save()) {
        $result = ['successMessage' => 'TempDatoPersonale creada con éxito'];
      } else {
        $result = ['errorMessage' => 'No se pudo crear el TempDatoPersonale'];
      }
      $index++;
    }
  }
}
