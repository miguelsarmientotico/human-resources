<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TipoLicencia;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;

class TipoLicenciaController extends Controller
{
    //
  public function index(Request $request)
  {
    if(!$request->has('page')){
      return Inertia::render('Escalafon/TipoLicencias/Listar');
    }

    $query = TipoLicencia::where('descripcion', 'like', '%' . $request->filter . '%')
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

  public function show(TipoLicencia $tipo_licencia){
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
    return Inertia::render('Escalafon/TipoLicencias/NuevoMostrar', compact('tipo_licencia'));
  }

  public function create()
  {
    $tipo_licencia = null;
    return Inertia::render('Escalafon/TipoLicencias/NuevoMostrar', compact('tipo_licencia'));
  }

  public function store(Request $request)
  {
    $input = $request->validate([
      'descripcion' => 'required',
    ]);

    $tipo_licencia = new TipoLicencia;
    $tipo_licencia->descripcion = $request->descripcion;

    if ($tipo_licencia->save()) {
      $result = ['successMessage' => 'Tipo de Licencia creado con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo crear el Tipo de Licencia'];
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
    return redirect()->route('escalafon.tipo_licencias.index')->with($result);
  }

  public function update(Request $request, TipoLicencia $tipo_licencia)
  {
    $input = $request->validate([
      'descripcion' => 'required',
    ]);

    $tipo_licencia->descripcion = $request->descripcion;

    if ($tipo_licencia->update()) {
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
    return redirect()->route('escalafon.tipo_licencias.index')->with($result);
  }

  public function destroy(TipoLicencia $tipo_licencia){
    if ($tipo_licencia->delete()) {
      $result = ['successMessage' => 'Tipo de Licencia eliminado con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo eliminar el Tipo de Licencia'];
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
      $tipo_licencia = TipoLicencia::withTrashed()->findOrFail($id);
      $tipo_licencia->restore();
      $result = ['successMessage' => 'Tipo de Licencia restaurado con éxito'];
    }
    catch(\Exception $e) {
      $result = ['errorMessage' => 'No se pudo restaurar el Tipo de Licencia'];
      \Log::warning('TipoLicenciaController@restore, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());           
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
