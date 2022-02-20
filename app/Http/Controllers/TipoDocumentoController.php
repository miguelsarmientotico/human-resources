<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TipoDocumento;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;

class TipoDocumentoController extends Controller
{
  public function buscarDocuTipo()
  {
      $tipo_docs = TipoDocumento::select('id as value', 'descripcion as text')->get(); 
      return $tipo_docs;
  }
  
  public function index(Request $request)
  {
    if(!$request->has('page')){
      return Inertia::render('Escalafon/TipoDocumentos/Listar');
    }

    $query = TipoDocumento::where('descripcion', 'like', '%' . $request->filter . '%')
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

  public function show(TipoDocumento $tipo_documento){
    return Inertia::render('Escalafon/TipoDocumentos/NuevoMostrar', compact('tipo_documento'));
  }

  public function create()
  {
    $tipo_documento = null;
    return Inertia::render('Escalafon/TipoDocumentos/NuevoMostrar', compact('tipo_documento'));
  }

  public function store(Request $request)
  {
    $input = $request->validate([
      'descripcion' => 'required',
    ]);

    $tipo_documento = new TipoDocumento;
    $tipo_documento->descripcion = $request->descripcion;

    if ($tipo_documento->save()) {
      $result = ['successMessage' => 'Usuario creada con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo crear el usuario'];
    }

    return redirect()->route('escalafon.tipo_documentos.index')->with($result);
  }

  public function update(Request $request, TipoDocumento $tipo_documento)
  {
    $input = $request->validate([
      'descripcion' => 'required',
    ]);

    $tipo_documento->descripcion = $request->descripcion;

    if ($tipo_documento->update()) {
      $result = ['successMessage' => 'Actualizado con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo actualizar'];
    }

    return redirect()->route('escalafon.tipo_documentos.index')->with($result);
  }

  public function destroy(TipoDocumento $tipo_documento){
    if ($tipo_documento->delete()) {
      $result = ['successMessage' => 'Area eliminada con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo eliminar el Area'];
    }

    return redirect()->back()->with($result);
  }

  public function restore($id) 
  {                   
    try {
      $tipo_documento = TipoDocumento::withTrashed()->findOrFail($id);
      $tipo_documento->restore();
      $result = ['successMessage' => 'Area restaurada con éxito'];
    }
    catch(\Exception $e) {
      $result = ['errorMessage' => 'No se pudo restaurar el area'];
      \Log::warning('TipoDocumentoController@restore, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());           
    }        

    return redirect()->back()->with($result);
  }
}
