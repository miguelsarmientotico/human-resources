<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TipoDocumentoArchivo;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;

class TipoDocumentoArchivoController extends Controller
{
  public function index(Request $request)
  {
    if(!$request->has('page')){
      return Inertia::render('Admin/General/TipoDocumentoArchivo/Listar');
    }

    $query = TipoDocumentoArchivo::where('nombre', 'like', '%' . $request->filter . '%')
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

  public function show(TipoDocumentoArchivo $tipo_documento_archivo){
    return Inertia::render('Admin/General/TipoDocumentoArchivo/Listar', compact('tipo_documento_archivo'));
  }

  public function create()
  {
    $tipo_documento_archivo = null;
    return Inertia::render('Admin/General/TipoDocumentoArchivo/Nuevo', compact('tipo_documento_archivo'));
  }

  public function store(Request $request)
  {
    $input = $request->validate([
      'nombre' => 'required',
    ]);

    $tipo_documento_archivo = new TipoDocumentoArchivo;
    $tipo_documento_archivo->nombre = $request->nombre;

    if ($tipo_documento_archivo->save()) {
      $result = ['successMessage' => 'Usuario creada con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo crear el usuario'];
    }

    return redirect()->route('general.tipo_documento_archivo.index')->with($result);
  }

  public function update(Request $request, TipoDocumentoArchivo $tipo_documento_archivo)
  {
    $input = $request->validate([
      'nombre' => 'required',
    ]);

    $tipo_documento_archivo->nombre = $request->nombre;

    if ($tipo_documento_archivo->update()) {
      $result = ['successMessage' => 'Actualizado con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo actualizar'];
    }

    return redirect()->route('general.tipo_documento_archivo.index')->with($result);
  }

  public function destroy(TipoDocumentoArchivo $tipo_documento_archivo){
    if ($tipo_documento_archivo->delete()) {
      $result = ['successMessage' => 'Area eliminada con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo eliminar el Area'];
    }

    return redirect()->back()->with($result);
  }

  public function restore($id) 
  {                   
    try {
      $tipo_documento_archivo = TipoDocumentoArchivo::withTrashed()->findOrFail($id);
      $tipo_documento_archivo->restore();
      $result = ['successMessage' => 'Area restaurada con éxito'];
    }
    catch(\Exception $e) {
      $result = ['errorMessage' => 'No se pudo restaurar el area'];
      \Log::warning('TipoDocumentoArchivoController@restore, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());           
    }        

    return redirect()->back()->with($result);
  }
}
