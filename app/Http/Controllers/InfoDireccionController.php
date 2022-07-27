<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\InfoDireccion;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;

class InfoDireccionController extends Controller
{
    //
  public function index(Request $request)
  {
    if(!$request->has('page')){
      return Inertia::render('Escalafon/InfoDirecciones/Listar');
    }

    $query = InfoDireccion::where('fecha_nacimiento', 'like', '%' . $request->filter . '%')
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

  public function show(InfoDireccion $info_direccion){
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
    return Inertia::render('Escalafon/InfoDirecciones/NuevoMostrar', compact('info_direccion'));
  }

  public function create()
  {
    $info_direccion = null;
    return Inertia::render('Escalafon/InfoDirecciones/NuevoMostrar', compact('info_direccion'));
  }

  public function store(Request $request)
  {
    $input = $request->validate([
      'ubigeo_id' => 'required',
      'direccion' => 'required',
      'referencia' => 'required',
      'tipo' => 'required',
      'persona_id' => 'required',
    ]);

    $info_direccion = new InfoDireccion;
    $info_direccion->ubigeo_id = $request->ubigeo_id;
    $info_direccion->direccion = $request->direccion;
    $info_direccion->referencia = $request->referencia;
    $info_direccion->tipo = $request->tipo;
    $info_direccion->persona_id = $request->persona_id;

    if ($info_direccion->save()) {
      $result = ['successMessage' => 'Usuario creada con éxito'];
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
    return redirect()->route('escalafon.info_direcciones.index')->with($result);
  }

  public function update(Request $request, InfoDireccion $info_direccion)
  {
    $input = $request->validate([
      'ubigeo_id' => 'required',
      'direccion' => 'required',
      'referencia' => 'required',
      'tipo' => 'required',
      'persona_id' => 'required',
    ]);

    $info_direccion->ubigeo_id = $request->ubigeo_id;
    $info_direccion->direccion = $request->direccion;
    $info_direccion->referencia = $request->referencia;
    $info_direccion->tipo = $request->tipo;
    $info_direccion->persona_id = $request->persona_id;

    if ($info_direccion->update()) {
      $result = ['successMessage' => 'Actualizado con éxito'];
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
    return redirect()->route('escalafon.info_direcciones.index')->with($result);
  }

  public function destroy(InfoDireccion $info_direccion){
    if ($info_direccion->delete()) {
      $result = ['successMessage' => 'Area eliminada con éxito'];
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
      $info_direccion = InfoDireccion::withTrashed()->findOrFail($id);
      $info_direccion->restore();
      $result = ['successMessage' => 'Area restaurada con éxito'];
    }
    catch(\Exception $e) {
      $result = ['errorMessage' => 'No se pudo restaurar el area'];
      \Log::warning('InfoDireccionController@restore, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());           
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
