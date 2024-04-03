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


class TabsController extends Controller
{
  public function show_tabs(Validacion $validacion)
  {
    $info_validaciones = InfoValidacion::select('*')
      ->where('validacion_id', $validacion->id)
      ->orderBy('id', 'ASC')
      ->get();

    $persona = Persona::select('*')
      ->where('id', $validacion->persona_id)
      ->first();

    if ($validacion->formulario_validacion_tipo_id === 1) {
      return Inertia::render('Escalafon/TabsValidaciones/DatosPersonales/index', compact('validacion'));
    } elseif ($validacion->formulario_validacion_tipo_id === 2) {
      return Inertia::render('Escalafon/TabsValidaciones/CV/index', compact('validacion'));
    }
  }

  public function cambiar_estado(InfoValidacion $info_validacion, Request $request)
  {
    if ($request->getContent() === '1') {
      $info_validacion->estado_id = 1;
    } else {
      $info_validacion->estado_id = 2;
    }
    if ($info_validacion->update()) {
      $result = ['successMessage' => 'Actualizado con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo actualizar'];
    }

    return redirect()->back()->with($result);
  }

  public function cambiar_observacion(Request $request)
  {
    \Log::info("llego al controleer");
    $info_validacion = InfoValidacion::find($request->id);
    $info_validacion->observacion = $request->observacion;
    if ($info_validacion->update()) {
      $result = ['successMessage' => 'Actualizado con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo actualizar'];
    }

    return redirect()->back()->with($result);
  }

  public function finalizar(InfoValidacion $info_validacion)
  {
    $info_validaciones = InfoValidacion::select('*')
      ->where('validacion_id', $info_validacion->validacion_id)
      ->with('tipo_validacion')
      ->orderBy('id', 'ASC')
      ->get();

    foreach ($info_validaciones as $info_validacion) {
      $name = $info_validacion->tipo_validacion->controlador;
      app()->call("App\Http\Controllers\TabsValidaciones\\$name@finalizar", ['info_validacion' => $info_validacion]);
    }
    // \Log::info("message".$info_validaciones);
    //$name = $info_validacion->tipo_validacion->controlador;
    //app()->call("App\Http\Controllers\TabDatosFamiliaresController@finalizar", ['info_validacion'=>$info_validaciones[5]]);

    //app()->call("App\Http\Controllers\\$name@finalizar", ['info_validacion'=>$info_validacion]);

    $validacion = Validacion::select('*')
      ->where('id', $info_validacion->validacion_id)
      ->first();
    $validacion->estado_validacion_id = 2;
    if ($validacion->update()) {
      $result = ['successMessage' => 'Actualizado con éxito'];
      dispatch(new EncolarValidacion($validacion->persona->correo_institucional));
      $historial_usuario = new HistorialUsuarioController;
      $historial = new Request;
      $historial_t = array(
        "nombre_tabla" => "validaciones",
        "statement" => "update validacion atendido",
        "element" => $validacion,
      );
      $historial_usuario->store(json_decode(json_encode($historial_t)));
    } else {
      $result = ['errorMessage' => 'No se pudo actualizar'];
    }
    return redirect()->route('escalafon.validaciones.specific', 2);
  }

  public function observar(InfoValidacion $info_validacion)
  {
    $info_validaciones = InfoValidacion::select('*')
      ->where('validacion_id', $info_validacion->validacion_id)
      ->where('estado_id', 1)
      ->with('tipo_validacion')
      ->orderBy('id', 'ASC')
      ->get();
    foreach ($info_validaciones as $info_validacion) {
      $name = $info_validacion->tipo_validacion->controlador;
      app()->call("App\Http\Controllers\TabsValidaciones\\$name@finalizar", ['info_validacion' => $info_validacion]);
    }
    $validacion = Validacion::select('*')
      ->where('id', $info_validacion->validacion_id)
      ->with('persona', 'estado_validacion')
      ->first();
    $validacion->estado_validacion_id = 3;
    if ($validacion->update()) {
      $result = ['successMessage' => 'Actualizado con éxito'];
      dispatch(new EncolarObservacion($validacion->persona->correo_institucional, $validacion->observaciones));
      $historial_usuario = new HistorialUsuarioController;
      $historial = new Request;
      $historial_t = array(
        "nombre_tabla" => "validaciones",
        "statement" => "update validacion observado",
        "element" => $validacion,
      );
      $historial_usuario->store(json_decode(json_encode($historial_t)));
    } else {
      $result = ['errorMessage' => 'No se pudo actualizar'];
    }
    return redirect()->route('escalafon.validaciones.specific', 3);
  }
}
