<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TipoPeriodo;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;

class TipoPeriodoController extends Controller
{
    //
  public function index(Request $request)
  {
    if(!$request->has('page')){
      return Inertia::render('Escalafon/TipoPeriodos/Listar');
    }

    $query = TipoPeriodo::where('descripcion', 'like', '%' . $request->filter . '%')
    //$query = TipoPeriodos::join('')->where('descripcion', 'like', '%' . $request->filter . '%')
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

  public function show(TipoPeriodo $tipo_periodo){
    $historial_usuario = new HistorialUsuarioController;
    $historial = new Request;
    $historial_t = array(
      "nombre_tabla" => "tipo_periodos",
      "statement" => "view",
      "element" => $tipo_periodo,
    );
    $historial_usuario->store(json_decode(json_encode($historial_t)));
    return Inertia::render('Escalafon/TipoPeriodos/NuevoMostrar', compact('tipo_periodo'));
  }

  public function create()
  {
    $tipo_periodo = null;
    return Inertia::render('Escalafon/TipoPeriodos/NuevoMostrar', compact('tipo_periodo'));
  }

  public function store(Request $request)
  {
    $input = $request->validate([
      'descripcion' => 'required',
    ]);

    $tipo_periodo = new TipoPeriodo;
    $tipo_periodo->descripcion = $request->descripcion;

    if ($tipo_periodo->save()) {
      $result = ['successMessage' => 'Tipo de Periodo creado con éxito'];
    $historial_usuario = new HistorialUsuarioController;
    $historial = new Request;
    $historial_t = array(
      "nombre_tabla" => "tipo_periodos",
      "statement" => "insert",
      "element" => $tipo_periodo,
    );
    $historial_usuario->store(json_decode(json_encode($historial_t)));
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
    return redirect()->route('escalafon.tipo_periodos.index')->with($result);
  }

  public function update(Request $request, TipoPeriodo $tipo_periodo)
  {
    $input = $request->validate([
      'descripcion' => 'required',
    ]);

    $tipo_periodo->descripcion = $request->descripcion;

    if ($tipo_periodo->update()) {
      $result = ['successMessage' => 'Actualizado con éxito'];
    $historial_usuario = new HistorialUsuarioController;
    $historial = new Request;
    $historial_t = array(
      "nombre_tabla" => "tipo_periodos",
      "statement" => "update",
      "element" => $tipo_periodo,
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
    return redirect()->route('escalafon.tipo_periodos.index')->with($result);
  }

  public function destroy(TipoPeriodo $tipo_periodo){
    if ($tipo_periodo->delete()) {
      $result = ['successMessage' => 'Tipo de Periodo eliminado con éxito'];
    $historial_usuario = new HistorialUsuarioController;
    $historial = new Request;
    $historial_t = array(
      "nombre_tabla" => "tipo_periodos",
      "statement" => "destroy",
      "element" => $tipo_periodo,
    );
    $historial_usuario->store(json_decode(json_encode($historial_t)));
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
      $tipo_periodo = TipoPeriodo::withTrashed()->findOrFail($id);
      $tipo_periodo->restore();
      $result = ['successMessage' => 'Tipo de Periodo restaurado con éxito'];
    $historial_usuario = new HistorialUsuarioController;
    $historial = new Request;
    $historial_t = array(
      "nombre_tabla" => "tipo_periodos",
      "statement" => "restore",
      "element" => $tipo_periodo,
    );
    $historial_usuario->store(json_decode(json_encode($historial_t)));
    }
    catch(\Exception $e) {
      $result = ['errorMessage' => 'No se pudo restaurar el Tipo de Periodo'];
      \Log::warning('TipoPeriodoController@restore, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());           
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
