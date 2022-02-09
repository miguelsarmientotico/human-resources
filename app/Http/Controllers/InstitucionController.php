<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Institucion;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;

class InstitucionController extends Controller
{
  public function index(Request $request)
  {
    if(!$request->has('page')){
      return Inertia::render('Escalafon/Instituciones/Listar');
    }

    $query = Institucion::where('tipo_institucion_id', 'like', '%' . $request->filter . '%')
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

  public function show(Institucion $institucion){
    return Inertia::render('Escalafon/Instituciones/Listar', compact('institucion'));
  }

  public function create()
  {
    $institucion = null;
    return Inertia::render('Escalafon/Instituciones/NuevoMostrar', compact('institucion'));
  }

  public function store(Request $request)
  {
    $input = $request->validate([
      'descripcion' => 'required',
      'tipo_institucion_id' => 'required',
      'ubigeo_id' => 'required',
    ]);

    $institucion = new Institucion;
    $institucion->descripcion = $request->descripcion;
    $institucion->tipo_institucion_id = $request->tipo_institucion_id;
    $institucion->ubigeo_id = $request->ubigeo_id;

    if ($institucion->save()) {
      $result = ['successMessage' => 'Usuario creada con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo crear el usuario'];
    }

    return redirect()->route('escalafon.instituciones.index')->with($result);
  }

  public function update(Request $request, Institucion $institucion)
  {
    $input = $request->validate([
      'descripcion' => 'required',
      'tipo_institucion_id' => 'required',
      'ubigeo_id' => 'required',
    ]);

    $institucion->descripcion = $request->descripcion;
    $institucion->tipo_institucion_id = $request->tipo_institucion_id;
    $institucion->ubigeo_id = $request->ubigeo_id;

    if ($institucion->update()) {
      $result = ['successMessage' => 'Actualizado con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo actualizar'];
    }

    return redirect()->route('escalafon.instituciones.index')->with($result);
  }

  public function destroy(Institucion $institucion){
    if ($institucion->delete()) {
      $result = ['successMessage' => 'Area eliminada con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo eliminar el Area'];
    }

    return redirect()->back()->with($result);
  }

  public function restore($id) 
  {                   
    try {
      $institucion = Institucion::withTrashed()->findOrFail($id);
      $institucion->restore();
      $result = ['successMessage' => 'Area restaurada con éxito'];
    }
    catch(\Exception $e) {
      $result = ['errorMessage' => 'No se pudo restaurar el area'];
      \Log::warning('InstitucionController@restore, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());           
    }        

    return redirect()->back()->with($result);
  }
}
