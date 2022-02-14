<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DocumentoIdentidad;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;

class DocumentoIdentidadController extends Controller
{
    //
  public function index(Request $request)
  {
    if(!$request->has('page')){
      return Inertia::render('Escalafon/DocumentoIdentidades/Listar');
    }

    $query = DocumentoIdentidad::where('numero_documento', 'like', '%' . $request->filter . '%')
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

  public function show(DocumentoIdentidad $documento_identidad){
    return Inertia::render('Escalafon/DocumentoIdentidades/NuevoMostrar', compact('documento_identidad'));
  }

  public function create()
  {
    $documento_identidad = null;
    return Inertia::render('Escalafon/DocumentoIdentidades/NuevoMostrar', compact('documento_identidad'));
  }

  public function store(Request $request)
  {
    $input = $request->validate([
      'tipo_documento_id' => 'required',
      'numero_documento' => 'required',
      'servicio_militar' => 'required',
      'arma_militar' => 'required',
      'clase_militar' => 'required',
      'grado_militar' => 'required',
      'persona_id' => 'required',
      'fecha_vencimiento' => 'required',
      'es_principal' => 'required',
      'categoria_licencia' => 'required',
    ]);

    $documento_identidad = new DocumentoIdentidad;
    $documento_identidad->tipo_documento_id = $request->tipo_documento_id;
    $documento_identidad->numero_documento = $request->numero_documento;
    $documento_identidad->servicio_militar = $request->servicio_militar;
    $documento_identidad->arma_militar = $request->arma_militar;
    $documento_identidad->clase_militar = $request->clase_militar;
    $documento_identidad->grado_militar = $request->grado_militar;
    $documento_identidad->persona_id = $request->persona_id;
    $documento_identidad->fecha_vencimiento = $request->fecha_vencimiento;
    $documento_identidad->es_principal = $request->es_principal;
    $documento_identidad->categoria_licencia = $request->categoria_licencia;

    if ($documento_identidad->save()) {
      $result = ['successMessage' => 'Usuario creada con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo crear el usuario'];
    }

    return redirect()->route('admin.documento_identidades.index')->with($result);
  }

  public function update(Request $request, DocumentoIdentidad $documento_identidad)
  {
    $input = $request->validate([
      'tipo_documento_id' => 'required',
      'numero_documento' => 'required',
      'servicio_militar' => 'required',
      'arma_militar' => 'required',
      'clase_militar' => 'required',
      'grado_militar' => 'required',
      'persona_id' => 'required',
      'fecha_vencimiento' => 'required',
      'es_principal' => 'required',
      'categoria_licencia' => 'required',
    ]);

    $documento_identidad->tipo_documento_id = $request->tipo_documento_id;
    $documento_identidad->numero_documento = $request->numero_documento;
    $documento_identidad->servicio_militar = $request->servicio_militar;
    $documento_identidad->arma_militar = $request->arma_militar;
    $documento_identidad->clase_militar = $request->clase_militar;
    $documento_identidad->grado_militar = $request->grado_militar;
    $documento_identidad->persona_id = $request->persona_id;
    $documento_identidad->fecha_vencimiento = $request->fecha_vencimiento;
    $documento_identidad->es_principal = $request->es_principal;
    $documento_identidad->categoria_licencia = $request->categoria_licencia;

    if ($documento_identidad->update()) {
      $result = ['successMessage' => 'Actualizado con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo actualizar'];
    }

    return redirect()->route('admin.documento_identidades.index')->with($result);
  }

  public function destroy(DocumentoIdentidad $documento_identidad){
    if ($documento_identidad->delete()) {
      $result = ['successMessage' => 'Area eliminada con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo eliminar el Area'];
    }

    return redirect()->back()->with($result);
  }

  public function restore($id) 
  {                   
    try {
      $documento_identidad = DocumentoIdentidad::withTrashed()->findOrFail($id);
      $documento_identidad->restore();
      $result = ['successMessage' => 'Area restaurada con éxito'];
    }
    catch(\Exception $e) {
      $result = ['errorMessage' => 'No se pudo restaurar el area'];
      \Log::warning('DocumentoIdentidadController@restore, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());           
    }        

    return redirect()->back()->with($result);
  }
}
