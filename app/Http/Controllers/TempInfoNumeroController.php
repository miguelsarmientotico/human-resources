<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TempInfoNumero;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;

class TempInfoNumeroController extends Controller
{
  public function index(Request $request)
  {
    $temp_info_numeros = TempInfoNumero::select('id', 'nombre')->get();
    if(!$request->has('page')){
      return Inertia::render('Escalafon/TempInfoNumeros/Listar', compact('temp_info_numeros'));
    }

    $query = TempInfoNumero::where('nombre', 'like', '%' . $request->filter . '%')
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

  public function show(TempInfoNumero $temp_info_numero){
    //dd($dependencia);
    $temp_info_numeros = TempInfoNumero::select('id', 'nombre')->get();
    return Inertia::render('Escalafon/TempInfoNumeros/NuevoMostrar', compact('temp_info_numero','temp_info_numeros'));
  }

  public function create()
  {
    $temp_info_numero = null;
    $temp_info_numeros = TempInfoNumero::select('id', 'nombre')->get();
    return Inertia::render('Escalafon/TempInfoNumeros/NuevoMostrar', compact('temp_info_numero', 'temp_info_numeros'));
  }

  public function store(Request $request)
  {

    $input = $request->validate([
      'nombre' => 'required',
      'acronimo' => 'required',
      'short' => 'required',
    ]);

    $temp_info_numero = new TempInfoNumero;
    $temp_info_numero->nombre = $request->nombre;
    $temp_info_numero->parent_id = $request->parent_id;
    $temp_info_numero->acronimo = $request->acronimo;
    $temp_info_numero->short = $request->short;

    if ($temp_info_numero->save()) {
      $result = ['successMessage' => 'Dependencia creada con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo crear el Dependencia'];
    }

    return redirect()->route('escalafon.temp_info_numeros.index')->with($result);
  }

  public function update(Request $request, TempInfoNumero $temp_info_numero)
  {
    $input = $request->validate([
      'nombre' => 'required',
      'acronimo' => 'required',
      'short' => 'required',
    ]);

    $temp_info_numero->nombre = $request->nombre;
    $temp_info_numero->parent_id = $request->parent_id;
    $temp_info_numero->acronimo = $request->acronimo;
    $temp_info_numero->short = $request->short;

    if ($temp_info_numero->update()) {
      $result = ['successMessage' => 'Actualizado con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo actualizar'];
    }

    return redirect()->route('escalafon.temp_info_numeros.index')->with($result);
  }

  public function destroy(TempInfoNumero $temp_info_numero){
    if ($temp_info_numero->delete()) {
      $result = ['successMessage' => 'Dependencia eliminada con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo eliminar el Dependencia'];
    }

    return redirect()->back()->with($result);
  }

  public function restore($id) 
  {                   
    try {
      $temp_info_numero = TempInfoNumero::withTrashed()->findOrFail($id);
      $temp_info_numero->restore();
      $result = ['successMessage' => 'Dependencia restaurada con éxito'];
    }
    catch(\Exception $e) {
      $result = ['errorMessage' => 'No se pudo restaurar el Dependencia'];           
    }        

    return redirect()->back()->with($result);
  }
}
