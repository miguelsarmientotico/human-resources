<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TipoInstitucion;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;

class TipoInstitucionController extends Controller
{
    //
  public function index(Request $request)
  {
    if(!$request->has('page')){
      return Inertia::render('Escalafon/TipoInstituciones/Listar');
    }

    $query = TipoInstitucion::where('descripcion', 'like', '%' . $request->filter . '%')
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

  public function show(TipoInstitucion $tipo_institucione){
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
    return Inertia::render('Escalafon/TipoInstituciones/NuevoMostrar', compact('tipo_institucione'));
  }

  public function create()
  {
    $tipo_institucione = null;
    return Inertia::render('Escalafon/TipoInstituciones/NuevoMostrar', compact('tipo_institucione'));
  }

  public function store(Request $request)
  {
    $input = $request->validate([
      'descripcion' => 'required',
    ]);

    $tipo_institucione = new TipoInstitucion;
    $tipo_institucione->descripcion = $request->descripcion;

    if ($tipo_institucione->save()) {
      $result = ['successMessage' => 'Tipo de Institución creado con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo crear el Tipo de Institución'];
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
    return redirect()->route('escalafon.tipo_instituciones.index')->with($result);
  }

  public function update(Request $request, TipoInstitucion $tipo_institucione)
  {
    $input = $request->validate([
      'descripcion' => 'required',
    ]);

    $tipo_institucione->descripcion = $request->descripcion;

    if ($tipo_institucione->update()) {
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
    return redirect()->route('escalafon.tipo_instituciones.index')->with($result);
  }

  public function destroy(TipoInstitucion $tipo_institucione){
    if ($tipo_institucione->delete()) {
      $result = ['successMessage' => 'Tipo de Institución eliminado con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo eliminar el Tipo de Institución'];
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
      $tipo_institucione = TipoInstitucion::withTrashed()->findOrFail($id);
      $tipo_institucione->restore();
      $result = ['successMessage' => 'Tipo de Institución restaurado con éxito'];
    }
    catch(\Exception $e) {
      $result = ['errorMessage' => 'No se pudo restaurar el Tipo de Institución'];
      \Log::warning('TipoInstitucionController@restore, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());           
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
