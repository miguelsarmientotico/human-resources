<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\UsuariosRoles;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;

class UsuariosRolesController extends Controller
{
  public function index(Request $request)
  {
    if(!$request->has('page')){
      return Inertia::render('Admin/UsuariosRoles/Listar');
    }

    $query = UsuariosRoles::where('usuarioId', 'like', '%' . $request->filter . '%')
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

  public function show(UsuariosRoles $usuariosroles){
    return Inertia::render('Admin/UsuariosRoles/Listar', compact('usuariosroles'));
  }

  public function create()
  {
    $usuarios = null;
    return Inertia::render('Admin/UsuariosRoles/NuevoMostrar', compact('usuarios'));
  }

  public function store(Request $request)
  {
    $input = $request->validate([
      'username' => 'required',
      'email' => 'required',
    ]);

    $usuarios = new UsuariosRoles;
    $usuarios->username = $request->username;
    $usuarios->email = $request->email;

    if ($usuarios->save()) {
      $result = ['successMessage' => 'Usuario creada con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo crear el usuario'];
    }

    return redirect()->route('admin.usuarios.index')->with($result);
  }

  public function update(Request $request, UsuariosRoles $usuarios)
  {
    $input = $request->validate([
      'username' => 'required',
      'email' => 'required',
    ]);

    $usuarios->username = $request->usuarios;
    $usuarios->email = $request->email;

    if ($usuarios->update()) {
      $result = ['successMessage' => 'Actualizado con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo actualizar'];
    }

    return redirect()->route('admin.usuarios.index')->with($result);
  }

  public function destroy(UsuariosRoles $usuarios){
    if ($usuarios->delete()) {
      $result = ['successMessage' => 'Area eliminada con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo eliminar el Area'];
    }

    return redirect()->back()->with($result);
  }

  public function restore($id) 
  {                   
    try {
      $usuarios = UsuariosRoles::withTrashed()->findOrFail($id);
      $usuarios->restore();
      $result = ['successMessage' => 'Area restaurada con éxito'];
    }
    catch(\Exception $e) {
      $result = ['errorMessage' => 'No se pudo restaurar el area'];
      \Log::warning('UsuariosRolesController@restore, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());           
    }        

    return redirect()->back()->with($result);
  }
}
