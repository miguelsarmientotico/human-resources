<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TipoFamilia;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;

class TipoFamiliaController extends Controller
{
    //
  public function index(Request $request)
  {
    if(!$request->has('page')){
      return Inertia::render('Escalafon/TipoFamilias/Listar');
    }

    $query = TipoFamilia::where('descripcion', 'like', '%' . $request->filter . '%')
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

  public function show(TipoFamilia $tipo_familia){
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
    return Inertia::render('Escalafon/TipoFamilias/NuevoMostrar', compact('tipo_familia'));
  }

  public function create()
  {
    $tipo_familia = null;
    return Inertia::render('Escalafon/TipoFamilias/NuevoMostrar', compact('tipo_familia'));
  }

  public function store(Request $request)
  {
    $input = $request->validate([
      'descripcion' => 'required',
    ]);

    $tipo_familia = new TipoFamilia;
    $tipo_familia->descripcion = $request->descripcion;

    if ($tipo_familia->save()) {
      $result = ['successMessage' => 'Tipo de Familiar creado con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo crear el Tipo de Familiar'];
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
    return redirect()->route('escalafon.tipo_familias.index')->with($result);
  }

  public function update(Request $request, TipoFamilia $tipo_familia)
  {
    $input = $request->validate([
      'descripcion' => 'required',
    ]);

    $tipo_familia->descripcion = $request->descripcion;

    if ($tipo_familia->update()) {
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
    return redirect()->route('escalafon.tipo_familias.index')->with($result);
  }

  public function destroy(TipoFamilia $tipo_familia){
    if ($tipo_familia->delete()) {
      $result = ['successMessage' => 'Tipo de Familiar eliminado con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo eliminar el Tipo de Familiar'];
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
      $tipo_familia = TipoFamilia::withTrashed()->findOrFail($id);
      $tipo_familia->restore();
      $result = ['successMessage' => 'Tipo de Familiar restaurado con éxito'];
    }
    catch(\Exception $e) {
      $result = ['errorMessage' => 'No se pudo restaurar el Tipo de Familiar'];
      \Log::warning('TipoFamiliaController@restore, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());           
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

  public function AllTipoFamiliar(){
    \Log::info("ingrese al controlador de familia");
    $tipo_familia = TipoFamilia::select('id as value', 'descripcion as text')
    ->where("id","!=",4)
    ->get();
    // ->whereNotIn('id',$estudio_seleccionado_temp)->get();
    return $tipo_familia;
  }

}
