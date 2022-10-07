<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TempInfoFamiliare;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;

class TempInfoFamiliareController extends Controller
{
  public function index(Request $request)
  {
    $temp_info_familiares = TempInfoFamiliare::select('id', 'nombre')->get();
    if(!$request->has('page')){
      return Inertia::render('Escalafon/TempInfoFamiliares/Listar', compact('temp_info_familiares'));
    }

    $query = TempInfoFamiliare::where('nombre', 'like', '%' . $request->filter . '%')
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

  public function show(TempInfoFamiliare $temp_info_familiare){
    //dd($dependencia);
    $temp_info_familiares = TempInfoFamiliare::select('id', 'nombre')->get();
    return Inertia::render('Escalafon/TempInfoFamiliares/NuevoMostrar', compact('temp_info_familiare','temp_info_familiares'));
  }

  public function create()
  {
    $temp_info_familiare = null;
    $temp_info_familiares = TempInfoFamiliare::select('id', 'nombre')->get();
    return Inertia::render('Escalafon/TempInfoFamiliares/NuevoMostrar', compact('temp_info_familiare', 'temp_info_familiares'));
  }

  public function store(Request $request)
  {

    $input = $request->validate([
      'nombre' => 'required',
      'acronimo' => 'required',
      'short' => 'required',
    ]);

    $temp_info_familiare = new TempInfoFamiliare;
    $temp_info_familiare->nombre = $request->nombre;
    $temp_info_familiare->parent_id = $request->parent_id;
    $temp_info_familiare->acronimo = $request->acronimo;
    $temp_info_familiare->short = $request->short;

    if ($temp_info_familiare->save()) {
      $result = ['successMessage' => 'Dependencia creada con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo crear el Dependencia'];
    }

    return redirect()->route('escalafon.temp_info_familiares.index')->with($result);
  }

  public function update(Request $request, TempInfoFamiliare $temp_info_familiare)
  {
    $input = $request->validate([
      'nombre' => 'required',
      'acronimo' => 'required',
      'short' => 'required',
    ]);

    $temp_info_familiare->nombre = $request->nombre;
    $temp_info_familiare->parent_id = $request->parent_id;
    $temp_info_familiare->acronimo = $request->acronimo;
    $temp_info_familiare->short = $request->short;

    if ($temp_info_familiare->update()) {
      $result = ['successMessage' => 'Actualizado con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo actualizar'];
    }

    return redirect()->route('escalafon.temp_info_familiares.index')->with($result);
  }

  public function destroy(TempInfoFamiliare $temp_info_familiare){
    if ($temp_info_familiare->delete()) {
      $result = ['successMessage' => 'Dependencia eliminada con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo eliminar el Dependencia'];
    }

    return redirect()->back()->with($result);
  }

  public function restore($id) 
  {                   
    try {
      $temp_info_familiare = TempInfoFamiliare::withTrashed()->findOrFail($id);
      $temp_info_familiare->restore();
      $result = ['successMessage' => 'Dependencia restaurada con éxito'];
    }
    catch(\Exception $e) {
      $result = ['errorMessage' => 'No se pudo restaurar el Dependencia'];           
    }        

    return redirect()->back()->with($result);
  }
}
