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

    $temp_persona = TempPersona::select('*')
      ->where('info_validacion_id', $info_validacion->id)
      ->first();

    //$persona = Persona

    $temp_info_numeros = TempInfoNumero::select('*')
      ->where('info_validacion_id', $info_validacion->id)
      ->orderBy('id','ASC')
      ->get();

    return Inertia::render('Escalafon/TabsValidaciones/TabDatosPersonales/index', compact(
      'info_validacion',
      'info_validaciones',
      'temp_persona',
      'temp_info_numeros'
    ));
  }

  public function update(InfoValidacion $info_validacion, Request $request){
    return redirect()->back()->with($result);
  }

  public function store(){
  }

  public function delete(){
  }

  public function cambiar_estado(InfoValidacion $info_validacion, Request $request){
    if($request===1){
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

  public function putObservacion(InfoValidacion $info_validacion, Request $request){
    if($request===1){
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

}
