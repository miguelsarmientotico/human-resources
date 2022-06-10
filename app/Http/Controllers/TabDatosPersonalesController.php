<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Validacione;
use App\Models\InfoValidacion;
use App\Models\TipoValidacione;
use App\Models\TempPersona;
use App\Models\Persona;
use App\Models\TempInfoNumero;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;

class TabDatosPersonalesController extends Controller
{
  public function create
(){
    return Inertia::render('Escalafon/Validaciones/NuevoMostrar', compact('validacione','validaciones'));
  }

  public function showTab(InfoValidacion $info_validacion){
    //
    $info_validaciones= InfoValidacion::select('*')
      ->where('validacion_id', $info_validacion->validacion_id)
      ->with('tipo_validacion')
      ->orderBy('id', 'ASC')
      ->get();
    //
    $validacion= Validacione::select('*')
      ->where('id', $info_validacion->validacion_id)
      ->with('persona')
      ->first();
    //dd($validacion);

    $temp_persona = TempPersona::select('*')
      ->where('info_validacion_id', $info_validacion->id)
      ->first();

    //$persona = Persona

    $temp_info_numeros = TempInfoNumero::select('*')
      ->where('info_validacion_id', $info_validacion->id)
      ->orderBy('id','ASC')
      ->get();

    return Inertia::render('Escalafon/TabsValidaciones/TabDatosPersonales/index', compact(
      'validacion',
      'info_validacion',
      'info_validaciones',
      'temp_persona',
      'temp_info_numeros'
    ));
  }

  public function update(InfoValidacion $info_validacion, Request $request){
    $temp_persona = TempPersona::select('*')
      ->where('info_validacion_id', $info_validacion->id)
      ->first();

    $temp_info_numeros = TempInfoNumero::select('*')
      ->where('info_validacion_id', $info_validacion->id)
      ->orderBy('id','ASC')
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

  public function store(){
  }

  public function delete(){
  }

  public function cambiar_estado(InfoValidacion $info_validacion, Request $request){
    if($request->getContent()==='1'){
      $info_validacion->estado_id = 1;
    }
    else{
      $info_validacion->estado_id = 2;
    }
    if ($info_validacion->update()) {
      $result = ['successMessage' => 'Actualizado con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo actualizar'];
    }

    return redirect()->back()->with($result);
  }

  public function cambiar_observacion(InfoValidacion $info_validacion, Request $request){
    $info_validacion->observacion = $request->observacion;
    //dd($info_validacion);
    if ($info_validacion->update()) {
      $result = ['successMessage' => 'Actualizado con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo actualizar'];
    }

    return redirect()->back()->with($result);
  }


  public function finalizar(InfoValidacion $info_validacion){
    $temp_persona = TempPersona::select('*')
      ->where('info_validacion_id', $info_validacion->id)
      ->first();

    $temp_info_numeros = TempInfoNumero::select('*')
      ->where('info_validacion_id', $info_validacion->id)
      ->orderBy('id','ASC')
      ->get();
  }
}
