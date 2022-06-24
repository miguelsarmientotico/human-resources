<?php

namespace App\Http\Controllers;

use App\Models\TempEstudio;
use Illuminate\Http\Request;
use App\Models\TempInfoEstudio;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;

class TempInfoEstudioController extends Controller
{
  public function index(Request $request)
  {
    $temp_info_estudios = TempEstudio::select('id', 'nombre')->get();
    if(!$request->has('page')){
      return Inertia::render('Escalafon/TempInfoEstudios/Listar', compact('temp_info_estudios'));
    }

    $query = TempEstudio::where('nombre', 'like', '%' . $request->filter . '%')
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

  public function show(TempEstudio $temp_info_estudio){
    //dd($dependencia);
    $temp_info_estudios = TempEstudio::select('id', 'nombre')->get();
    return Inertia::render('Escalafon/TempInfoEstudios/NuevoMostrar', compact('temp_info_estudio','temp_info_estudios'));
  }

  public function create()
  {
    $temp_info_estudio = null;
    $temp_info_estudios = TempEstudio::select('id', 'nombre')->get();
    return Inertia::render('Escalafon/TempInfoEstudios/NuevoMostrar', compact('temp_info_estudio', 'temp_info_estudios'));
  }

  public function store(Request $request)
  {

    $input = $request->validate([
      'nombre' => 'required',
      'acronimo' => 'required',
      'short' => 'required',
    ]);

    $temp_info_estudio = new TempEstudio;
    $temp_info_estudio->nombre = $request->nombre;
    $temp_info_estudio->parent_id = $request->parent_id;
    $temp_info_estudio->acronimo = $request->acronimo;
    $temp_info_estudio->short = $request->short;

    if ($temp_info_estudio->save()) {
      $result = ['successMessage' => 'Dependencia creada con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo crear el Dependencia'];
    }

    return redirect()->route('escalafon.temp_info_estudios.index')->with($result);
  }

  public function update(Request $request, TempEstudio $temp_info_estudio)
  {
    $input = $request->validate([
      'escuela_grado' => 'required',
      'grado_id' => 'required',
      'fecha_obtencion' => 'required',
      'institucion_id' => 'required',
    ]);

    $temp_info_estudio->escuela_grado = $request->escuela_grado;
    $temp_info_estudio->grado_id = $request->grado_id;
    $temp_info_estudio->fecha_obtencion = $request->fecha_obtencion;
    $temp_info_estudio->institucion_id = $request->institucion_id;

    if ($temp_info_estudio->update()) {
      $result = ['successMessage' => 'Actualizado con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo actualizar'];
    }
    return redirect()->back()->with($result);
  }

  public function destroy(TempEstudio $temp_info_estudio){
    if ($temp_info_estudio->delete()) {
      $result = ['successMessage' => 'Dependencia eliminada con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo eliminar el Dependencia'];
    }

    return redirect()->back()->with($result);
  }

  public function restore($id) 
  {                   
    try {
      $temp_info_estudio = TempEstudio::withTrashed()->findOrFail($id);
      $temp_info_estudio->restore();
      $result = ['successMessage' => 'Dependencia restaurada con éxito'];
    }
    catch(\Exception $e) {
      $result = ['errorMessage' => 'No se pudo restaurar el Dependencia'];           
    }        

    return redirect()->back()->with($result);
  }
}
