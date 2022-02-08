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
      return Inertia::render('Admin/Rol/Listar');
    }

    $query = Rol::where('nombre_rol', 'like', '%' . $request->filter . '%')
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

  public function show(Rol $rol){
    return Inertia::render('Admin/Rol/Listar', compact('rol'));
  }

  public function create()
  {
    $rol = null;
    return Inertia::render('Admin/Rol/NuevoMostrar', compact('rol'));
  }

  public function store(Request $request)
  {
    $input = $request->validate([
      'nombre_rol' => 'required',
      'descripcion_rol' => 'required',
    ]);

    $rol = new Rol;
    $rol->nombre_rol = $request->nombre_rol;
    $rol->descripcion_rol = $request->descripcion_rol;

    if ($rol->save()) {
      $result = ['successMessage' => 'Usuario creada con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo crear el usuario'];
    }

    return redirect()->route('admin.rol.index')->with($result);
  }

  public function update(Request $request, Rol $rol)
  {
    $input = $request->validate([
      'nombre_rol' => 'required',
      'descripcion_rol' => 'required',
    ]);

    $rol->nombre_rol = $request->nombre_rol;
    $rol->descripcion_rol = $request->descripcion_rol;

    if ($rol->update()) {
      $result = ['successMessage' => 'Actualizado con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo actualizar'];
    }

    return redirect()->route('admin.rol.index')->with($result);
  }

  public function destroy(Rol $rol){
    if ($rol->delete()) {
      $result = ['successMessage' => 'Area eliminada con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo eliminar el Area'];
    }

    return redirect()->back()->with($result);
  }

  public function restore($id) 
  {                   
    try {
      $rol = Rol::withTrashed()->findOrFail($id);
      $rol->restore();
      $result = ['successMessage' => 'Area restaurada con éxito'];
    }
    catch(\Exception $e) {
      $result = ['errorMessage' => 'No se pudo restaurar el area'];
      \Log::warning('RolController@restore, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());           
    }        

    return redirect()->back()->with($result);
  }
}
