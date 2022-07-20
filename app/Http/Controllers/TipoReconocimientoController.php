<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TipoReconocimiento;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;

class TipoReconocimientoController extends Controller
{
    //
  public function index(Request $request)
  {
    if(!$request->has('page')){
      return Inertia::render('Escalafon/TipoReconocimientos/Listar');
    }

    $query = TipoReconocimiento::where('descripcion', 'like', '%' . $request->filter . '%')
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

  public function show(TipoReconocimiento $tipo_reconocimiento){
    $historial_usuario = new HistorialUsuarioController;
    $historial = new Request;
    $historial_t = array(
      "nombre_tabla" => "tipo_reconocimientos",
      "statement" => "view",
      "element" => $tipo_reconocimiento,
    );
    $historial_usuario->store(json_decode(json_encode($historial_t)));
    return Inertia::render('Escalafon/TipoReconocimientos/NuevoMostrar', compact('tipo_reconocimiento'));
  }

  public function create()
  {
    $tipo_reconocimiento = null;
    return Inertia::render('Escalafon/TipoReconocimientos/NuevoMostrar', compact('tipo_reconocimiento'));
  }

  public function store(Request $request)
  {
    $input = $request->validate([
      'descripcion' => 'required',
    ]);

    $tipo_reconocimiento = new TipoReconocimiento;
    $tipo_reconocimiento->descripcion = $request->descripcion;

    if ($tipo_reconocimiento->save()) {
      $result = ['successMessage' => 'Tipo de Reconocimiento creado con éxito'];
    $historial_usuario = new HistorialUsuarioController;
    $historial = new Request;
    $historial_t = array(
      "nombre_tabla" => "tipo_reconocimientos",
      "statement" => "insert",
      "element" => $tipo_reconocimiento,
    );
    $historial_usuario->store(json_decode(json_encode($historial_t)));
    } else {
      $result = ['errorMessage' => 'No se pudo crear el Tipo de Reconocimiento'];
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
    return redirect()->route('escalafon.tipo_reconocimientos.index')->with($result);
  }

  public function update(Request $request, TipoReconocimiento $tipo_reconocimiento)
  {
    $input = $request->validate([
      'descripcion' => 'required',
    ]);

    $tipo_reconocimiento->descripcion = $request->descripcion;

    if ($tipo_reconocimiento->update()) {
      $result = ['successMessage' => 'Actualizado con éxito'];
    $historial_usuario = new HistorialUsuarioController;
    $historial = new Request;
    $historial_t = array(
      "nombre_tabla" => "tipo_reconocimientos",
      "statement" => "update",
      "element" => $tipo_reconocimiento,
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
    return redirect()->route('escalafon.tipo_reconocimientos.index')->with($result);
  }

  public function destroy(TipoReconocimiento $tipo_reconocimiento){
    if ($tipo_reconocimiento->delete()) {
      $result = ['successMessage' => 'Tipo de Reconocimiento eliminado con éxito'];
    $historial_usuario = new HistorialUsuarioController;
    $historial = new Request;
    $historial_t = array(
      "nombre_tabla" => "tipo_reconocimientos",
      "statement" => "destroy",
      "element" => $tipo_reconocimiento,
    );
    $historial_usuario->store(json_decode(json_encode($historial_t)));
    } else {
      $result = ['errorMessage' => 'No se pudo eliminar el Tipo de Reconocimiento'];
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
      $tipo_reconocimiento = TipoReconocimiento::withTrashed()->findOrFail($id);
      $tipo_reconocimiento->restore();
      $result = ['successMessage' => 'Tipo de Reconocimiento restaurado con éxito'];
    $historial_usuario = new HistorialUsuarioController;
    $historial = new Request;
    $historial_t = array(
      "nombre_tabla" => "tipo_reconocimientos",
      "statement" => "restore",
      "element" => $tipo_reconocimiento,
    );
    $historial_usuario->store(json_decode(json_encode($historial_t)));
    }
    catch(\Exception $e) {
      $result = ['errorMessage' => 'No se pudo restaurar el Tipo de Reconocimiento'];
      \Log::warning('TipoReconocimientoController@restore, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());           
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
