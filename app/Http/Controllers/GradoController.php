<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Grado;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;

class GradoController extends Controller
{
  public function buscarGradTipo()
  {
      $tipo_grad = Grado::select('id as value', 'descripcion as text')->get(); 
      return $tipo_grad;
  }
    //
  public function index(Request $request)
  {
    if(!$request->has('page')){
      return Inertia::render('Escalafon/Grados/Listar');
    }

    $query = Grado::where('descripcion', 'like', '%' . $request->filter . '%')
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

  public function show(Grado $grado){
    return Inertia::render('Escalafon/Grados/NuevoMostrar', compact('grado'));
  }

  public function create()
  {
    $grado = null;
    return Inertia::render('Escalafon/Grados/NuevoMostrar', compact('grado'));
  }

  public function store(Request $request)
  {
    $input = $request->validate([
      'descripcion' => 'required',
    ]);

    $grado = new Grado;
    $grado->descripcion = $request->descripcion;

    if ($grado->save()) {
      $result = ['successMessage' => 'Usuario creada con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo crear el usuario'];
    }

    return redirect()->route('escalafon.grados.index')->with($result);
  }

  public function update(Request $request, Grado $grado)
  {
    $input = $request->validate([
      'descripcion' => 'required',
    ]);

    $grado->descripcion = $request->descripcion;

    if ($grado->update()) {
      $result = ['successMessage' => 'Actualizado con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo actualizar'];
    }

    return redirect()->route('escalafon.grados.index')->with($result);
  }

  public function destroy(Grado $grado){
    if ($grado->delete()) {
      $result = ['successMessage' => 'Area eliminada con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo eliminar el Area'];
    }

    return redirect()->back()->with($result);
  }

  public function restore($id) 
  {                   
    try {
      $grado = Grado::withTrashed()->findOrFail($id);
      $grado->restore();
      $result = ['successMessage' => 'Area restaurada con éxito'];
    }
    catch(\Exception $e) {
      $result = ['errorMessage' => 'No se pudo restaurar el area'];
      \Log::warning('GradoController@restore, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());           
    }        

    return redirect()->back()->with($result);
  }
}
