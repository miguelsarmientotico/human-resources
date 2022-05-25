<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TempInfoIdioma;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;

class TempInfoIdiomaController extends Controller
{
  public function index(Request $request)
  {
    $temp_info_idiomas = TempInfoIdioma::select('id', 'nombre')->get();
    if(!$request->has('page')){
      return Inertia::render('Escalafon/TempInfoIdiomas/Listar', compact('temp_info_idiomas'));
    }

    $query = TempInfoIdioma::where('nombre', 'like', '%' . $request->filter . '%')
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

  public function show(TempInfoIdioma $temp_info_idioma){
    //dd($dependencia);
    $temp_info_idiomas = TempInfoIdioma::select('id', 'nombre')->get();
    return Inertia::render('Escalafon/TempInfoIdiomas/NuevoMostrar', compact('temp_info_idioma','temp_info_idiomas'));
  }

  public function create()
  {
    $temp_info_idioma = null;
    $temp_info_idiomas = TempInfoIdioma::select('id', 'nombre')->get();
    return Inertia::render('Escalafon/TempInfoIdiomas/NuevoMostrar', compact('temp_info_idioma', 'temp_info_idiomas'));
  }

  public function store(Request $request)
  {

    $input = $request->validate([
      'nombre' => 'required',
      'acronimo' => 'required',
      'short' => 'required',
    ]);

    $temp_info_idioma = new TempInfoIdioma;
    $temp_info_idioma->nombre = $request->nombre;
    $temp_info_idioma->parent_id = $request->parent_id;
    $temp_info_idioma->acronimo = $request->acronimo;
    $temp_info_idioma->short = $request->short;

    if ($temp_info_idioma->save()) {
      $result = ['successMessage' => 'Dependencia creada con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo crear el Dependencia'];
    }

    return redirect()->route('escalafon.temp_info_idiomas.index')->with($result);
  }

  public function update(Request $request, TempInfoIdioma $temp_info_idioma)
  {
    $input = $request->validate([
      'nombre' => 'required',
      'acronimo' => 'required',
      'short' => 'required',
    ]);

    $temp_info_idioma->nombre = $request->nombre;
    $temp_info_idioma->parent_id = $request->parent_id;
    $temp_info_idioma->acronimo = $request->acronimo;
    $temp_info_idioma->short = $request->short;

    if ($temp_info_idioma->update()) {
      $result = ['successMessage' => 'Actualizado con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo actualizar'];
    }

    return redirect()->route('escalafon.temp_info_idiomas.index')->with($result);
  }

  public function destroy(TempInfoIdioma $temp_info_idioma){
    if ($temp_info_idioma->delete()) {
      $result = ['successMessage' => 'Dependencia eliminada con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo eliminar el Dependencia'];
    }

    return redirect()->back()->with($result);
  }

  public function restore($id) 
  {                   
    try {
      $temp_info_idioma = TempInfoIdioma::withTrashed()->findOrFail($id);
      $temp_info_idioma->restore();
      $result = ['successMessage' => 'Dependencia restaurada con éxito'];
    }
    catch(\Exception $e) {
      $result = ['errorMessage' => 'No se pudo restaurar el Dependencia'];           
    }        

    return redirect()->back()->with($result);
  }
}
