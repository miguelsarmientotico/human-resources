<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TipoDiscapacidad;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;

class TipoDiscapacidadController extends Controller
{
    //
  public function index(Request $request)
  {
    if(!$request->has('page')){
      return Inertia::render('Escalafon/TipoDiscapacidades/Listar');
    }

    $query = TipoDiscapacidad::where('descripcion', 'like', '%' . $request->filter . '%')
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

  public function show(TipoDiscapacidad $tipo_discapacidad){
    return Inertia::render('Escalafon/TipoDiscapacidades/NuevoMostrar', compact('tipo_discapacidad'));
  }

  public function create()
  {
    $tipo_discapacidad = null;
    return Inertia::render('Escalafon/TipoDiscapacidades/NuevoMostrar', compact('tipo_discapacidad'));
  }

  public function store(Request $request)
  {
    $input = $request->validate([
      'descripcion' => 'required',
    ]);

    $tipo_discapacidad = new TipoDiscapacidad;
    $tipo_discapacidad->descripcion = $request->descripcion;

    if ($tipo_discapacidad->save()) {
      $result = ['successMessage' => 'Usuario creada con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo crear el usuario'];
    }

    return redirect()->route('escalafon.tipo_discapacidades.index')->with($result);
  }

  public function update(Request $request, TipoDiscapacidad $tipo_discapacidad)
  {
    $input = $request->validate([
      'descripcion' => 'required',
    ]);

    $tipo_discapacidad->descripcion = $request->descripcion;

    if ($tipo_discapacidad->update()) {
      $result = ['successMessage' => 'Actualizado con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo actualizar'];
    }

    return redirect()->route('escalafon.tipo_discapacidades.index')->with($result);
  }

  public function destroy(TipoDiscapacidad $tipo_discapacidad){
    if ($tipo_discapacidad->delete()) {
      $result = ['successMessage' => 'Area eliminada con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo eliminar el Area'];
    }

    return redirect()->back()->with($result);
  }

  public function restore($id) 
  {                   
    try {
      $tipo_discapacidad = TipoDiscapacidad::withTrashed()->findOrFail($id);
      $tipo_discapacidad->restore();
      $result = ['successMessage' => 'Area restaurada con éxito'];
    }
    catch(\Exception $e) {
      $result = ['errorMessage' => 'No se pudo restaurar el area'];
      \Log::warning('TipoDiscapacidadController@restore, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());           
    }        

    return redirect()->back()->with($result);
  }
}
