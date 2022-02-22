<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TipoDocumentoLegajo;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;

class TipoDocumentoLegajoController extends Controller
{
  public function index(Request $request)
  {
    if(!$request->has('page')){
      return Inertia::render('Escalafon/TipoDocumentoLegajos/Listar');
    }

    $query = TipoDocumentoLegajo::where('nombre', 'like', '%' . $request->filter . '%')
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

  public function show(TipoDocumentoLegajo $tipo_documento_legajo){
    return Inertia::render('Escalafon/TipoDocumentoLegajos/NuevoMostrar', compact('tipo_documento_legajo'));
  }

  public function create()
  {
    $tipo_documento_legajo = null;
    return Inertia::render('Escalafon/TipoDocumentoLegajos/NuevoMostrar', compact('tipo_documento_legajo'));
  }

  public function store(Request $request)
  {
    $input = $request->validate([
      'nombre' => 'required',
      'descripcion' => 'required',
      'extension' => 'required',
      'mime' => 'required',
    ]);

    $tipo_documento_legajo = new TipoDocumentoLegajo;
    $tipo_documento_legajo->nombre = $request->nombre;
    $tipo_documento_legajo->descripcion = $request->descripcion;
    $tipo_documento_legajo->extension = $request->extension;
    $tipo_documento_legajo->mime = $request->mime;

    if ($tipo_documento_legajo->save()) {
      $result = ['successMessage' => 'Tipo de Documento Legajo creado con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo crear el Tipo de Documento Legajo'];
    }

    return redirect()->route('escalafon.tipo_documento_legajos.index')->with($result);
  }

  public function update(Request $request, TipoDocumentoLegajo $tipo_documento_legajo)
  {
    $input = $request->validate([
      'nombre' => 'required',
      'descripcion' => 'required',
      'extension' => 'required',
      'mime' => 'required',
    ]);
    $tipo_documento_legajo->nombre = $request->nombre;
    $tipo_documento_legajo->descripcion = $request->descripcion;
    $tipo_documento_legajo->extension = $request->extension;
    $tipo_documento_legajo->mime = $request->mime;

    if ($tipo_documento_legajo->update()) {
      $result = ['successMessage' => 'Actualizado con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo actualizar'];
    }

    return redirect()->route('escalafon.tipo_documento_legajos.index')->with($result);
  }

  public function destroy(TipoDocumentoLegajo $tipo_documento_legajo){
    if ($tipo_documento_legajo->delete()) {
      $result = ['successMessage' => 'Tipo de Documento Legajo eliminado con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo eliminar el Tipo de Documento Legajo'];
    }

    return redirect()->back()->with($result);
  }

  public function restore($id) 
  {                   
    try {
      $tipo_documento_legajo = TipoDocumentoLegajo::withTrashed()->findOrFail($id);
      $tipo_documento_legajo->restore();
      $result = ['successMessage' => 'Tipo de Documento Legajo restaurado con éxito'];
    }
    catch(\Exception $e) {
      $result = ['errorMessage' => 'No se pudo restaurar el Tipo de Documento Legajo'];
      \Log::warning('TipoDocumentoLegajoController@restore, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());           
    }        

    return redirect()->back()->with($result);
  }
}
