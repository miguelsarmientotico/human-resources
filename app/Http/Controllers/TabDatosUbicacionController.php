<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Validacione;
use App\Models\Persona;
use App\Models\InfoValidacion;
use App\Models\TempInfoDireccion;
use App\Models\InfoDireccion;
use App\Models\TipoValidacione;
use App\Models\Ubigeo;
use App\Models\TempPersona;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;

class TabDatosUbicacionController extends Controller
{
  public function createTab
(){
    return Inertia::render('Escalafon/Validaciones/NuevoMostrar', compact('validacione','validaciones'));
  }

  public function showTab(InfoValidacion $info_validacion){
    $temp_persona = TempPersona::select('*')
    ->where('info_validacion_id', $info_validacion->id)
    ->first();
    $info_validaciones= InfoValidacion::select('*')
      ->where('validacion_id', $info_validacion->validacion_id)
      ->with('tipo_validacion')
      ->orderBy('id', 'ASC')
      ->get();
    $validacion= Validacione::select('*')
      ->where('id', $info_validacion->validacion_id)
      ->with('persona')
      ->first();
    $persona = $validacion->persona;

    $direccion_N= InfoDireccion::select('*')
      ->where('persona_id', $validacion->persona->id)
      ->where('tipo','N')
      ->with('ubigeo_info.ubigeo_parent.ubigeo_parent.ubigeo_parent')
      ->orderBy('id', 'ASC')
      ->first();
    $direccion_U= InfoDireccion::select('*')
      ->where('persona_id', $validacion->persona->id)
      ->where('tipo','U')
      ->with('ubigeo_info.ubigeo_parent.ubigeo_parent.ubigeo_parent')
      ->orderBy('id', 'ASC')
      ->first();
    $direccion_D= InfoDireccion::select('*')
      ->where('persona_id', $validacion->persona->id)
      ->where('tipo','D')
      ->with('ubigeo_info.ubigeo_parent.ubigeo_parent.ubigeo_parent')
      ->orderBy('id', 'ASC')
      ->first();


    $temp_direccion_N= TempInfoDireccion::select('*')
      ->where('info_validacion_id', $info_validacion->id)
      ->where('tipo','N')
      ->orderBy('id', 'ASC')
      ->first();
    $temp_direccion_U= TempInfoDireccion::select('*')
      ->where('info_validacion_id', $info_validacion->id)
      ->where('tipo','U')
      ->orderBy('id', 'ASC')
      ->first();
    $temp_direccion_D= TempInfoDireccion::select('*')
      ->where('info_validacion_id', $info_validacion->id)
      ->where('tipo','D')
      ->orderBy('id', 'ASC')
      ->first();

    $ubigeos = Ubigeo::select('id', 'pais', 'dpto', 'prov', 'dist', 'description', 'flag_upda', 'ubigeo', 'parent_id' )->get();

    return Inertia::render('Escalafon/TabsValidaciones/TabDatosUbicacion/index', compact('validacion','info_validacion','info_validaciones','direccion_N','direccion_U','direccion_D','temp_direccion_N','temp_direccion_U','temp_direccion_D','ubigeos', 'persona'));
  }

  public function update(){
  }

  public function store(){
  }

  public function deleteTab(){
  }

  public function finalizar(InfoValidacion $info_validacion){
    
    try{
      $info_validacion->observacion = null;
      $info_validacion->update();
    }
    catch(\Exception $e){
    }
    $validacion = Validacione::select('*')
      ->where('id', $info_validacion->validacion_id)
      ->with('persona')
      ->first();
    $persona = Persona::select('*')
      ->where('id', $validacion->persona_id)
      ->first();
    $info_direccion_N= InfoDireccion::select('*')
      ->where('persona_id', $persona->id)
      ->where('tipo','N')
      ->orderBy('id', 'ASC')
      ->first();
    $info_direccion_U= InfoDireccion::select('*')
      ->where('persona_id', $persona->id)
      ->where('tipo','U')
      ->orderBy('id', 'ASC')
      ->first();
    $info_direccion_D= InfoDireccion::select('*')
      ->where('persona_id', $persona->id)
      ->where('tipo','D')
      ->orderBy('id', 'ASC')
      ->first();
    $temp_direccion_N= TempInfoDireccion::select('*')
      ->where('info_validacion_id', $info_validacion->id)
      ->where('tipo','N')
      ->orderBy('id', 'ASC')
      ->first();
    $temp_direccion_U= TempInfoDireccion::select('*')
      ->where('info_validacion_id', $info_validacion->id)
      ->where('tipo','U')
      ->orderBy('id', 'ASC')
      ->first();
    $temp_direccion_D= TempInfoDireccion::select('*')
      ->where('info_validacion_id', $info_validacion->id)
      ->where('tipo','D')
      ->orderBy('id', 'ASC')
      ->first();
    //dd($temp_direccion_D);
    //dd($temp_direccion_U);
    //dd($temp_direccion_N);
      \Log::info("Ingreseeeeeeeeeeeesssssssssssssssssssssssssssssssssssssssssssssss".$info_validacion);
    if($temp_direccion_N){
      if($info_direccion_N===null){
        $info_direccion_N = new InfoDireccion();
        $info_direccion_N->persona_id = $persona->id;
      }
      $info_direccion_N->ubigeo_id = $temp_direccion_N->ubigeo_id;
      $info_direccion_N->direccion = $temp_direccion_N->direccion;
      $info_direccion_N->referencia = $temp_direccion_N->referencia;
      $info_direccion_N->tipo = $temp_direccion_N->tipo;

      if ($info_direccion_N->id !== null && $info_direccion_N->update()) {
        $result = ['successMessage' => 'Actualizado con éxito'];
      } else {
        $result = ['errorMessage' => 'No se pudo actualizar'];
      }
      if ($info_direccion_N->id === null && $info_direccion_N->save()) {
        $result = ['successMessage' => 'Actualizado con éxito'];
      } else {
        $result = ['errorMessage' => 'No se pudo actualizar'];
      }
    }

    if($temp_direccion_U){
      if($info_direccion_U===null){
        $info_direccion_U = new InfoDireccion();
        $info_direccion_U->persona_id = $persona->id;
      }
      $info_direccion_U->ubigeo_id = $temp_direccion_U->ubigeo_id;
      $info_direccion_U->direccion = $temp_direccion_U->direccion;
      $info_direccion_U->referencia = $temp_direccion_U->referencia;
      $info_direccion_U->tipo = $temp_direccion_U->tipo;
      if ($info_direccion_U->id !== null && $info_direccion_U->update()) {
        $result = ['successMessage' => 'Actualizado con éxito'];
      } else {
        $result = ['errorMessage' => 'No se pudo actualizar'];
      }
      if ($info_direccion_U->id === null && $info_direccion_U->save()) {
        $result = ['successMessage' => 'Actualizado con éxito'];
      } else {
        $result = ['errorMessage' => 'No se pudo actualizar'];
      }

    }

    if($temp_direccion_D){
      if($info_direccion_D===null){
        $info_direccion_D = new InfoDireccion();
        $info_direccion_D->persona_id = $persona->id;
      }
      $info_direccion_D->ubigeo_id = $temp_direccion_D->ubigeo_id;
      $info_direccion_D->direccion = $temp_direccion_D->direccion;
      $info_direccion_D->referencia = $temp_direccion_D->referencia;
      $info_direccion_D->tipo = $temp_direccion_D->tipo;
      
      if ($info_direccion_D->id !== null && $info_direccion_D->update()) {
        $result = ['successMessage' => 'Actualizado con éxito'];
      } else {
        $result = ['errorMessage' => 'No se pudo actualizar'];
      }
      if ($info_direccion_D->id === null && $info_direccion_D->save()) {
        $result = ['successMessage' => 'Actualizado con éxito'];
      } else {
        $result = ['errorMessage' => 'No se pudo actualizar'];
      }
    }
  }
}
