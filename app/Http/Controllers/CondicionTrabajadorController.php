<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TipoTrabajador;
use App\Models\CondicionTrabajador;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;

class CondicionTrabajadorController extends Controller
{
    //
  public function index(Request $request)
  {
    $tipo_trabajadores = TipoTrabajador::select('id', 'nombre')->get();
    if(!$request->has('page')){
      return Inertia::render('Escalafon/CondicionTrabajadores/Listar', compact('tipo_trabajadores'));
    }

    $query = CondicionTrabajador::with('tipo_trabajador')->where('nombre', 'like', '%' . $request->filter . '%')
    //$query = CondicionTrabajadores::join('')->where('descripcion', 'like', '%' . $request->filter . '%')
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

  public function show(CondicionTrabajador $condicion_trabajadore){

    $tipo_trabajadores = TipoTrabajador::select('id', 'nombre')->get();
    $historial_usuario = new HistorialUsuarioController;
    $historial = new Request;
    $historial_t = array(
      "nombre_tabla" => "condicion_trabajadores",
      "statement" => "niew",
      "element" => $condicion_trabajadore,
    );
    $historial_usuario->store(json_decode(json_encode($historial_t)));
    return Inertia::render('Escalafon/CondicionTrabajadores/NuevoMostrar', compact('condicion_trabajadore','tipo_trabajadores'));
  }

  public function create()
  {
    $tipo_trabajadores = TipoTrabajador::select('id', 'nombre')->get();
    $condicion_trabajadore = null;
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
    return Inertia::render('Escalafon/CondicionTrabajadores/NuevoMostrar', compact('condicion_trabajadore', 'tipo_trabajadores'));
  }

  public function store(Request $request)
  {
    $input = $request->validate([
      'nombre' => 'required',
      'descripcion' => 'required',
      'tipo_trabajador_id' => 'required',
    ]);

    $condicion_trabajadore = new CondicionTrabajador;
    $condicion_trabajadore->nombre = $request->nombre;
    $condicion_trabajadore->descripcion = $request->descripcion;
    $condicion_trabajadore->tipo_trabajador_id = $request->tipo_trabajador_id;

    if ($condicion_trabajadore->save()) {
      $result = ['successMessage' => 'Tipo de Periodo creado con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo crear el Tipo de Periodo'];
    }

    $historial_usuario = new HistorialUsuarioController;
    $historial = new Request;
    $historial_t = array(
      "nombre_tabla" => "condicion_trabajadores",
      "statement" => "insert",
      "element" => $condicion_trabajadore,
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
    return redirect()->route('escalafon.condicion_trabajadores.index')->with($result);
  }

  public function update(Request $request, CondicionTrabajador $condicion_trabajadore)
  {
    $input = $request->validate([
      'nombre' => 'required',
      'descripcion' => 'required',
      'tipo_trabajador_id' => 'required',
    ]);

    $condicion_trabajadore->nombre = $request->nombre;
    $condicion_trabajadore->descripcion = $request->descripcion;
    $condicion_trabajadore->tipo_trabajador_id = $request->tipo_trabajador_id;

    if ($condicion_trabajadore->update()) {
      $result = ['successMessage' => 'Actualizado con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo actualizar'];
    }

    $historial_usuario = new HistorialUsuarioController;
    $historial = new Request;
    $historial_t = array(
      "nombre_tabla" => "condicion_trabajadores",
      "statement" => "update",
      "element" => $condicion_trabajadore,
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
    return redirect()->route('escalafon.condicion_trabajadores.index')->with($result);
  }

  public function destroy(CondicionTrabajador $condicion_trabajadore){
    if ($condicion_trabajadore->delete()) {
      $result = ['successMessage' => 'Tipo de Periodo eliminado con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo eliminar el Tipo de Periodo'];
    }

    $historial_usuario = new HistorialUsuarioController;
    $historial = new Request;
    $historial_t = array(
      "nombre_tabla" => "condicion_trabajadores",
      "statement" => "destroy",
      "element" => $condicion_trabajadore,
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
      $condicion_trabajadore = CondicionTrabajador::withTrashed()->findOrFail($id);
      $condicion_trabajadore->restore();
      $result = ['successMessage' => 'Tipo de Periodo restaurado con éxito'];
    }
    catch(\Exception $e) {
      $result = ['errorMessage' => 'No se pudo restaurar el Tipo de Periodo'];
      \Log::warning('CondicionTrabajadorController@restore, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());           
    }        

    $historial_usuario = new HistorialUsuarioController;
    $historial = new Request;
    $historial_t = array(
      "nombre_tabla" => "condicion_trabajadores",
      "statement" => "restore",
      "element" => $condicion_trabajadore,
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
}
