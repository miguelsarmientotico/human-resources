<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Familia;
use App\Models\Persona;
use App\Models\TipoFamilia;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;

class FamiliaController extends Controller
{
  public function index(Request $request)
  {
    if(!$request->has('page')){
      return Inertia::render('Escalafon/Familias/Listar');
    }

    $query = Familia::where('titular_persona_id', 'like', '%' . $request->filter . '%')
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

  public function show(Familia $familia){
    $personas = Persona::select('id', 'nombres')->get();
    $tipo_familias = TipoFamilia::select('id', 'descripcion')->get();
    $historial_usuario = new HistorialUsuarioController;
    $historial = new Request;
    $historial_t = array(
      "nombre_tabla" => "familias",
      "statement" => "view",
      "element" => $familia,
    );
    $historial_usuario->store(json_decode(json_encode($historial_t)));
    return Inertia::render('Escalafon/Familias/NuevoMostrar', compact('familia', 'personas', 'tipo_familias'));
  }

  public function create()
  {
    $familia = null;
    $personas = Persona::select('id', 'nombres')->get();
    $tipo_familias = TipoFamilia::select('id', 'descripcion')->get();
    return Inertia::render('Escalafon/Familias/NuevoMostrar', compact('familia', 'personas', 'tipo_familias'));
  }

  public function store(Request $request)
  {
    $input = $request->validate([
      'titular_persona_id' => 'required',
      'familiar_persona_id' => 'required',
      'tipo_familia_id' => 'required',
    ]);

    $familia = new Familia;
    $familia->titular_persona_id = $request->titular_persona_id;
    $familia->familiar_persona_id = $request->familiar_persona_id;
    $familia->tipo_familia_id = $request->tipo_familia_id;

    if ($familia->save()) {
      $result = ['successMessage' => 'Usuario creada con éxito'];
    $historial_usuario = new HistorialUsuarioController;
    $historial = new Request;
    $historial_t = array(
      "nombre_tabla" => "familias",
      "statement" => "insert",
      "element" => $familia,
    );
    $historial_usuario->store(json_decode(json_encode($historial_t)));
    } else {
      $result = ['errorMessage' => 'No se pudo crear el usuario'];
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
    return redirect()->route('escalafon.familias.index')->with($result);
  }

  public function update(Request $request, Familia $familia)
  {
    $input = $request->validate([
      'titular_persona_id' => 'required',
      'familiar_persona_id' => 'required',
      'tipo_familia_id' => 'required',
    ]);

    $familia->titular_persona_id = $request->titular_persona_id;
    $familia->familiar_persona_id = $request->familiar_persona_id;
    $familia->tipo_familia_id = $request->tipo_familia_id;

    if ($familia->update()) {
      $result = ['successMessage' => 'Actualizado con éxito'];
    $historial_usuario = new HistorialUsuarioController;
    $historial = new Request;
    $historial_t = array(
      "nombre_tabla" => "familias",
      "statement" => "update",
      "element" => $familia,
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
    return redirect()->route('escalafon.familias.index')->with($result);
  }

  public function destroy(Familia $familia){
    if ($familia->delete()) {
      $result = ['successMessage' => 'Area eliminada con éxito'];
    $historial_usuario = new HistorialUsuarioController;
    $historial = new Request;
    $historial_t = array(
      "nombre_tabla" => "familias",
      "statement" => "destroy",
      "element" => $familia,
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
      $familia = Familia::withTrashed()->findOrFail($id);
      $familia->restore();
      $result = ['successMessage' => 'Area restaurada con éxito'];
    $historial_usuario = new HistorialUsuarioController;
    $historial = new Request;
    $historial_t = array(
      "nombre_tabla" => "familias",
      "statement" => "restore",
      "element" => $familia,
    );
    $historial_usuario->store(json_decode(json_encode($historial_t)));
    }
    catch(\Exception $e) {
      $result = ['errorMessage' => 'No se pudo restaurar el area'];
      \Log::warning('FamiliaController@restore, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());           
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
