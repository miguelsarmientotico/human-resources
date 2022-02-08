<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TipoDocumentoLegajos;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;

class TipoDocumentoLegajosController extends Controller
{
    //
  public function index(Request $request)
  {
    if(!$request->has('page')){
      return Inertia::render('Admin/General/TipoDocumentoLegajo/Listar');
    }

    $query = TipoDocumentoLegajos::where('nombre', 'like', '%' . $request->filter . '%')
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

  public function show(TipoDocumentoLegajos $tipodocumentolegajo){
    return Inertia::render('Admin/General/TipoDocumentoLegajo/Nuevo', compact('tipodocumentolegajo'));
  }

  public function create()
  {
    $tipodocumentolegajo = null;
    return Inertia::render('Admin/General/TipoDocumentoLegajo/Nuevo', compact('tipodocumentolegajo'));
  }

  public function store(Request $request)
  {
    $input = $request->validate([
      'nombre' => 'required',
      'descripcion' => 'required',
    ]);

    $tipodocumentolegajo = new TipoDocumentoLegajos;
    $tipodocumentolegajo->nombre = $request->nombre;
    $tipodocumentolegajo->descripcion = $request->descripcion;

    if ($tipodocumentolegajo->save()) {
      $result = ['successMessage' => 'Usuario creada con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo crear el usuario'];
    }

    return redirect()->route('admin.tipodocumentolegajo.index')->with($result);
  }

  public function update(Request $request, TipoDocumentoLegajos $tipodocumentolegajo)
  {
    $input = $request->validate([
      'nombre' => 'required',
      'descripcion' => 'required',
    ]);

    $tipodocumentolegajo->nombre = $request->nombre;
    $tipodocumentolegajo->descripcion = $request->descripcion;

    if ($tipodocumentolegajo->update()) {
      $result = ['successMessage' => 'Actualizado con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo actualizar'];
    }

    return redirect()->route('general.tipodocumentolegajo.index')->with($result);
  }

  public function destroy(TipoDocumentoLegajos $tipodocumentolegajo){
    if ($tipodocumentolegajo->delete()) {
      $result = ['successMessage' => 'Area eliminada con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo eliminar el Area'];
    }

    return redirect()->back()->with($result);
  }

  public function restore($id) 
  {                   
    try {
      $tipodocumentolegajo = TipoDocumentoLegajos::withTrashed()->findOrFail($id);
      $tipodocumentolegajo->restore();
      $result = ['successMessage' => 'Area restaurada con éxito'];
    }
    catch(\Exception $e) {
      $result = ['errorMessage' => 'No se pudo restaurar el area'];
      \Log::warning('TipoDocumentoLegajosController@restore, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());           
    }        

    return redirect()->back()->with($result);
  }
}
