<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TipoDocumentoArchivos;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;

class TipoDocumentoArchivosController extends Controller
{
    //
  public function index(Request $request)
  {
    if(!$request->has('page')){
      return Inertia::render('Admin/General/TipoDocumentoArchivo/Listar');
    }

    $query = TipoDocumentoArchivos::where('nombre', 'like', '%' . $request->filter . '%')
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

  public function show(TipoDocumentoArchivos $tipodocumentoarchivos){
    return Inertia::render('Admin/General/TipoDocumentoArchivo/Listar', compact('tipodocumentoarchivos'));
  }

  public function create()
  {
    $tipodocumentoarchivos = null;
    return Inertia::render('Admin/General/TipoDocumentoArchivo/Nuevo', compact('tipodocumentoarchivos'));
  }

  public function store(Request $request)
  {
    $input = $request->validate([
      'nombre' => 'required',
    ]);

    $tipodocumentoarchivos = new TipoDocumentoArchivos;
    $tipodocumentoarchivos->nombre = $request->nombre;

    if ($tipodocumentoarchivos->save()) {
      $result = ['successMessage' => 'Usuario creada con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo crear el usuario'];
    }

    return redirect()->route('general.tipodocumentoarchivos.index')->with($result);
  }

  public function update(Request $request, TipoDocumentoArchivos $tipodocumentoarchivos)
  {
    $input = $request->validate([
      'nombre' => 'required',
    ]);

    $tipodocumentoarchivos->nombre = $request->nombre;

    if ($tipodocumentoarchivos->update()) {
      $result = ['successMessage' => 'Actualizado con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo actualizar'];
    }

    return redirect()->route('general.tipodocumentoarchivos.index')->with($result);
  }

  public function destroy(TipoDocumentoArchivos $tipodocumentoarchivos){
    if ($tipodocumentoarchivos->delete()) {
      $result = ['successMessage' => 'Area eliminada con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo eliminar el Area'];
    }

    return redirect()->back()->with($result);
  }

  public function restore($id) 
  {                   
    try {
      $tipodocumentoarchivos = TipoDocumentoArchivos::withTrashed()->findOrFail($id);
      $tipodocumentoarchivos->restore();
      $result = ['successMessage' => 'Area restaurada con éxito'];
    }
    catch(\Exception $e) {
      $result = ['errorMessage' => 'No se pudo restaurar el area'];
      \Log::warning('TipoDocumentoArchivosController@restore, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());           
    }        

    return redirect()->back()->with($result);
  }
}
