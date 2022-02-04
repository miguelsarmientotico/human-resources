<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sanciones;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;

class SancionesController extends Controller
{
    //
  public function index(Request $request)
  {
    if(!$request->has('page')){
      return Inertia::render('Admin/UsuariosSistema/Listar');
    }

    $query = Sanciones::where('email', 'like', '%' . $request->filter . '%')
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

  public function show(Sanciones $usuarios){
    return Inertia::render('Admin/UsuariosSistema/Listar', compact('usuarios'));
  }

  public function create()
  {
    $usuarios = null;
    return Inertia::render('Admin/UsuariosSistema/NuevoMostrar', compact('usuarios'));
  }

  public function store(Request $request)
  {
    $input = $request->validate([
      'username' => 'required',
      'email' => 'required',
    ]);

    $usuarios = new Sanciones;
    $usuarios->username = $request->username;
    $usuarios->email = $request->email;

    if ($usuarios->save()) {
      $result = ['successMessage' => 'Usuario creada con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo crear el usuario'];
    }

    return redirect()->route('admin.usuarios.index')->with($result);
  }

  public function update(Request $request, Sanciones $usuarios)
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

  public function destroy(Sanciones $usuarios){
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
      $usuarios = Sanciones::withTrashed()->findOrFail($id);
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
