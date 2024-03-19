<?php

namespace App\Http\Controllers;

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
  public function create()
  {
    return Inertia::render('Escalafon/Validaciones/NuevoMostrar', compact('validacione', 'validaciones'));
  }

  public function showTab(InfoValidacion $info_validacion)
  {
    //
    $info_validaciones = InfoValidacion::select('*')
      ->where('validacion_id', $info_validacion->validacion_id)
      ->with('tipo_validacion')
      ->orderBy('id', 'ASC')
      ->get();
    //
    $validacion = Validacione::select('*')
      ->where('id', $info_validacion->validacion_id)
      ->with('persona')
      ->first();
    $persona = $validacion->persona;
    //dd($validacion);

    $temp_persona = TempPersona::select('*')
      ->where('info_validacion_id', $info_validacion->id)
      ->first();
    //$persona = Persona

    $temp_info_numeros = TempInfoNumero::select('*')
      ->where('info_validacion_id', $info_validacion->id)
      ->orderBy('id', 'ASC')
      ->get();

    $info_numeros = InfoNumeros::select('*')
      ->where('persona_id', $validacion->persona->id)
      ->orderBy('id', 'ASC')
      ->get();

    return Inertia::render('Escalafon/TabsValidaciones/TabDatosPersonales/index', compact(
      'validacion',
      'info_validacion',
      'info_validaciones',
      'temp_persona',
      'temp_info_numeros',
      'info_numeros',
      'persona'
    ));
  }

  public function findByInfoValidacion(InfoValidacion $info_validacion)
  {
    $temp_persona = TempPersona::select('*')
      ->where('info_validacion_id', $info_validacion->id)
      ->first();

    $temp_info_numeros = TempInfoNumero::select('*')
      ->where('info_validacion_id', $info_validacion->id)
      ->orderBy('id', 'ASC')
      ->get();
    $datos_personales = [
      'persona' => $temp_persona,
      'numeros' => $temp_info_numeros,
    ];
    return $datos_personales;
  }

  public function update(InfoValidacion $info_validacion, Request $request)
  {
    $temp_persona = TempPersona::select('*')
      ->where('info_validacion_id', $info_validacion->id)
      ->first();

    $temp_info_numeros = TempInfoNumero::select('*')
      ->where('info_validacion_id', $info_validacion->id)
      ->orderBy('id', 'ASC')
      ->get();
    $temp_persona->nombres = $request->nombres;
    $temp_persona->apellido_paterno = $request->apellido_paterno;
    $temp_persona->apellido_materno = $request->apellido_materno;
    $temp_persona->nacionalidad = $request->nacionalidad;
    $temp_persona->fecha_nacimiento = $request->fecha_nacimiento;
    $temp_persona->correo_institucional = $request->correo_institucional;
    $temp_persona->correo_principal = $request->correo_principal;
    $temp_persona->grupo_sanguineo = $request->grupo_sanguineo;
    $temp_persona->sexo = $request->sexo;
    $temp_persona->estado_civil = $request->estado_civil;
    if ($temp_persona->update()) {
      $result = ['successMessage' => 'Actualizado con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo actualizar'];
    }

    return redirect()->back()->with($result);
  }

  public function store()
  {
  }

  public function delete()
  {
  }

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
    /**
     *  Actualizacion de la tabla de personas 
     */
    if ($persona->update()) {
      $result = ['successMessage' => 'Actualizado con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo actualizar'];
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
