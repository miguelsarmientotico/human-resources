<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TempInfoDiscapacidade;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;

class TempInfoDiscapacidadeController extends Controller
{
  public function index(Request $request)
  {
    $temp_info_discapacidades = TempInfoDiscapacidade::select('id', 'nombre')->get();
    if(!$request->has('page')){
      return Inertia::render('Escalafon/TempInfoDiscapacidades/Listar', compact('temp_info_discapacidades'));
    }

    $query = TempInfoDiscapacidade::where('nombre', 'like', '%' . $request->filter . '%')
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

  public function show(TempInfoDiscapacidade $temp_info_discapacidade){
    //dd($dependencia);
    $temp_info_discapacidades = TempInfoDiscapacidade::select('id', 'nombre')->get();
    return Inertia::render('Escalafon/TempInfoDiscapacidades/NuevoMostrar', compact('temp_info_discapacidade','temp_info_discapacidades'));
  }

  public function create()
  {
    $temp_info_discapacidade = null;
    $temp_info_discapacidades = TempInfoDiscapacidade::select('id', 'nombre')->get();
    return Inertia::render('Escalafon/TempInfoDiscapacidades/NuevoMostrar', compact('temp_info_discapacidade', 'temp_info_discapacidades'));
  }

  public function store(Request $request)
  {

    $input = $request->validate([
      'nombre' => 'required',
      'acronimo' => 'required',
      'short' => 'required',
    ]);

    $temp_info_discapacidade = new TempInfoDiscapacidade;
    $temp_info_discapacidade->nombre = $request->nombre;
    $temp_info_discapacidade->parent_id = $request->parent_id;
    $temp_info_discapacidade->acronimo = $request->acronimo;
    $temp_info_discapacidade->short = $request->short;

    if ($temp_info_discapacidade->save()) {
      $result = ['successMessage' => 'Dependencia creada con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo crear el Dependencia'];
    }

    return redirect()->route('escalafon.temp_info_discapacidades.index')->with($result);
  }

  public function update(Request $request, TempInfoDiscapacidade $temp_info_discapacidade)
  {
    $input = $request->validate([
      'nombre' => 'required',
      'acronimo' => 'required',
      'short' => 'required',
    ]);

    $temp_info_discapacidade->nombre = $request->nombre;
    $temp_info_discapacidade->parent_id = $request->parent_id;
    $temp_info_discapacidade->acronimo = $request->acronimo;
    $temp_info_discapacidade->short = $request->short;

    if ($temp_info_discapacidade->update()) {
      $result = ['successMessage' => 'Actualizado con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo actualizar'];
    }

    return redirect()->route('escalafon.temp_info_discapacidades.index')->with($result);
  }

  public function destroy(TempInfoDiscapacidade $temp_info_discapacidade){
    if ($temp_info_discapacidade->delete()) {
      $result = ['successMessage' => 'Dependencia eliminada con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo eliminar el Dependencia'];
    }

    return redirect()->back()->with($result);
  }

  public function restore($id) 
  {                   
    try {
      $temp_info_discapacidade = TempInfoDiscapacidade::withTrashed()->findOrFail($id);
      $temp_info_discapacidade->restore();
      $result = ['successMessage' => 'Dependencia restaurada con éxito'];
    }
    catch(\Exception $e) {
      $result = ['errorMessage' => 'No se pudo restaurar el Dependencia'];           
    }        

    return redirect()->back()->with($result);
  }
}
