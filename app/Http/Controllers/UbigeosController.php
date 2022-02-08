<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ubigeos;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;

class UbigeosController extends Controller
{
    //
  public function index(Request $request)
  {
    if(!$request->has('page')){
      return Inertia::render('Admin/General/Ubigeo/Listar');
    }

    $query = Ubigeos::where('codigo', 'like', '%' . $request->filter . '%')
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

  public function show(Ubigeos $ubigeos){
    return Inertia::render('Admin/General/Ubigeo/Listar', compact('ubigeos'));
  }

  public function create()
  {
    $ubigeos = null;
    return Inertia::render('Admin/General/Ubigeo/Nuevo', compact('ubigeos'));
  }

  public function store(Request $request)
  {
    $input = $request->validate([
      'codigo' => 'required',
      'departamento' => 'required',
      'provincia' => 'required',
      'distrito' => 'required',
    ]);

    $ubigeos = new Ubigeos;
    $ubigeos->codigo = $request->codigo;
    $ubigeos->departamento = $request->departamento;
    $ubigeos->provincia = $request->provincia;
    $ubigeos->distrito = $request->distrito;

    if ($ubigeos->save()) {
      $result = ['successMessage' => 'Usuario creada con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo crear el usuario'];
    }

    return redirect()->route('general.ubigeos.index')->with($result);
  }

  public function update(Request $request, Ubigeos $ubigeos)
  {
    $input = $request->validate([
      'codigo' => 'required',
      'departamento' => 'required',
      'provincia' => 'required',
      'distrito' => 'required',
    ]);

    $ubigeos->codigo = $request->codigo;
    $ubigeos->departamento = $request->departamento;
    $ubigeos->provincia = $request->provincia;
    $ubigeos->distrito = $request->distrito;

    if ($ubigeos->update()) {
      $result = ['successMessage' => 'Actualizado con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo actualizar'];
    }

    return redirect()->route('general.ubigeos.index')->with($result);
  }

  public function destroy(Ubigeos $ubigeos){
    if ($ubigeos->delete()) {
      $result = ['successMessage' => 'Area eliminada con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo eliminar el Area'];
    }

    return redirect()->back()->with($result);
  }

  public function restore($id) 
  {                   
    try {
      $ubigeos = Ubigeos::withTrashed()->findOrFail($id);
      $ubigeos->restore();
      $result = ['successMessage' => 'Area restaurada con éxito'];
    }
    catch(\Exception $e) {
      $result = ['errorMessage' => 'No se pudo restaurar el area'];
      \Log::warning('UbigeosController@restore, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());           
    }        

    return redirect()->back()->with($result);
  }
}
