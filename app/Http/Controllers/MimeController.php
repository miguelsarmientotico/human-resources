<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mime;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;

class MimeController extends Controller
{
  public function index(Request $request)
  {
    if(!$request->has('page')){
      return Inertia::render('Admin/UsuariosSistema/Listar');
    }

    $query = Mime::where('nombre_mime', 'like', '%' . $request->filter . '%')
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

  public function show(Mime $mime){
    return Inertia::render('Admin/UsuariosSistema/Listar', compact('mime'));
  }

  public function create()
  {
    $mime = null;
    return Inertia::render('Admin/UsuariosSistema/NuevoMostrar', compact('mime'));
  }

  public function store(Request $request)
  {
    $input = $request->validate([
      'nombre_mime' => 'required',
    ]);

    $mime = new Mime;
    $mime->nombre_mime = $request->nombre_mime;

    if ($mime->save()) {
      $result = ['successMessage' => 'Usuario creada con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo crear el usuario'];
    }

    return redirect()->route('admin.mime.index')->with($result);
  }

  public function update(Request $request, Mime $mime)
  {
    $input = $request->validate([
      'nombre_mime' => 'required',
    ]);

    $mime->nombre_mime = $request->nombre_mime;

    if ($mime->update()) {
      $result = ['successMessage' => 'Actualizado con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo actualizar'];
    }

    return redirect()->route('admin.mime.index')->with($result);
  }

  public function destroy(Mime $mime){
    if ($mime->delete()) {
      $result = ['successMessage' => 'Area eliminada con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo eliminar el Area'];
    }

    return redirect()->back()->with($result);
  }

  public function restore($id) 
  {                   
    try {
      $mime = Mime::withTrashed()->findOrFail($id);
      $mime->restore();
      $result = ['successMessage' => 'Area restaurada con éxito'];
    }
    catch(\Exception $e) {
      $result = ['errorMessage' => 'No se pudo restaurar el area'];
      \Log::warning('MimeController@restore, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());           
    }        

    return redirect()->back()->with($result);
  }
}
