<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\InfoDiscapacidad;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;

class InfoDiscapacidadController extends Controller
{
    //
  public function index(Request $request)
  {
    if(!$request->has('page')){
      return Inertia::render('Escalafon/InfoDiscapacidades/Listar');
    }

    $query = InfoDiscapacidad::where('tipo_discapacidad_id', 'like', '%' . $request->filter . '%')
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

  public function show(InfoDiscapacidad $info_discapacidad){
    $historial_usuario = new HistorialUsuarioController;
    $historial = new Request;
    $historial_t = array(
      "nombre_tabla" => "info_discapacidades",
      "statement" => "view",
      "element" => $info_discapacidad,
    );
    $historial_usuario->store(json_decode(json_encode($historial_t)));
    return Inertia::render('Escalafon/InfoDiscapacidades/NuevoMostrar', compact('info_discapacidad'));
  }

  public function create()
  {
    $info_discapacidad = null;
    return Inertia::render('Escalafon/InfoDiscapacidades/NuevoMostrar', compact('info_discapacidad'));
  }

  public function store(Request $request)
  {
    $input = $request->validate([
      'tipo_discapacidad_id' => 'required',
      'documento_legajo_id' => 'required',
    ]);

    $info_discapacidad = new InfoDiscapacidad;
    $info_discapacidad->tipo_discapacidad_id = $request->tipo_discapacidad_id;
    $info_discapacidad->documento_legajo_id = $request->documento_legajo_id;

    if ($info_discapacidad->save()) {
      $result = ['successMessage' => 'Usuario creada con éxito'];
    $historial_usuario = new HistorialUsuarioController;
    $historial = new Request;
    $historial_t = array(
      "nombre_tabla" => "info_discapacidades",
      "statement" => "insert",
      "element" => $info_discapacidad,
    );
    $historial_usuario->store(json_decode(json_encode($historial_t)));
    } else {
      $result = ['errorMessage' => 'No se pudo crear el usuario'];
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
    return redirect()->route('escalafon.info_discapacidades.index')->with($result);
  }

  public function update(Request $request, InfoDiscapacidad $info_discapacidad)
  {
    $input = $request->validate([
      'tipo_discapacidad_id' => 'required',
      'documento_legajo_id' => 'required',
    ]);

    $info_discapacidad->tipo_discapacidad_id = $request->tipo_discapacidad_id;
    $info_discapacidad->documento_legajo_id = $request->documento_legajo_id;

    if ($info_discapacidad->update()) {
      $result = ['successMessage' => 'Actualizado con éxito'];
    $historial_usuario = new HistorialUsuarioController;
    $historial = new Request;
    $historial_t = array(
      "nombre_tabla" => "info_discapacidades",
      "statement" => "update",
      "element" => $info_discapacidad,
    );
    $historial_usuario->store(json_decode(json_encode($historial_t)));
    } else {
      $result = ['errorMessage' => 'No se pudo actualizar'];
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
    return redirect()->route('escalafon.info_discapacidades.index')->with($result);
  }

  public function destroy(InfoDiscapacidad $info_discapacidad){
    if ($info_discapacidad->delete()) {
      $result = ['successMessage' => 'Area eliminada con éxito'];
    $historial_usuario = new HistorialUsuarioController;
    $historial = new Request;
    $historial_t = array(
      "nombre_tabla" => "info_discapacidades",
      "statement" => "destroy",
      "element" => $info_discapacidad,
    );
    $historial_usuario->store(json_decode(json_encode($historial_t)));
    } else {
      $result = ['errorMessage' => 'No se pudo eliminar el Area'];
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

  public function restore($id) 
  {                   
    try {
      $info_discapacidad = InfoDiscapacidad::withTrashed()->findOrFail($id);
      $info_discapacidad->restore();
      $result = ['successMessage' => 'Area restaurada con éxito'];
    $historial_usuario = new HistorialUsuarioController;
    $historial = new Request;
    $historial_t = array(
      "nombre_tabla" => "info_discapacidades",
      "statement" => "restore",
      "element" => $info_discapacidad,
    );
    $historial_usuario->store(json_decode(json_encode($historial_t)));
    }
    catch(\Exception $e) {
      $result = ['errorMessage' => 'No se pudo restaurar el area'];
      \Log::warning('InfoDiscapacidadController@restore, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());           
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
}
