<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\InfoLicencia;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;

class InfoLicenciaController extends Controller
{
  public function index(Request $request)
  {
    if(!$request->has('page')){
      return Inertia::render('Escalafon/InfoLicencias/Listar');
    }

    $query = InfoLicencia::where('tipo_licencia_id', 'like', '%' . $request->filter . '%')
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

  public function show(InfoLicencia $info_licencia){
    $historial_usuario = new HistorialUsuarioController;
    $historial = new Request;
    $historial_t = array(
      "nombre_tabla" => "info_licencia",
      "statement" => "view",
      "element" => $info_licencia,
    );
    $historial_usuario->store(json_decode(json_encode($historial_t)));
    return Inertia::render('Escalafon/InfoLicencias/NuevoMostrar', compact('info_licencia'));
  }

  public function create()
  {
    $info_licencia = null;
    return Inertia::render('Escalafon/InfoLicencias/NuevoMostrar', compact('info_licencia'));
  }

  public function store(Request $request)
  {
    $input = $request->validate([
      'tipo_licencia_id' => 'required',
    ]);

    $info_licencia = new InfoLicencia;
    $info_licencia->tipo_licencia_id = $request->tipo_licencia_id;

    if ($info_licencia->save()) {
      $result = ['successMessage' => 'Usuario creada con éxito'];
    $historial_usuario = new HistorialUsuarioController;
    $historial = new Request;
    $historial_t = array(
      "nombre_tabla" => "info_licencia",
      "statement" => "insert",
      "element" => $info_licencia,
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
    return redirect()->route('escalafon.info_licencias.index')->with($result);
  }

  public function update(Request $request, InfoLicencia $info_licencia)
  {
    $input = $request->validate([
      'tipo_licencia_id' => 'required',
    ]);

    $info_licencia->tipo_licencia_id = $request->tipo_licencia_id;

    if ($info_licencia->update()) {
      $result = ['successMessage' => 'Actualizado con éxito'];
    $historial_usuario = new HistorialUsuarioController;
    $historial = new Request;
    $historial_t = array(
      "nombre_tabla" => "info_licencia",
      "statement" => "update",
      "element" => $info_licencia,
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
    return redirect()->route('escalafon.info_licencias.index')->with($result);
  }

  public function destroy(InfoLicencia $info_licencia){
    if ($info_licencia->delete()) {
      $result = ['successMessage' => 'Area eliminada con éxito'];
    $historial_usuario = new HistorialUsuarioController;
    $historial = new Request;
    $historial_t = array(
      "nombre_tabla" => "info_licencia",
      "statement" => "destroy",
      "element" => $info_licencia,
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
      $info_licencia = InfoLicencia::withTrashed()->findOrFail($id);
      $info_licencia->restore();
      $result = ['successMessage' => 'Area restaurada con éxito'];
    $historial_usuario = new HistorialUsuarioController;
    $historial = new Request;
    $historial_t = array(
      "nombre_tabla" => "info_licencia",
      "statement" => "restore",
      "element" => $info_licencia,
    );
    $historial_usuario->store(json_decode(json_encode($historial_t)));
    }
    catch(\Exception $e) {
      $result = ['errorMessage' => 'No se pudo restaurar el area'];
      \Log::warning('InfoLicenciaController@restore, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());           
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
