<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\InfoIdioma;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;

class InfoIdiomaController extends Controller
{
    //
  public function index(Request $request)
  {
    if(!$request->has('page')){
      return Inertia::render('Escalafon/InfoIdiomas/Listar');
    }

    $query = InfoIdioma::where('es_principal', 'like', '%' . $request->filter . '%')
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

  public function show(InfoIdioma $info_idioma){
    $historial_usuario = new HistorialUsuarioController;
    $historial = new Request;
    $historial_t = array(
      "nombre_tabla" => "info_idiomas",
      "statement" => "view",
      "element" => $info_idioma,
    );
    $historial_usuario->store(json_decode(json_encode($historial_t)));
    return Inertia::render('Escalafon/InfoIdiomas/NuevoMostrar', compact('info_idioma'));
  }

  public function create()
  {
    $info_idioma = null;
    return Inertia::render('Escalafon/InfoIdiomas/NuevoMostrar', compact('info_idioma'));
  }

  public function store(Request $request)
  {
    $input = $request->validate([
      'idioma_id' => 'required',
      'es_principal' => 'required',
      'nivel_conversacion' => 'required',
      'nivel_escritura' => 'required',
      'documento_legajo_id' => 'required',
    ]);

    $info_idioma = new InfoIdioma;
    $info_idioma->idioma_id = $request->idioma_id;
    $info_idioma->es_principal = $request->es_principal;
    $info_idioma->nivel_conversacion = $request->nivel_conversacion;
    $info_idioma->nivel_escritura = $request->nivel_escritura;
    $info_idioma->documento_legajo_id = $request->documento_legajo_id;

    if ($info_idioma->save()) {
      $result = ['successMessage' => 'Usuario creada con éxito'];
    $historial_usuario = new HistorialUsuarioController;
    $historial = new Request;
    $historial_t = array(
      "nombre_tabla" => "info_idiomas",
      "statement" => "insert",
      "element" => $info_idioma,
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
    return redirect()->route('escalafon.info_idiomas.index')->with($result);
  }

  public function update(Request $request, InfoIdioma $info_idioma)
  {
    $input = $request->validate([
      'idioma_id' => 'required',
      'es_principal' => 'required',
      'nivel_conversacion' => 'required',
      'nivel_escritura' => 'required',
    ]);

    $info_idioma->idioma_id = $request->idioma_id;
    $info_idioma->es_principal = $request->es_principal;
    $info_idioma->nivel_conversacion = $request->nivel_conversacion;
    $info_idioma->nivel_escritura = $request->nivel_escritura;

    if ($info_idioma->update()) {
      $result = ['successMessage' => 'Actualizado con éxito'];
    $historial_usuario = new HistorialUsuarioController;
    $historial = new Request;
    $historial_t = array(
      "nombre_tabla" => "info_idiomas",
      "statement" => "update",
      "element" => $info_idioma,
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
    return redirect()->route('escalafon.info_idiomas.index')->with($result);
  }

  public function destroy(InfoIdioma $info_idioma){
    if ($info_idioma->delete()) {
      $result = ['successMessage' => 'Area eliminada con éxito'];
    $historial_usuario = new HistorialUsuarioController;
    $historial = new Request;
    $historial_t = array(
      "nombre_tabla" => "info_idiomas",
      "statement" => "destroy",
      "element" => $info_idioma,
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
      $info_idioma = InfoIdioma::withTrashed()->findOrFail($id);
      $info_idioma->restore();
      $result = ['successMessage' => 'Area restaurada con éxito'];
    $historial_usuario = new HistorialUsuarioController;
    $historial = new Request;
    $historial_t = array(
      "nombre_tabla" => "info_idiomas",
      "statement" => "restore",
      "element" => $info_idioma,
    );
    $historial_usuario->store(json_decode(json_encode($historial_t)));
    }
    catch(\Exception $e) {
      $result = ['errorMessage' => 'No se pudo restaurar el area'];
      \Log::warning('InfoIdiomaController@restore, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());           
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
