<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DocumentoLegajo;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;

class DocumentoLegajoController extends Controller
{
    //
  public function index(Request $request)
  {
    if(!$request->has('page')){
      return Inertia::render('Escalafon/DocumentoLegajos/Listar');
    }

    $query = DocumentoLegajo::where('email', 'like', '%' . $request->filter . '%')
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

  public function show(DocumentoLegajo $documento_legajo){
    $historial_usuario = new HistorialUsuarioController;
    $historial = new Request;
    $historial_t = array(
      "nombre_tabla" => "documento_legajos",
      "statement" => "view",
      "element" => $documento_legajo,
    );
    $historial_usuario->store(json_decode(json_encode($historial_t)));
    return Inertia::render('Escalafon/DocumentoLegajos/NuevoMostrar', compact('documento_legajo'));
  }

  public function create()
  {
    $documento_legajo = null;
    return Inertia::render('Escalafon/DocumentoLegajos/NuevoMostrar', compact('documento_legajo'));
  }

  public function store($request)
  {
    $documento_legajo = new DocumentoLegajo;
    $documento_legajo->archivo_id = $request->archivo_id;
    $documento_legajo->tipo_documento_legajo_id = $request->tipo_documento_legajo_id;
    $documento_legajo->rol_informacion_documento_legajo_id = $request->rol_informacion_documento_legajo_id;

    if ($documento_legajo->save()) {
      $result = ['successMessage' => 'Usuario creada con éxito'];
      $historial_usuario = new HistorialUsuarioController;
      $historial = new Request;
      $historial_t = array(
        "nombre_tabla" => "documento_legajos",
        "statement" => "insert",
        "element" => $documento_legajo,
      );
      $historial_usuario->store(json_decode(json_encode($historial_t)));
    } else {
      $result = ['errorMessage' => 'No se pudo crear el usuario'];
    }
    return $documento_legajo;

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
    //return redirect()->route('admin.documento_legajos.index')->with($result);
  }

  public function update(Request $request, DocumentoLegajo $documento_legajo)
  {
    $input = $request->validate([
      'archivo_id' => 'required',
      'tipo_documento_legajo_id' => 'required',
    ]);

    $documento_legajo->archivo_id = $request->archivo_id;
    $documento_legajo->tipo_documento_legajo_id = $request->tipo_documento_legajo_id;

    if ($documento_legajo->update()) {
      $result = ['successMessage' => 'Actualizado con éxito'];
    $historial_usuario = new HistorialUsuarioController;
    $historial = new Request;
    $historial_t = array(
      "nombre_tabla" => "documento_legajos",
      "statement" => "update",
      "element" => $documento_legajo,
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
    return redirect()->route('admin.documento_legajos.index')->with($result);
  }

  public function destroy(DocumentoLegajo $documento_legajo){
    if ($documento_legajo->delete()) {
      $result = ['successMessage' => 'Area eliminada con éxito'];
    $historial_usuario = new HistorialUsuarioController;
    $historial = new Request;
    $historial_t = array(
      "nombre_tabla" => "documento_legajos",
      "statement" => "destroy",
      "element" => $documento_legajo,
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
      $documento_legajo = DocumentoLegajo::withTrashed()->findOrFail($id);
      $documento_legajo->restore();
      $result = ['successMessage' => 'Area restaurada con éxito'];
    $historial_usuario = new HistorialUsuarioController;
    $historial = new Request;
    $historial_t = array(
      "nombre_tabla" => "documento_legajos",
      "statement" => "restore",
      "element" => $documento_legajo,
    );
    $historial_usuario->store(json_decode(json_encode($historial_t)));
    }
    catch(\Exception $e) {
      $result = ['errorMessage' => 'No se pudo restaurar el area'];
      \Log::warning('DocumentoLegajoController@restore, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());           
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
