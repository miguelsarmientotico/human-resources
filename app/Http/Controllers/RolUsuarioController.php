<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RolUsuario;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;

class RolUsuarioController extends Controller
{

  public function index(Request $request)
  {
    if(!$request->has('page')){
      return Inertia::render('Escalafon/RolUsuarios/Listar');
    }

    $query = RolUsuario::where('nombre', 'like', '%' . $request->filter . '%')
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

  public function show(RolUsuario $rol_usuario){
    return Inertia::render('Escalafon/RolUsuarios/NuevoMostrar', compact('rol_usuario'));
  }

  public function create()
  {
    $rol_usuario = null;
    return Inertia::render('Escalafon/RolUsuarios/NuevoMostrar', compact('rol_usuario'));
  }

  public function store(Request $request)
  {
    $input = $request->validate([
      'nombre' => 'required',
      'descripcion' => 'required',
    ]);

    $rol_usuario = new RolUsuario;
    $rol_usuario->nombre = $request->nombre;
    $rol_usuario->descripcion = $request->descripcion;

    if ($rol_usuario->save()) {
      $result = ['successMessage' => 'Usuario creada con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo crear el usuario'];
    }

    return redirect()->route('escalafon.rol_usuarios.index')->with($result);
  }

  public function update(Request $request, RolUsuario $rol_usuario)
  {
    $input = $request->validate([
      'nombre' => 'required',
      'descripcion' => 'required',
    ]);

    $rol_usuario->nombre = $request->nombre;
    $rol_usuario->descripcion = $request->descripcion;

    if ($rol_usuario->update()) {
      $result = ['successMessage' => 'Actualizado con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo actualizar'];
    }

    return redirect()->route('escalafon.rol_usuarios.index')->with($result);
  }

  public function destroy(RolUsuario $rol_usuario){
    if ($rol_usuario->delete()) {
      $result = ['successMessage' => 'Area eliminada con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo eliminar el Area'];
    }

    return redirect()->back()->with($result);
  }

  public function restore($id) 
  {                   
    try {
      $rol_usuario = RolUsuario::withTrashed()->findOrFail($id);
      $rol_usuario->restore();
      $result = ['successMessage' => 'Area restaurada con éxito'];
    }
    catch(\Exception $e) {
      $result = ['errorMessage' => 'No se pudo restaurar el area'];
      \Log::warning('RolUsuarioController@restore, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());           
    }        

    return redirect()->back()->with($result);
  }
}
