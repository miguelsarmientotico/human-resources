<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TempInfoEstudio;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;

class TempInfoEstudioController extends Controller
{
  public function index(Request $request)
  {
    $temp_info_estudios = TempInfoEstudio::select('id', 'nombre')->get();
    if(!$request->has('page')){
      return Inertia::render('Escalafon/TempInfoEstudios/Listar', compact('temp_info_estudios'));
    }

    $query = TempInfoEstudio::where('nombre', 'like', '%' . $request->filter . '%')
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

  public function show(TempInfoEstudio $temp_info_estudio){
    //dd($dependencia);
    $temp_info_estudios = TempInfoEstudio::select('id', 'nombre')->get();
    return Inertia::render('Escalafon/TempInfoEstudios/NuevoMostrar', compact('temp_info_estudio','temp_info_estudios'));
  }

  public function create()
  {
    $temp_info_estudio = null;
    $temp_info_estudios = TempInfoEstudio::select('id', 'nombre')->get();
    return Inertia::render('Escalafon/TempInfoEstudios/NuevoMostrar', compact('temp_info_estudio', 'temp_info_estudios'));
  }

  public function store(Request $request)
  {

    $input = $request->validate([
      'nombre' => 'required',
      'acronimo' => 'required',
      'short' => 'required',
    ]);

    $temp_info_estudio = new TempInfoEstudio;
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

  public function update(Request $request, TempInfoEstudio $temp_info_estudio)
  {
    $input = $request->validate([
      'nombre' => 'required',
      'acronimo' => 'required',
      'short' => 'required',
    ]);

    $temp_info_estudio->nombre = $request->nombre;
    $temp_info_estudio->parent_id = $request->parent_id;
    $temp_info_estudio->acronimo = $request->acronimo;
    $temp_info_estudio->short = $request->short;

    if ($temp_info_estudio->update()) {
      $result = ['successMessage' => 'Actualizado con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo actualizar'];
    }

    return redirect()->route('escalafon.temp_info_estudios.index')->with($result);
  }

  public function destroy(TempInfoEstudio $temp_info_estudio){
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
      $temp_info_estudio = TempInfoEstudio::withTrashed()->findOrFail($id);
      $temp_info_estudio->restore();
      $result = ['successMessage' => 'Dependencia restaurada con éxito'];
    }
    catch(\Exception $e) {
      $result = ['errorMessage' => 'No se pudo restaurar el Dependencia'];           
    }        

    return redirect()->back()->with($result);
  }
}
