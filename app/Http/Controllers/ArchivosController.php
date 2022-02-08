<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Archivos;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;

class ArchivosController extends Controller
{
  public function index(Request $request)
  {
    if(!$request->has('page')){
      return Inertia::render('Escalafon/Archivo/Listar');
    }

    $query = Archivos::where('nombre', 'like', '%' . $request->filter . '%')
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

  public function show(Archivos $archivo){
    return Inertia::render('Escalafon/Archivo/Nuevo', compact('archivo'));
  }

  public function create()
  {
    $archivo = null;
    return Inertia::render('Escalafon/Archivo/NuevoArchivo', compact('archivo'));
  }

  public function store(Request $request)
  {
    $input = $request->validate([
      'nombre' => 'required',
      'descripcion' => 'required',
      'tipo_documento_archivo_id' => 'required',
      'mime_id' => 'required',
      'enlace' => 'required',
    ]);

    $archivo = new Archivos;
    $archivo->nombre = $request->nombre;
    $archivo->descripcion = $request->descripcion;
    $archivo->tipo_documento_archivo_id = $request->tipo_documento_archivo_id;
    $archivo->mime_id = $request->mime_id;
    $archivo->enlace = $request->enlace;

    if ($archivo->save()) {
      $result = ['successMessage' => 'Usuario creada con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo crear el usuario'];
    }

    return redirect()->route('escalafon.archivos.index')->with($result);
  }

  public function update(Request $request, Archivos $archivo)
  {
    $input = $request->validate([
      'nombre' => 'required',
      'descripcion' => 'required',
      'tipo_documento_archivo_id' => 'required',
      'mime_id' => 'required',
      'enlace' => 'required',
    ]);

    $archivo->nombre = $request->nombre;
    $archivo->descripcion = $request->descripcion;
    $archivo->tipo_documento_archivo_id = $request->tipo_documento_archivo_id;
    $archivo->mime_id = $request->mime_id;
    $archivo->enlace = $request->enlace;

    if ($archivo->update()) {
      $result = ['successMessage' => 'Actualizado con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo actualizar'];
    }

    return redirect()->route('escalafon.archivos.index')->with($result);
  }

  public function destroy(Archivos $archivo){
    if ($archivo->delete()) {
      $result = ['successMessage' => 'Area eliminada con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo eliminar el Area'];
    }

    return redirect()->back()->with($result);
  }

  public function restore($id) 
  {                   
    try {
      $archivo = Archivos::withTrashed()->findOrFail($id);
      $archivo->restore();
      $result = ['successMessage' => 'Area restaurada con éxito'];
    }
    catch(\Exception $e) {
      $result = ['errorMessage' => 'No se pudo restaurar el area'];
      \Log::warning('ArchivosController@restore, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());           
    }        

    return redirect()->back()->with($result);
  }
}
