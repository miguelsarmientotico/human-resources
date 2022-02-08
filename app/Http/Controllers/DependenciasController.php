<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Dependencias;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;

class DependenciasController extends Controller
{
  public function index(Request $request)
  {
    if(!$request->has('page')){
      return Inertia::render('Admin/General/Dependencia/Listar');
    }

    $query = Dependencias::where('nombre', 'like', '%' . $request->filter . '%')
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

  public function show(Dependencias $dependencia){
    //dd($dependencia);
    return Inertia::render('Admin/General/Dependencia/Nuevo', compact('dependencia'));
  }

  public function create()
  {
    $dependencias = null;
    return Inertia::render('Admin/General/Dependencia/Nuevo', compact('dependencias'));
  }

  public function store(Request $request)
  {

    $input = $request->validate([
      'nombre' => 'required',
      'dependencia_parent_id' => 'required',
    ]);

    $dependencias = new Dependencias;
    $dependencias->nombre = $request->nombre;
    $dependencias->dependencia_parent_id = $request->dependencia_parent_id;

    if ($dependencias->save()) {
      $result = ['successMessage' => 'Usuario creada con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo crear el usuario'];
    }

    return redirect()->route('general.dependencias.index')->with($result);
  }

  public function update(Request $request, Dependencias $dependencias)
  {
    $input = $request->validate([
      'username' => 'required',
      'email' => 'required',
    ]);

    $dependencias->nombre = $request->nombre;
    $dependencias->dependencia_parent_id = $request->dependencia_parent_id;

    if ($dependencias->update()) {
      $result = ['successMessage' => 'Actualizado con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo actualizar'];
    }

    return redirect()->route('general.dependencias.index')->with($result);
  }

  public function destroy(Dependencias $dependencias){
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
      $dependencias = Dependencias::withTrashed()->findOrFail($id);
      $dependencias->restore();
      $result = ['successMessage' => 'Area restaurada con éxito'];
    }
    catch(\Exception $e) {
      $result = ['errorMessage' => 'No se pudo restaurar el area'];
      \Log::warning('DependenciasController@restore, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());           
    }        

    return redirect()->back()->with($result);
  }
}
