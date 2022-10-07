<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TempInfoVacuna;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;

class TempInfoVacunaController extends Controller
{
  public function index(Request $request)
  {
    $temp_info_vacunas = TempInfoVacuna::select('id', 'nombre')->get();
    if(!$request->has('page')){
      return Inertia::render('Escalafon/TempInfoVacunas/Listar', compact('temp_info_vacunas'));
    }

    $query = TempInfoVacuna::where('nombre', 'like', '%' . $request->filter . '%')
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

  public function show(TempInfoVacuna $temp_info_vacuna){
    //dd($dependencia);
    $temp_info_vacunas = TempInfoVacuna::select('id', 'nombre')->get();
    return Inertia::render('Escalafon/TempInfoVacunas/NuevoMostrar', compact('temp_info_vacuna','temp_info_vacunas'));
  }

  public function create()
  {
    $temp_info_vacuna = null;
    $temp_info_vacunas = TempInfoVacuna::select('id', 'nombre')->get();
    return Inertia::render('Escalafon/TempInfoVacunas/NuevoMostrar', compact('temp_info_vacuna', 'temp_info_vacunas'));
  }

  public function store(Request $request)
  {

    $input = $request->validate([
      'nombre' => 'required',
      'acronimo' => 'required',
      'short' => 'required',
    ]);

    $temp_info_vacuna = new TempInfoVacuna;
    $temp_info_vacuna->nombre = $request->nombre;
    $temp_info_vacuna->parent_id = $request->parent_id;
    $temp_info_vacuna->acronimo = $request->acronimo;
    $temp_info_vacuna->short = $request->short;

    if ($temp_info_vacuna->save()) {
      $result = ['successMessage' => 'Dependencia creada con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo crear el Dependencia'];
    }

    return redirect()->route('escalafon.temp_info_vacunas.index')->with($result);
  }

  public function update(TempInfoVacuna $temp_info_vacuna, Request $request )
  {
    $input = $request->validate([
      'tipo_vacuna_id' => 'required',
      'fecha_vacuna' => 'required',
      'numero_dosis' => 'required',
      'fabricante_lote' => 'required',
      'lugar_direccion' => 'required',
    ]);

    $temp_info_vacuna->tipo_vacuna_id = $request->tipo_vacuna_id;
    $temp_info_vacuna->fecha_vacuna = $request->fecha_vacuna;
    $temp_info_vacuna->numero_dosis = $request->numero_dosis;
    $temp_info_vacuna->fabricante_lote = $request->fabricante_lote;
    $temp_info_vacuna->lugar_direccion = $request->lugar_direccion;

    if ($temp_info_vacuna->update()) {
      $result = ['successMessage' => 'Actualizado con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo actualizar'];
    }

    return redirect()->back()->with($result);
  }

  public function destroy(TempInfoVacuna $temp_info_vacuna){
    if ($temp_info_vacuna->delete()) {
      $result = ['successMessage' => 'Dependencia eliminada con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo eliminar el Dependencia'];
    }

    return redirect()->back()->with($result);
  }

  public function restore($id) 
  {                   
    try {
      $temp_info_vacuna = TempInfoVacuna::withTrashed()->findOrFail($id);
      $temp_info_vacuna->restore();
      $result = ['successMessage' => 'Dependencia restaurada con éxito'];
    }
    catch(\Exception $e) {
      $result = ['errorMessage' => 'No se pudo restaurar el Dependencia'];           
    }        

    return redirect()->back()->with($result);
  }
}
