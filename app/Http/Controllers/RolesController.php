<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Roles;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;

class RolesController extends Controller
{

  public function index(Request $request)
  {
    if(!$request->has('page')){
      return Inertia::render('Admin/Roles/Listar');
    }

    $query = Roles::where('name', 'like', '%' . $request->filter . '%')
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

  public function show(Roles $usuarios){
    return Inertia::render('Admin/Roles/Listar', compact('roles'));
  }

  public function create()
  {
    $usuarios = null;
    return Inertia::render('Admin/Roles/NuevoMostrar', compact('Roles'));
  }

  public function store(Request $request)
  {
    $input = $request->validate([
      'name' => 'required',
      'description' => 'required',
    ]);

    $roles = new Roles;
    $roles->name = $request->name;
    $roles->description = $request->description;

    if ($roles->save()) {
      $result = ['successMessage' => 'Usuario creada con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo crear el usuario'];
    }

    return redirect()->route('admin.roles.index')->with($result);
  }

  public function update(Request $request, Roles $usuarios)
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

  public function destroy(Usuarios $usuarios){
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
      $usuarios = Roles::withTrashed()->findOrFail($id);
      $usuarios->restore();
      $result = ['successMessage' => 'Area restaurada con éxito'];
    }
    catch(\Exception $e) {
      $result = ['errorMessage' => 'No se pudo restaurar el area'];
      \Log::warning('UsuariosController@restore, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());           
    }        

    return redirect()->back()->with($result);
  }
}
