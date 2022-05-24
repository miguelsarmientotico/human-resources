<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TempPersona;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;

class TempPersonaController extends Controller
{
  public function index(Request $request)
  {
    $temp_personas = TempPersona::select('id', 'nombre')->get();
    if(!$request->has('page')){
      return Inertia::render('Escalafon/TempPersonas/Listar', compact('temp_personas'));
    }

    $query = TempPersona::where('nombre', 'like', '%' . $request->filter . '%')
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

  public function show(TempPersona $temp_perona){
    //dd($dependencia);
    $temp_peronas = TempPersona::select('id', 'nombre')->get();
    return Inertia::render('Escalafon/TempPersonas/NuevoMostrar', compact('temp_persona','temp_personas'));
  }

  public function create()
  {
    $temp_persona = null;
    $temp_personas = TempPersona::select('id', 'nombre')->get();
    return Inertia::render('Escalafon/TempPersonas/NuevoMostrar', compact('temp_persona', 'temp_personas'));
  }

  public function store(Request $request)
  {

    $input = $request->validate([
      'nombre' => 'required',
      'acronimo' => 'required',
      'short' => 'required',
    ]);

    $temp_persona = new TempPersona;
    $temp_persona->nombre = $request->nombre;
    $temp_persona->parent_id = $request->parent_id;
    $temp_persona->acronimo = $request->acronimo;
    $temp_persona->short = $request->short;

    if ($temp_persona->save()) {
      $result = ['successMessage' => 'Dependencia creada con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo crear el Dependencia'];
    }

    return redirect()->route('escalafon.temp_personas.index')->with($result);
  }

  public function update(Request $request, TempPersona $temp_persona)
  {
    $input = $request->validate([
      'nombre' => 'required',
      'acronimo' => 'required',
      'short' => 'required',
    ]);

    $temp_persona->nombre = $request->nombre;
    $temp_persona->parent_id = $request->parent_id;
    $temp_persona->acronimo = $request->acronimo;
    $temp_persona->short = $request->short;

    if ($temp_persona->update()) {
      $result = ['successMessage' => 'Actualizado con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo actualizar'];
    }

    return redirect()->route('escalafon.temp_personas.index')->with($result);
  }

  public function destroy(TempPersona $temp_persona){
    if ($temp_persona->delete()) {
      $result = ['successMessage' => 'Dependencia eliminada con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo eliminar el Dependencia'];
    }

    return redirect()->back()->with($result);
  }

  public function restore($id) 
  {                   
    try {
      $temp_persona = TempPersona::withTrashed()->findOrFail($id);
      $temp_persona->restore();
      $result = ['successMessage' => 'Dependencia restaurada con éxito'];
    }
    catch(\Exception $e) {
      $result = ['errorMessage' => 'No se pudo restaurar el Dependencia'];           
    }        

    return redirect()->back()->with($result);
  }
}
