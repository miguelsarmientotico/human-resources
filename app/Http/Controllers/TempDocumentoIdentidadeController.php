<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TempDocumentoIdentidade;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;

class TempDocumentoIdentidadeController extends Controller
{
  public function index(Request $request)
  {
    $temp_documento_identidades = TempDocumentoIdentidade::select('id', 'nombre')->get();
    if(!$request->has('page')){
      return Inertia::render('Escalafon/TempDocumentoIdentidade/Listar', compact('temp_documento_identidades'));
    }

    $query = TempDocumentoIdentidade::where('nombre', 'like', '%' . $request->filter . '%')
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

  public function show(TempDocumentoIdentidade $temp_documento_identidade){
    //dd($dependencia);
    $temp_documento_identidades = TempDocumentoIdentidade::select('id', 'nombre')->get();
    return Inertia::render('Escalafon/TempDocumentoIdentidades/NuevoMostrar', compact('temp_documento_identidade','temp_documento_identidades'));
  }

  public function create()
  {
    $temp_documento_identidade = null;
    $temp_documento_identidades = TempDocumentoIdentidade::select('id', 'nombre')->get();
    return Inertia::render('Escalafon/TempDocumentoIdentidades/NuevoMostrar', compact('temp_documento_identidade', 'temp_documento_identidades'));
  }

  public function store(Request $request)
  {

    $input = $request->validate([
      'nombre' => 'required',
      'acronimo' => 'required',
      'short' => 'required',
    ]);

    $temp_documento_identidade = new TempDocumentoIdentidade;
    $temp_documento_identidade->nombre = $request->nombre;
    $temp_documento_identidade->parent_id = $request->parent_id;
    $temp_documento_identidade->acronimo = $request->acronimo;
    $temp_documento_identidade->short = $request->short;

    if ($temp_documento_identidade->save()) {
      $result = ['successMessage' => 'Dependencia creada con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo crear el Dependencia'];
    }

    return redirect()->route('escalafon.temp_documento_identidades.index')->with($result);
  }

  public function update(Request $request, TempDocumentoIdentidade $temp_documento_identidade)
  {
    $input = $request->validate([
      'nombre' => 'required',
      'acronimo' => 'required',
      'short' => 'required',
    ]);

    $temp_documento_identidade->nombre = $request->nombre;
    $temp_documento_identidade->parent_id = $request->parent_id;
    $temp_documento_identidade->acronimo = $request->acronimo;
    $temp_documento_identidade->short = $request->short;

    if ($temp_documento_identidade->update()) {
      $result = ['successMessage' => 'Actualizado con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo actualizar'];
    }

    return redirect()->route('escalafon.temp_documento_identidades.index')->with($result);
  }

  public function destroy(TempDocumentoIdentidade $temp_documento_identidade){
    if ($temp_documento_identidade->delete()) {
      $result = ['successMessage' => 'Dependencia eliminada con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo eliminar el Dependencia'];
    }

    return redirect()->back()->with($result);
  }

  public function restore($id) 
  {                   
    try {
      $temp_documento_identidade = TempDocumentoIdentidade::withTrashed()->findOrFail($id);
      $temp_documento_identidade->restore();
      $result = ['successMessage' => 'Dependencia restaurada con éxito'];
    }
    catch(\Exception $e) {
      $result = ['errorMessage' => 'No se pudo restaurar el Dependencia'];           
    }        

    return redirect()->back()->with($result);
  }
}
