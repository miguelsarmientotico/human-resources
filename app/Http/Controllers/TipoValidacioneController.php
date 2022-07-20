<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TipoValidacione;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;

class TipoValidacioneController extends Controller
{
  public function index(Request $request)
  {
    $tipo_validaciones = TipoValidacione::select('*')->get();
    if(!$request->has('page')){
      return Inertia::render('Escalafon/TipoValidaciones/Listar', compact('tipo_validaciones'));
    }

    $query = TipoValidacione::where('nombre', 'like', '%' . $request->filter . '%')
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

  public function show(TipoValidacione $tipo_validacione){
    $historial_usuario = new HistorialUsuarioController;
    $historial = new Request;
    $historial_t = array(
      "nombre_tabla" => "tipo_validaciones",
      "statement" => "view",
      "element" => $tipo_validacione,
    );
    $historial_usuario->store(json_decode(json_encode($historial_t)));
    return Inertia::render('Escalafon/TipoValidaciones/NuevoMostrar', compact('tipo_validacione'));
  }

  public function create()
  {
    $tipo_validacione = null;
    return Inertia::render('Escalafon/TipoValidaciones/NuevoMostrar', compact('tipo_validacione'));
  }

  public function store(Request $request)
  {

    $input = $request->validate([
      'nombre' => 'required',
      'url' => 'required',
    ]);

    $tipo_validacione = new TipoValidacione;
    $tipo_validacione->nombre = $request->nombre;
    $tipo_validacione->descripcion = $request->descripcion;
    $tipo_validacione->url = $request->url;

    if ($tipo_validacione->save()) {
      $result = ['successMessage' => 'TipoValidacione creada con éxito'];
    $historial_usuario = new HistorialUsuarioController;
    $historial = new Request;
    $historial_t = array(
      "nombre_tabla" => "tipo_validaciones",
      "statement" => "insert",
      "element" => $tipo_validacione,
    );
    $historial_usuario->store(json_decode(json_encode($historial_t)));
    } else {
      $result = ['errorMessage' => 'No se pudo crear el TipoValidacione'];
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
    return redirect()->route('escalafon.tipo_validaciones.index')->with($result);
  }

  public function update(Request $request, TipoValidacione $tipo_validacione)
  {
    $input = $request->validate([
      'nombre' => 'required',
      'url' => 'required',
    ]);

    $tipo_validacione->nombre = $request->nombre;
    $tipo_validacione->descripcion = $request->descripcion;
    $tipo_validacione->url = $request->url;

    if ($tipo_validacione->update()) {
      $result = ['successMessage' => 'Actualizado con éxito'];
    $historial_usuario = new HistorialUsuarioController;
    $historial = new Request;
    $historial_t = array(
      "nombre_tabla" => "tipo_validaciones",
      "statement" => "update",
      "element" => $tipo_validacione,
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
    return redirect()->route('escalafon.tipo_validaciones.index')->with($result);
  }

  public function destroy(TipoValidacione $tipo_validacione){
    if ($tipo_validacione->delete()) {
      $result = ['successMessage' => 'TipoValidacione eliminada con éxito'];
    $historial_usuario = new HistorialUsuarioController;
    $historial = new Request;
    $historial_t = array(
      "nombre_tabla" => "tipo_validaciones",
      "statement" => "destroy",
      "element" => $tipo_validacione,
    );
    $historial_usuario->store(json_decode(json_encode($historial_t)));
    } else {
      $result = ['errorMessage' => 'No se pudo eliminar el TipoValidacione'];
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
      $tipo_validacione = TipoValidacione::withTrashed()->findOrFail($id);
      $tipo_validacione->restore();
      $result = ['successMessage' => 'TipoValidacione restaurada con éxito'];
    $historial_usuario = new HistorialUsuarioController;
    $historial = new Request;
    $historial_t = array(
      "nombre_tabla" => "tipo_validaciones",
      "statement" => "restore",
      "element" => $tipo_validacione,
    );
    $historial_usuario->store(json_decode(json_encode($historial_t)));
    }
    catch(\Exception $e) {
      $result = ['errorMessage' => 'No se pudo restaurar el TipoValidacione'];
            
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
