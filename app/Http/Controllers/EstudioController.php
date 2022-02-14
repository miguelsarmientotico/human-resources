<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Estudio;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;

class EstudioController extends Controller
{
  public function index(Request $request)
  {
    if(!$request->has('page')){
      return Inertia::render('Escalafon/Estudios/Listar');
    }

    $query = Estudio::where('fecha_obtencion', 'like', '%' . $request->filter . '%')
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

  public function show(Estudio $estudio){
    return Inertia::render('Escalafon/Estudios/NuevoMostrar', compact('estudio'));
  }

  public function create()
  {
    $estudio = null;
    return Inertia::render('Escalafon/Estudios/NuevoMostrar', compact('estudio'));
  }

  public function store(Request $request)
  {
    $input = $request->validate([
      'grado_id' => 'required',
      'descripcion_grado' => 'required',
      'institucion_id' => 'required',
      'fecha_obtencion' => 'required',
      'validado_sunedu' => 'required',
      'documento_legajo_id' => 'required',
    ]);

    $estudio = new Estudio;
    $estudio->grado_id = $request->grado_id;
    $estudio->descripcion_grado = $request->descripcion_grado;
    $estudio->institucion_id = $request->institucion_id;
    $estudio->fecha_obtencion = $request->fecha_obtencion;
    $estudio->validado_sunedu = $request->validado_sunedu;
    $estudio->documento_legajo_id = $request->documento_legajo_id;

    if ($estudio->save()) {
      $result = ['successMessage' => 'Usuario creada con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo crear el usuario'];
    }

    return redirect()->route('general.estudios.index')->with($result);
  }

  public function update(Request $request, Estudio $estudio)
  {
    $input = $request->validate([
      'grado_id' => 'required',
      'descripcion_grado' => 'required',
      'institucion_id' => 'required',
      'fecha_obtencion' => 'required',
      'validado_sunedu' => 'required',
      'documento_legajo_id' => 'required',
    ]);

    $estudio->grado_id = $request->grado_id;
    $estudio->descripcion_grado = $request->descripcion_grado;
    $estudio->institucion_id = $request->institucion_id;
    $estudio->fecha_obtencion = $request->fecha_obtencion;
    $estudio->validado_sunedu = $request->validado_sunedu;
    $estudio->documento_legajo_id = $request->documento_legajo_id;

    if ($estudio->update()) {
      $result = ['successMessage' => 'Actualizado con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo actualizar'];
    }

    return redirect()->route('general.estudios.index')->with($result);
  }

  public function destroy(Estudio $estudio){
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
      $estudio = Estudio::withTrashed()->findOrFail($id);
      $estudio->restore();
      $result = ['successMessage' => 'Area restaurada con éxito'];
    }
    catch(\Exception $e) {
      $result = ['errorMessage' => 'No se pudo restaurar el area'];
      \Log::warning('EstudioController@restore, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());           
    }        

    return redirect()->back()->with($result);
  }
}
