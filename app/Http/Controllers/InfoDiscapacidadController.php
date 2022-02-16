<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\InfoDiscapacidad;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;

class InfoDiscapacidadController extends Controller
{
    //
  public function index(Request $request)
  {
    if(!$request->has('page')){
      return Inertia::render('Escalafon/InfoDiscapacidades/Listar');
    }

    $query = InfoDiscapacidad::where('tipo_discapacidad_id', 'like', '%' . $request->filter . '%')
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

  public function show(InfoDiscapacidad $info_discapacidad){
    return Inertia::render('Escalafon/InfoDiscapacidades/NuevoMostrar', compact('info_discapacidad'));
  }

  public function create()
  {
    $info_discapacidad = null;
    return Inertia::render('Escalafon/InfoDiscapacidades/NuevoMostrar', compact('info_discapacidad'));
  }

  public function store(Request $request)
  {
    $input = $request->validate([
      'tipo_discapacidad_id' => 'required',
      'documento_legajo_id' => 'required',
    ]);

    $info_discapacidad = new InfoDiscapacidad;
    $info_discapacidad->tipo_discapacidad_id = $request->tipo_discapacidad_id;
    $info_discapacidad->documento_legajo_id = $request->documento_legajo_id;

    if ($info_discapacidad->save()) {
      $result = ['successMessage' => 'Usuario creada con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo crear el usuario'];
    }

    return redirect()->route('escalafon.info_discapacidades.index')->with($result);
  }

  public function update(Request $request, InfoDiscapacidad $info_discapacidad)
  {
    $input = $request->validate([
      'tipo_discapacidad_id' => 'required',
      'documento_legajo_id' => 'required',
    ]);

    $info_discapacidad->tipo_discapacidad_id = $request->tipo_discapacidad_id;
    $info_discapacidad->documento_legajo_id = $request->documento_legajo_id;

    if ($info_discapacidad->update()) {
      $result = ['successMessage' => 'Actualizado con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo actualizar'];
    }

    return redirect()->route('escalafon.info_discapacidades.index')->with($result);
  }

  public function destroy(InfoDiscapacidad $info_discapacidad){
    if ($info_discapacidad->delete()) {
      $result = ['successMessage' => 'Area eliminada con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo eliminar el Area'];
    }

    return redirect()->back()->with($result);
  }

  public function restore($id) 
  {                   
    try {
      $info_discapacidad = InfoDiscapacidad::withTrashed()->findOrFail($id);
      $info_discapacidad->restore();
      $result = ['successMessage' => 'Area restaurada con éxito'];
    }
    catch(\Exception $e) {
      $result = ['errorMessage' => 'No se pudo restaurar el area'];
      \Log::warning('InfoDiscapacidadController@restore, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());           
    }        

    return redirect()->back()->with($result);
  }
}
