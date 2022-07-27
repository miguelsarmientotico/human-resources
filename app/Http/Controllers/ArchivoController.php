<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Archivo;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;

class ArchivoController extends Controller
{
  public function index(Request $request)
  {
    if(!$request->has('page')){
      return Inertia::render('Escalafon/Archivos/Listar');
    }

    $query = Archivo::where('nombre', 'like', '%' . $request->filter . '%')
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

  public function show(Archivo $archivo){
    $historial_usuario = new HistorialUsuarioController;
    $historial = new Request;
    $historial_t = array(
      "nombre_tabla" => "archivos",
      "statement" => "view",
      "element" => $archivo,
    );
    $historial_usuario->store(json_decode(json_encode($historial_t)));
    return Inertia::render('Escalafon/Archivos/NuevoMostrar', compact('archivo'));
  }

  public function create()
  {
    $archivo = null;
    return Inertia::render('Escalafon/Archivos/NuevoMostrar', compact('archivo'));
  }

  public function store(Request $request)
  {
    $input = $request->validate([
      'nombre' => 'required',
      'mime' => 'required',
      'path' => 'required',
      'ext' => 'required',
    ]);

    $archivo = new Archivo;
    $archivo->nombre = $request->nombre;
    $archivo->mime = $request->mime;
    $archivo->path = $request->path;
    $archivo->ext = $request->ext;

    if ($archivo->save()) {
      $result = ['successMessage' => 'Usuario creada con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo crear el usuario'];
    }
    $historial_usuario = new HistorialUsuarioController;
    $historial = new Request;
    $historial_t = array(
      "nombre_tabla" => "archivos",
      "statement" => "insert",
      "element" => $archivo,
    );
    $historial_usuario->store(json_decode(json_encode($historial_t)));

    return redirect()->route('escalafon.archivos.index')->with($result);
  }

  public function update(Request $request, Archivo $archivo)
  {
    $input = $request->validate([
      'nombre' => 'required',
      'mime' => 'required',
      'path' => 'required',
      'ext' => 'required',
    ]);

    $archivo->nombre = $request->nombre;
    $archivo->mime = $request->mime;
    $archivo->path = $request->path;
    $archivo->ext = $request->ext;

    if ($archivo->update()) {
      $result = ['successMessage' => 'Actualizado con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo actualizar'];
    }
    $historial_usuario = new HistorialUsuarioController;
    $historial = new Request;
    $historial_t = array(
      "nombre_tabla" => "archivos",
      "statement" => "update",
      "element" => $archivo,
    );
    $historial_usuario->store(json_decode(json_encode($historial_t)));

    return redirect()->route('escalafon.archivos.index')->with($result);
  }

  public function destroy(Archivo $archivo){
    if ($archivo->delete()) {
      $result = ['successMessage' => 'Area eliminada con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo eliminar el Area'];
    }

    $historial_usuario = new HistorialUsuarioController;
    $historial = new Request;
    $historial_t = array(
      "nombre_tabla" => "archivos",
      "statement" => "destroy",
      "element" => $archivo,
    );
    $historial_usuario->store(json_decode(json_encode($historial_t)));
    return redirect()->back()->with($result);
  }

  public function restore($id) 
  {                   
    try {
      $archivo = Archivo::withTrashed()->findOrFail($id);
      $archivo->restore();
      $result = ['successMessage' => 'Area restaurada con éxito'];
      $historial_usuario = new HistorialUsuarioController;
      $historial = new Request;
      $historial_t = array(
        "nombre_tabla" => "archivo",
        "statement" => "restore",
        "element" => $archivo,
      );
      $historial_usuario->store(json_decode(json_encode($historial_t)));
    }
    catch(\Exception $e) {
      $result = ['errorMessage' => 'No se pudo restaurar el area'];
      \Log::warning('ArchivoController@restore, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());           
    }        

    return redirect()->back()->with($result);
  }
}
