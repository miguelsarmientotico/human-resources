<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Grados;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;

class GradosController extends Controller
{
    //
  public function index(Request $request)
  {
    if(!$request->has('page')){
      return Inertia::render('Admin/General/Grados/Listar');
    }

    $query = Grados::where('descripcion', 'like', '%' . $request->filter . '%')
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

  public function show(Grados $grados){
    return Inertia::render('Admin/General/Grado/Listar', compact('grados'));
  }

  public function create()
  {
    $grados = null;
    return Inertia::render('Admin/General/Grado/NuevoMostrar', compact('grados'));
  }

  public function store(Request $request)
  {
    $input = $request->validate([
      'descripcion' => 'required',
    ]);

    $grados = new Grados;
    $grados->descripcion = $request->descripcion;

    if ($grados->save()) {
      $result = ['successMessage' => 'Usuario creada con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo crear el usuario'];
    }

    return redirect()->route('general.grados.index')->with($result);
  }

  public function update(Request $request, Grados $grados)
  {
    $input = $request->validate([
      'username' => 'required',
      'email' => 'required',
    ]);

    $grados->username = $request->grados;
    $grados->email = $request->email;

    if ($grados->update()) {
      $result = ['successMessage' => 'Actualizado con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo actualizar'];
    }

    return redirect()->route('general.grados.index')->with($result);
  }

  public function destroy(Grados $grados){
    if ($grados->delete()) {
      $result = ['successMessage' => 'Area eliminada con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo eliminar el Area'];
    }

    return redirect()->back()->with($result);
  }

  public function restore($id) 
  {                   
    try {
      $grados = Grados::withTrashed()->findOrFail($id);
      $grados->restore();
      $result = ['successMessage' => 'Area restaurada con éxito'];
    }
    catch(\Exception $e) {
      $result = ['errorMessage' => 'No se pudo restaurar el area'];
      \Log::warning('GradosController@restore, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());           
    }        

    return redirect()->back()->with($result);
  }
}
