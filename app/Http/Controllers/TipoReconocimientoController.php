<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TipoReconocimiento;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;

class TipoReconocimientoController extends Controller
{
    //
  public function index(Request $request)
  {
    if(!$request->has('page')){
      return Inertia::render('Escalafon/TipoReconocimientos/Listar');
    }

    $query = TipoReconocimiento::where('descripcion', 'like', '%' . $request->filter . '%')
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

  public function show(TipoReconocimiento $tipo_reconocimiento){
    return Inertia::render('Escalafon/TipoReconocimientos/NuevoMostrar', compact('tipo_reconocimiento'));
  }

  public function create()
  {
    $tipo_reconocimiento = null;
    return Inertia::render('Escalafon/TipoReconocimientos/NuevoMostrar', compact('tipo_reconocimiento'));
  }

  public function store(Request $request)
  {
    $input = $request->validate([
      'descripcion' => 'required',
      'fecha' => 'required',
    ]);

    $tipo_reconocimiento = new TipoReconocimiento;
    $tipo_reconocimiento->descripcion = $request->descripcion;
    $tipo_reconocimiento->fecha = $request->fecha;

    if ($tipo_reconocimiento->save()) {
      $result = ['successMessage' => 'Usuario creada con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo crear el usuario'];
    }

    return redirect()->route('escalafon.tipo_reconocimientos.index')->with($result);
  }

  public function update(Request $request, TipoReconocimiento $tipo_reconocimiento)
  {
    $input = $request->validate([
      'descripcion' => 'required',
      'fecha' => 'required',
    ]);

    $tipo_reconocimiento->descripcion = $request->descripcion;
    $tipo_reconocimiento->fecha = $request->fecha;

    if ($tipo_reconocimiento->update()) {
      $result = ['successMessage' => 'Actualizado con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo actualizar'];
    }

    return redirect()->route('escalafon.tipo_reconocimientos.index')->with($result);
  }

  public function destroy(TipoReconocimiento $tipo_reconocimiento){
    if ($tipo_reconocimiento->delete()) {
      $result = ['successMessage' => 'Area eliminada con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo eliminar el Area'];
    }

    return redirect()->back()->with($result);
  }

  public function restore($id) 
  {                   
    try {
      $tipo_reconocimiento = TipoReconocimiento::withTrashed()->findOrFail($id);
      $tipo_reconocimiento->restore();
      $result = ['successMessage' => 'Area restaurada con éxito'];
    }
    catch(\Exception $e) {
      $result = ['errorMessage' => 'No se pudo restaurar el area'];
      \Log::warning('TipoReconocimientoController@restore, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());           
    }        

    return redirect()->back()->with($result);
  }
}
