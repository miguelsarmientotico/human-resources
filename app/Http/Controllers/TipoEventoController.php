<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TipoEvento;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;

class TipoEventoController extends Controller
{
    //
  public function index(Request $request)
  {
    if(!$request->has('page')){
      return Inertia::render('Escalafon/TipoEventos/Listar');
    }

    $query = TipoEvento::where('nombre', 'like', '%' . $request->filter . '%')
    //$query = TipoEventos::join('')->where('descripcion', 'like', '%' . $request->filter . '%')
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

  public function show(TipoEvento $tipo_evento){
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
    return Inertia::render('Escalafon/TipoEventos/NuevoMostrar', compact('tipo_evento'));
  }

  public function create()
  {
    $tipo_evento = null;
    return Inertia::render('Escalafon/TipoEventos/NuevoMostrar', compact('tipo_evento'));
  }

  public function store(Request $request)
  {
    $input = $request->validate([
      'nombre' => 'required',
      'descripcion' => 'required',
    ]);

    $tipo_evento = new TipoEvento;
    $tipo_evento->nombre = $request->nombre;
    $tipo_evento->descripcion = $request->descripcion;

    if ($tipo_evento->save()) {
      $result = ['successMessage' => 'Tipo de Periodo creado con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo crear el Tipo de Periodo'];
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
    return redirect()->route('escalafon.tipo_eventos.index')->with($result);
  }

  public function update(Request $request, TipoEvento $tipo_evento)
  {
    $input = $request->validate([
      'nombre' => 'required',
      'descripcion' => 'required',
    ]);

    $tipo_evento->nombre = $request->nombre;
    $tipo_evento->descripcion = $request->descripcion;

    if ($tipo_evento->update()) {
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
    return redirect()->route('escalafon.tipo_eventos.index')->with($result);
  }

  public function destroy(TipoEvento $tipo_evento){
    if ($tipo_evento->delete()) {
      $result = ['successMessage' => 'Tipo de Periodo eliminado con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo eliminar el Tipo de Periodo'];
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
      $tipo_evento = TipoEvento::withTrashed()->findOrFail($id);
      $tipo_evento->restore();
      $result = ['successMessage' => 'Tipo de Periodo restaurado con éxito'];
    }
    catch(\Exception $e) {
      $result = ['errorMessage' => 'No se pudo restaurar el Tipo de Periodo'];
      \Log::warning('TipoEventoController@restore, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());           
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
