<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DocumentoDemo;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;

class DocumentoDemoController extends Controller
{
  public function index(Request $request)
  {
    $documento_demos = DocumentoDemo::select('*')->get();
    if(!$request->has('page')){
      return Inertia::render('EmisionDocumentos/Documentos/DocumentoDemo/Listar', compact('documento_demos'));
    }

    $query = DocumentoDemo::where('user_id', 'like', '%' . $request->filter . '%')
      ->orderBy('id', 'ASC');

    $sortby = $request->sortby;

    if ($sortby && !empty($sortby)) {                        
      $sortdirection = $request->sortdesc == "true" ? 'desc' : 'asc';
      $query = $query->orderBy($sortby, $sortdirection);
    }
    else {
      //$query = $query->withTrashed();
    }      

    return $query->paginate($request->size);
  }  

  public function show(DocumentoDemo $documento_demo){
    //dd($dependencia);
    $documento_demos = DocumentoDemo::select('id', 'nombre')->get();
    /*
    $historial_usuario = new HistorialUsuarioController;
    $historial = new Request;
    $historial_t = array(
      "nombre_tabla" => "documento_demos",
      "statement" => "view",
      "element" => $documento_demo,
    );
    $historial_usuario->store(json_decode(json_encode($historial_t)));
    */
    return Inertia::render('EmisionDocumentos/Documentos/DocumentoDemo/NuevoMostrar', compact('documento_demo','documento_demos'));
  }

  public function create()
  {
    $documento_demo = null;
    $documento_demos = DocumentoDemo::select('*')->get();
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
    return Inertia::render('EmisionDocumentos/Documentos/DocumentoDemo/NuevoMostrar', compact('documento_demo', 'documento_demos'));
  }

  public function store(Request $request)
  {

    $input = $request->validate([
      'nombre' => 'required',
      'acronimo' => 'required',
      'short' => 'required',
    ]);

    $documento_demo = new DocumentoDemo;
    $documento_demo->nombre = $request->nombre;
    $documento_demo->parent_id = $request->parent_id;
    $documento_demo->acronimo = $request->acronimo;
    $documento_demo->short = $request->short;

    if ($documento_demo->save()) {
      $result = ['successMessage' => 'DocumentoDemo creada con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo crear el DocumentoDemo'];
    }
    $historial_usuario = new HistorialUsuarioController;
    $historial = new Request;
    $historial_t = array(
      "nombre_tabla" => "documento_demos",
      "statement" => "insert",
      "element" => $documento_demo,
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

    return redirect()->route('emision_documentos.documentos.documento_demo.index')->with($result);
  }

  public function update(Request $request, DocumentoDemo $documento_demo)
  {
    $input = $request->validate([
      'nombre' => 'required',
      'acronimo' => 'required',
      'short' => 'required',
    ]);

    $documento_demo->nombre = $request->nombre;
    $documento_demo->parent_id = $request->parent_id;
    $documento_demo->acronimo = $request->acronimo;
    $documento_demo->short = $request->short;

    if ($documento_demo->update()) {
      $result = ['successMessage' => 'Actualizado con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo actualizar'];
    }
    $historial_usuario = new HistorialUsuarioController;
    $historial = new Request;
    $historial_t = array(
      "nombre_tabla" => "documento_demos",
      "statement" => "update",
      "element" => $documento_demo,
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
    return redirect()->route('emision_documentos.documentos.documento_demo.index')->with($result);
  }

  public function destroy(DocumentoDemo $documento_demo){
    if ($documento_demo->delete()) {
      $result = ['successMessage' => 'DocumentoDemo eliminada con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo eliminar el DocumentoDemo'];
    }

    $historial_usuario = new HistorialUsuarioController;
    $historial = new Request;
    $historial_t = array(
      "nombre_tabla" => "documento_demos",
      "statement" => "destroy",
      "element" => $documento_demo,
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
      $documento_demo = DocumentoDemo::withTrashed()->findOrFail($id);
      $documento_demo->restore();
      $result = ['successMessage' => 'DocumentoDemo restaurada con éxito'];
      $historial_usuario = new HistorialUsuarioController;
      $historial = new Request;
      $historial_t = array(
        "nombre_tabla" => "documento_demos",
        "statement" => "restore",
        "element" => $documento_demo,
      );
      $historial_usuario->store(json_decode(json_encode($historial_t)));
    }
    catch(\Exception $e) {
      $result = ['errorMessage' => 'No se pudo restaurar el DocumentoDemo'];           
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