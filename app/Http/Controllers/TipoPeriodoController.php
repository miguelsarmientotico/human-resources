<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TipoPeriodo;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;

class TipoPeriodoController extends Controller
{
    //
  public function index(Request $request)
  {
    if(!$request->has('page')){
      return Inertia::render('Admin/General/TipoPeriodo/Listar');
    }

    $query = TipoPeriodos::join('')->where('descripcion', 'like', '%' . $request->filter . '%')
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

  public function show(TipoPeriodos $tipoperiodos){
    return Inertia::render('Admin/General/TipoPeriodo/Nuevo', compact('tipoperiodos'));
  }

  public function create()
  {
    $tipoperiodos = null;
    return Inertia::render('Admin/General/TipoPeriodo/Nuevo', compact('tipoperiodos'));
  }

  public function store(Request $request)
  {
    $input = $request->validate([
      'descripcion' => 'required',
    ]);

    $tipoperiodos = new TipoPeriodos;
    $tipoperiodos->descripcion = $request->descripcion;

    if ($tipoperiodos->save()) {
      $result = ['successMessage' => 'Usuario creada con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo crear el usuario'];
    }

    return redirect()->route('general.tipoperiodos.index')->with($result);
  }

  public function update(Request $request, TipoPeriodos $tipoperiodos)
  {
    $input = $request->validate([
      'descripcion' => 'required',
    ]);

    $tipoperiodos->descripcion = $request->descripcion;

    if ($tipoperiodos->update()) {
      $result = ['successMessage' => 'Actualizado con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo actualizar'];
    }

    return redirect()->route('general.tipoperiodos.index')->with($result);
  }

  public function destroy(TipoPeriodos $tipoperiodos){
    if ($tipoperiodos->delete()) {
      $result = ['successMessage' => 'Area eliminada con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo eliminar el Area'];
    }

    return redirect()->back()->with($result);
  }

  public function restore($id) 
  {                   
    try {
      $tipoperiodos = TipoPeriodos::withTrashed()->findOrFail($id);
      $tipoperiodos->restore();
      $result = ['successMessage' => 'Area restaurada con éxito'];
    }
    catch(\Exception $e) {
      $result = ['errorMessage' => 'No se pudo restaurar el area'];
      \Log::warning('TipoPeriodosController@restore, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());           
    }        

    return redirect()->back()->with($result);
  }
}
