<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Rol;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;

class RolController extends Controller
{

  public function index(Request $request)
  {
    if(!$request->has('page')){
      return Inertia::render('Escalafon/Roles/Listar');
    }

    $query = Rol::where('nombre', 'like', '%' . $request->filter . '%')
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

  public function show(Rol $role){
    return Inertia::render('Escalafon/Roles/NuevoMostrar', compact('role'));
  }

  public function create()
  {
    $role = null;
    return Inertia::render('Escalafon/Roles/NuevoMostrar', compact('role'));
  }

  public function store(Request $request)
  {
    $input = $request->validate([
      'nombre' => 'required',
      'descripcion' => 'required',
    ]);

    $role = new Rol;
    $role->nombre = $request->nombre;
    $role->descripcion = $request->descripcion;

    if ($role->save()) {
      $result = ['successMessage' => 'Usuario creada con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo crear el usuario'];
    }

    return redirect()->route('escalafon.roles.index')->with($result);
  }

  public function update(Request $request, Rol $role)
  {
    $input = $request->validate([
      'nombre' => 'required',
      'descripcion' => 'required',
    ]);

    $role->nombre = $request->nombre;
    $role->descripcion = $request->descripcion;

    if ($role->update()) {
      $result = ['successMessage' => 'Actualizado con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo actualizar'];
    }

    return redirect()->route('escalafon.roles.index')->with($result);
  }

  public function destroy(Rol $role){
    if ($role->delete()) {
      $result = ['successMessage' => 'Area eliminada con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo eliminar el Area'];
    }

    return redirect()->back()->with($result);
  }

  public function restore($id) 
  {                   
    try {
      $role = Rol::withTrashed()->findOrFail($id);
      $role->restore();
      $result = ['successMessage' => 'Area restaurada con éxito'];
    }
    catch(\Exception $e) {
      $result = ['errorMessage' => 'No se pudo restaurar el area'];
      \Log::warning('RolController@restore, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());           
    }        

    return redirect()->back()->with($result);
  }
}
