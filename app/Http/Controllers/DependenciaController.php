<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Dependencia;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;

class DependenciaController extends Controller
{
  public function index(Request $request)
  {
    $dependencias = Dependencia::select('id', 'nombre')->get();
    if(!$request->has('page')){
      return Inertia::render('Escalafon/Dependencias/Listar', compact('dependencias'));
    }

    $query = Dependencia::where('nombre', 'like', '%' . $request->filter . '%')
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

  public function show(Dependencia $dependencia){
    //dd($dependencia);
    $dependencias = Dependencia::select('id', 'nombre')->get();
    return Inertia::render('Escalafon/Dependencias/NuevoMostrar', compact('dependencia','dependencias'));
  }

  public function create()
  {
    $dependencia = null;
    $dependencias = Dependencia::select('id', 'nombre')->get();
    return Inertia::render('Escalafon/Dependencias/NuevoMostrar', compact('dependencia', 'dependencias'));
  }

  public function store(Request $request)
  {

    $input = $request->validate([
      'nombre' => 'required',
    ]);

    $dependencias = new Dependencia;
    $dependencias->nombre = $request->nombre;
    $dependencias->parent_id = $request->parent_id;

    if ($dependencias->save()) {
      $result = ['successMessage' => 'Usuario creada con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo crear el usuario'];
    }

    return redirect()->route('escalafon.dependencias.index')->with($result);
  }

  public function update(Request $request, Dependencia $dependencias)
  {
    $input = $request->validate([
      'nombre' => 'required',
      'parent_id' => 'required',
    ]);

    $dependencias->nombre = $request->nombre;
    $dependencias->parent_id = $request->parent_id;

    if ($dependencias->update()) {
      $result = ['successMessage' => 'Actualizado con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo actualizar'];
    }

    return redirect()->route('escalafon.dependencias.index')->with($result);
  }

  public function destroy(Dependencia $dependencias){
    if ($dependencias->delete()) {
      $result = ['successMessage' => 'Area eliminada con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo eliminar el Area'];
    }

    return redirect()->back()->with($result);
  }

  public function restore($id) 
  {                   
    try {
      $dependencias = Dependencia::withTrashed()->findOrFail($id);
      $dependencias->restore();
      $result = ['successMessage' => 'Area restaurada con éxito'];
    }
    catch(\Exception $e) {
      $result = ['errorMessage' => 'No se pudo restaurar el area'];
      \Log::warning('DependenciaController@restore, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());           
    }        

    return redirect()->back()->with($result);
  }
}
