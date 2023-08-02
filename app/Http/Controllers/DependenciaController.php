<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Dependencia;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;

class DependenciaController extends Controller
{
  public function index(Request $request)
  {
    $dependencias = Dependencia::select('id', 'nombre')->get();
    if(!$request->has('page')){
      return Inertia::render('Escalafon/Dependencias/Listar', compact('dependencias'));
    }

    $query = Dependencia::where('nombre', 'like', '%' . $request->filter . '%')
      ->orderBy('id', 'ASC');

    $sortby = $request->sortby;

    if ($sortby && !empty($sortby)) {                        
      $sortdirection = $request->sortdesc == "true" ? 'desc' : 'asc';
      $query = $query->orderBy($sortby, $sortdirection);
    }
    else {
      $query = $query->withTrashed();
    }      

    return $query->paginate($request->size);
  }  

  public function show(Dependencia $dependencia){
    $dependencias = Dependencia::select('id', 'nombre')->get();
    $historial_usuario = new HistorialUsuarioController;
    $historial = new Request;
    $historial_t = array(
      "nombre_tabla" => "dependencias",
      "statement" => "view",
      "element" => $dependencia,
    );
    $historial_usuario->store(json_decode(json_encode($historial_t)));
    return Inertia::render('Escalafon/Dependencias/NuevoMostrar', compact('dependencia','dependencias'));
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

  public function update(Request $request, Dependencia $dependencia)
  {
    $input = $request->validate([
      'nombre' => 'required',
      'acronimo' => 'required',
      'short' => 'required',
    ]);

    $dependencia->nombre = $request->nombre;
    $dependencia->parent_id = $request->parent_id;
    $dependencia->acronimo = $request->acronimo;
    $dependencia->short = $request->short;

    if ($dependencia->update()) {
      $result = ['successMessage' => 'Actualizado con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo actualizar'];
    }
    $historial_usuario = new HistorialUsuarioController;
    $historial = new Request;
    $historial_t = array(
      "nombre_tabla" => "dependencias",
      "statement" => "update",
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
