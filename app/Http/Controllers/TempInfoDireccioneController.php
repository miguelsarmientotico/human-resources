<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Dependencia;
use App\Models\TempInfoDireccione;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;

class TempInfoDireccioneController extends Controller
{
  public function index(Request $request)
  {
    $temp_info_direccione = TempInfoDireccione::select('id', 'nombre')->get();
    if(!$request->has('page')){
      return Inertia::render('Escalafon/TempInfoDirecciones/Listar', compact('temp_info_direccione'));
    }

    $query = TempInfoDireccione::where('nombre', 'like', '%' . $request->filter . '%')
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

  public function show(TempInfoDireccione $temp_info_direccione){
    //dd($dependencia);
    $dependencias = TempInfoDireccione::select('id', 'nombre')->get();
    return Inertia::render('Escalafon/TempInfoDirecciones/NuevoMostrar', compact('temp_info_direccione','temp_info_direccione'));
  }

  public function create()
  {
    $temp_info_direccione = null;
    $temp_info_direccione = TempInfoDireccione::select('id', 'nombre')->get();
    return Inertia::render('Escalafon/TempInfoDirecciones/NuevoMostrar', compact('temp_info_direccione', 'temp_info_direccione'));
  }

  public function store(Request $request)
  {

    $input = $request->validate([
      'nombre' => 'required',
      'acronimo' => 'required',
      'short' => 'required',
    ]);

    $temp_info_direccione = new TempInfoDireccione;
    $temp_info_direccione->nombre = $request->nombre;
    $temp_info_direccione->parent_id = $request->parent_id;
    $temp_info_direccione->acronimo = $request->acronimo;
    $temp_info_direccione->short = $request->short;

    if ($temp_info_direccione->save()) {
      $result = ['successMessage' => 'Dependencia creada con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo crear el Dependencia'];
    }

    return redirect()->route('escalafon.temp_info_direccione.index')->with($result);
  }

  public function update(Request $request, TempInfoDireccione $temp_info_direccione)
  {
    $input = $request->validate([
      'nombre' => 'required',
      'acronimo' => 'required',
      'short' => 'required',
    ]);

    $temp_info_direccione->nombre = $request->nombre;
    $temp_info_direccione->parent_id = $request->parent_id;
    $temp_info_direccione->acronimo = $request->acronimo;
    $temp_info_direccione->short = $request->short;

    if ($temp_info_direccione->update()) {
      $result = ['successMessage' => 'Actualizado con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo actualizar'];
    }

    return redirect()->route('escalafon.dependencias.index')->with($result);
  }

  public function destroy(TempInfoDireccione $temp_info_direccione){
    if ($temp_info_direccione->delete()) {
      $result = ['successMessage' => 'Dependencia eliminada con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo eliminar el Dependencia'];
    }

    return redirect()->back()->with($result);
  }

  public function restore($id) 
  {                   
    try {
      $temp_info_direccione = TempInfoDireccione::withTrashed()->findOrFail($id);
      $temp_info_direccione->restore();
      $result = ['successMessage' => 'Dependencia restaurada con éxito'];
    }
    catch(\Exception $e) {
      $result = ['errorMessage' => 'No se pudo restaurar el Dependencia'];
      
    }        

    return redirect()->back()->with($result);
  }
}
