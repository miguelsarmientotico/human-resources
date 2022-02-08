<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Estudios;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;

class EstudiosController extends Controller
{
    //
  public function index(Request $request)
  {
    if(!$request->has('page')){
      return Inertia::render('Escalafon/EstudioRealizado/Listar');
    }

    $query = Estudios::where('fecha_obtencion', 'like', '%' . $request->filter . '%')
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

  public function show(Estudios $estudio){
    return Inertia::render('Escalafon/EstudioRealizado/Nuevo', compact('estudio'));
  }

  public function create()
  {
    $estudio = null;
    return Inertia::render('Escalafon/EstudioRealizado/Nuevo', compact('estudio'));
  }

  public function store(Request $request)
  {
    $input = $request->validate([
      'grado_id' => 'required',
      'institucion_id' => 'required',
      'fecha_obtencion' => 'required',
    ]);

    $estudio = new Estudios;
    $estudio->grado_id = $request->grado_id;
    $estudio->institucion_id = $request->institucion_id;
    $estudio->fecha_obtencion = $request->fecha_obtencion;

    if ($estudio->save()) {
      $result = ['successMessage' => 'Usuario creada con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo crear el usuario'];
    }

    return redirect()->route('escalafon.estudios.index')->with($result);
  }

  public function update(Request $request, Estudios $estudio)
  {
    $input = $request->validate([
      'grado_id' => 'required',
      'institucion_id' => 'required',
      'fecha_obtencion' => 'required',
    ]);

    $estudio->grado_id = $request->grado_id;
    $estudio->institucion_id = $request->institucion_id;
    $estudio->fecha_obtencion = $request->fecha_obtencion;

    if ($estudio->update()) {
      $result = ['successMessage' => 'Actualizado con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo actualizar'];
    }

    return redirect()->route('escalafon.estudios.index')->with($result);
  }

  public function destroy(Estudios $estudio){
    if ($estudio->delete()) {
      $result = ['successMessage' => 'Area eliminada con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo eliminar el Area'];
    }

    return redirect()->back()->with($result);
  }

  public function restore($id) 
  {                   
    try {
      $estudio = Estudios::withTrashed()->findOrFail($id);
      $estudio->restore();
      $result = ['successMessage' => 'Area restaurada con éxito'];
    }
    catch(\Exception $e) {
      $result = ['errorMessage' => 'No se pudo restaurar el area'];
      \Log::warning('EstudiosController@restore, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());           
    }        

    return redirect()->back()->with($result);
  }
}
