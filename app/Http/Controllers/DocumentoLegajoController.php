<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DocumentoLegajo;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;

class DocumentoLegajoController extends Controller
{
    //
  public function index(Request $request)
  {
    if(!$request->has('page')){
      return Inertia::render('Escalafon/DocumentoLegajos/Listar');
    }

    $query = DocumentoLegajo::where('email', 'like', '%' . $request->filter . '%')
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

  public function show(DocumentoLegajo $documento_legajo){
    return Inertia::render('Escalafon/DocumentoLegajos/NuevoMostrar', compact('documento_legajo'));
  }

  public function create()
  {
    $documento_legajo = null;
    return Inertia::render('Escalafon/DocumentoLegajos/NuevoMostrar', compact('documento_legajo'));
  }

  public function store(Request $request)
  {
    $input = $request->validate([
      'archivo_id' => 'required',
      'tipo_documento_legajo_id' => 'required',
    ]);

    $documento_legajo = new DocumentoLegajo;
    $documento_legajo->archivo_id = $request->archivo_id;
    $documento_legajo->tipo_documento_legajo_id = $request->tipo_documento_legajo_id;

    if ($documento_legajo->save()) {
      $result = ['successMessage' => 'Usuario creada con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo crear el usuario'];
    }

    return redirect()->route('admin.documento_legajos.index')->with($result);
  }

  public function update(Request $request, DocumentoLegajo $documento_legajo)
  {
    $input = $request->validate([
      'archivo_id' => 'required',
      'tipo_documento_legajo_id' => 'required',
    ]);

    $documento_legajo->archivo_id = $request->archivo_id;
    $documento_legajo->tipo_documento_legajo_id = $request->tipo_documento_legajo_id;

    if ($documento_legajo->update()) {
      $result = ['successMessage' => 'Actualizado con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo actualizar'];
    }

    return redirect()->route('admin.documento_legajos.index')->with($result);
  }

  public function destroy(DocumentoLegajo $documento_legajo){
    if ($documento_legajo->delete()) {
      $result = ['successMessage' => 'Area eliminada con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo eliminar el Area'];
    }

    return redirect()->back()->with($result);
  }

  public function restore($id) 
  {                   
    try {
      $documento_legajo = DocumentoLegajo::withTrashed()->findOrFail($id);
      $documento_legajo->restore();
      $result = ['successMessage' => 'Area restaurada con éxito'];
    }
    catch(\Exception $e) {
      $result = ['errorMessage' => 'No se pudo restaurar el area'];
      \Log::warning('DocumentoLegajoController@restore, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());           
    }        

    return redirect()->back()->with($result);
  }
}
