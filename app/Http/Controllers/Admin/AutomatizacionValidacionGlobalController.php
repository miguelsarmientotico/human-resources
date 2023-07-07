<?php

namespace App\Http\Controllers\Admin;

use App\Models\InfoVacuna;
use App\Models\TempInfoVacuna;
use Illuminate\Http\Request;
use App\Models\Validacion;
use App\Models\InfoValidacion;
use App\Models\TipoVacuna;
use App\Models\TipoValidacione;
use App\Models\TipoValidacion;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;

use App\Http\Controllers\Admin\AutomatizacionValidacionController;

class AutomatizacionValidacionGlobalController extends Controller
{

  public function index()
  {
    $tipo_validaciones = TipoValidacion::all();
      return Inertia::render('Escalafon/AutomatizacionValidaciones/General', compact('tipo_validaciones'));
  }

  public function show(Validacion $validacion){
    //$validaciones = Validacion::select('*')->get();
    $validacion->load('info_validaciones','persona');
    $tipo_validaciones = TipoValidacion::all();
    //$historial_usuario = new HistorialUsuarioController;
    //$historial = new Request;
    //$historial_t = array(
      //"nombre_tabla" => "dependencias",
      ////"statement" => "view",
      //"element" => $dependencia,
    //);
    //$historial_usuario->store(json_decode(json_encode($historial_t)));
    return Inertia::render('Escalafon/AutomatizacionValidaciones/Editar', compact('validacion', 'tipo_validaciones'));
  }

  public function create()
  {
    $dependencia = null;
    $dependencias = Dependencia::select('id', 'nombre')->get();
    /*
    $historial_usuario = new HistorialUsuarioController;
    $historial = new Request;
    $historial_t = array(
      "nombre_tabla" => "rol_informacion_documento_legajos",
      "statement" => "insert",
      "element" => $rol_informacion_documento_legajo,
    );
    $historial_usuario->store(json_decode(json_encode($historial_t)));
    */
    return Inertia::render('Escalafon/Dependencias/NuevoMostrar', compact('dependencia', 'dependencias'));
  }

  public function store(Request $request)
  {

    $input = $request->validate([
      'nombre' => 'required',
      'acronimo' => 'required',
      'short' => 'required',
    ]);

    $dependencia = new Dependencia;
    $dependencia->nombre = $request->nombre;
    $dependencia->parent_id = $request->parent_id;
    $dependencia->acronimo = $request->acronimo;
    $dependencia->short = $request->short;

    if ($dependencia->save()) {
      $result = ['successMessage' => 'Dependencia creada con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo crear el Dependencia'];
    }
    $historial_usuario = new HistorialUsuarioController;
    $historial = new Request;
    $historial_t = array(
      "nombre_tabla" => "dependencias",
      "statement" => "insert",
      "element" => $dependencia,
    );
    $historial_usuario->store(json_decode(json_encode($historial_t)));
    /*
    $historial_usuario = new HistorialUsuarioController;
    $historial = new Request;
    $historial_t = array(
      "nombre_tabla" => "rol_informacion_documento_legajos",
      "statement" => "insert",
      "element" => $rol_informacion_documento_legajo,
    );
    $historial_usuario->store(json_decode(json_encode($historial_t)));
    */

    return redirect()->route('escalafon.dependencias.index')->with($result);
  }

  public function update(Request $request)
  {
    try{
      $validaciones = Validacion::get();
      foreach($validaciones as $validacion){
        AutomatizacionValidacionController::update_validacion($validacion, $request);
      }
    }
    catch(\Exception $e){
      $result = ['errorMessage' => 'No se pudo restaurar el Dependencia'];
    }
    return redirect()->route('escalafon.automatizacion_validaciones');
  }

  public function destroy(Dependencia $dependencia){
    if ($dependencia->delete()) {
      $result = ['successMessage' => 'Dependencia eliminada con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo eliminar el Dependencia'];
    }

    $historial_usuario = new HistorialUsuarioController;
    $historial = new Request;
    $historial_t = array(
      "nombre_tabla" => "dependencias",
      "statement" => "destroy",
      "element" => $dependencia,
    );
    $historial_usuario->store(json_decode(json_encode($historial_t)));
    /*
    $historial_usuario = new HistorialUsuarioController;
    $historial = new Request;
    $historial_t = array(
      "nombre_tabla" => "rol_informacion_documento_legajos",
      "statement" => "insert",
      "element" => $rol_informacion_documento_legajo,
    );
    $historial_usuario->store(json_decode(json_encode($historial_t)));
    */
    return redirect()->back()->with($result);
  }

  public function restore($id)
  {
    try {
      $dependencia = Dependencia::withTrashed()->findOrFail($id);
      $dependencia->restore();
      $result = ['successMessage' => 'Dependencia restaurada con éxito'];
      $historial_usuario = new HistorialUsuarioController;
      $historial = new Request;
      $historial_t = array(
        "nombre_tabla" => "dependencias",
        "statement" => "restore",
        "element" => $dependencia,
      );
      $historial_usuario->store(json_decode(json_encode($historial_t)));
    }
    catch(\Exception $e) {
      $result = ['errorMessage' => 'No se pudo restaurar el Dependencia'];
    }

    /*
    $historial_usuario = new HistorialUsuarioController;
    $historial = new Request;
    $historial_t = array(
      "nombre_tabla" => "rol_informacion_documento_legajos",
      "statement" => "insert",
      "element" => $rol_informacion_documento_legajo,
    );
    $historial_usuario->store(json_decode(json_encode($historial_t)));
    */
    return redirect()->back()->with($result);
  }

  public function get_dependencias() {
    return Dependencia::select('id as value', 'nombre as text')->get();
  }

  /**Request id */
  public function get_sub_dependencias(Request $request){
    return Dependencia::select('id as value', 'nombre as text')->where('parent_id', $request->id)->get();
  }

}
