<?php

namespace App\Http\Controllers\TabsValidaciones;

use App\Http\Controllers\Controller;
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
    $info_direccion_N = InfoDireccion::select('*')
      ->where('persona_id', $persona->id)
      ->where('tipo', 'N')
      ->orderBy('id', 'ASC')
      ->first();
    $info_direccion_U = InfoDireccion::select('*')
      ->where('persona_id', $persona->id)
      ->where('tipo', 'U')
      ->orderBy('id', 'ASC')
      ->first();
    $info_direccion_D = InfoDireccion::select('*')
      ->where('persona_id', $persona->id)
      ->where('tipo', 'D')
      ->orderBy('id', 'ASC')
      ->first();
    $temp_direccion_N = TempInfoDireccion::select('*')
      ->where('info_validacion_id', $info_validacion->id)
      ->where('tipo', 'N')
      ->orderBy('id', 'ASC')
      ->first();
    $temp_direccion_U = TempInfoDireccion::select('*')
      ->where('info_validacion_id', $info_validacion->id)
      ->where('tipo', 'U')
      ->orderBy('id', 'ASC')
      ->first();
    $temp_direccion_D = TempInfoDireccion::select('*')
      ->where('info_validacion_id', $info_validacion->id)
      ->where('tipo', 'D')
      ->orderBy('id', 'ASC')
      ->first();
    //dd($temp_direccion_D);
    //dd($temp_direccion_U);
    //dd($temp_direccion_N);
    \Log::info("Ingreseeeeeeeeeeeesssssssssssssssssssssssssssssssssssssssssssssss" . $info_validacion);
    if ($temp_direccion_N) {
      if ($info_direccion_N === null) {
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

    if ($temp_direccion_U) {
      if ($info_direccion_U === null) {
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

    if ($temp_direccion_D) {
      if ($info_direccion_D === null) {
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
