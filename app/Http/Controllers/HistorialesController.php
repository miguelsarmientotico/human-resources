<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Historiales;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;

class HistorialesController extends Controller
{
    //
  public function index(Request $request)
  {
    if(!$request->has('page')){
      return Inertia::render('Escalafon/TiempoServicio/Listar');
    }

    $query = Historiales::where('fecha_inicio', 'like', '%' . $request->filter . '%')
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

  public function show(Historiales $historial){
    return Inertia::render('Escalafon/TiempoServicio/Nuevo', compact('historial'));
  }

  public function create()
  {
    $historial = null;
    return Inertia::render('Escalafon/TiempoServicio/Nuevo', compact('historial'));
  }

  public function store(Request $request)
  {
    $input = $request->validate([
      'tipo_periodo_id' => 'required',
      'fecha_inicio' => 'required',
      'fecha_fin' => 'required',
    ]);

    $historial = new Historiales;
    $historial->tipo_periodo_id = $request->tipo_periodo_id;
    $historial->fecha_inicio = $request->fecha_inicio;
    $historial->fecha_fin = $request->fecha_fin;

    if ($historial->save()) {
      $result = ['successMessage' => 'Usuario creada con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo crear el usuario'];
    }

    return redirect()->route('escalafon.historiales.index')->with($result);
  }

  public function update(Request $request, Historiales $historial)
  {
    $input = $request->validate([
      'tipo_periodo_id' => 'required',
      'fecha_inicio' => 'required',
      'fecha_fin' => 'required',
    ]);

    $historial->tipo_periodo_id = $request->tipo_periodo_id;
    $historial->fecha_inicio = $request->fecha_inicio;
    $historial->fecha_fin = $request->fecha_fin;

    if ($historial->update()) {
      $result = ['successMessage' => 'Actualizado con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo actualizar'];
    }

    return redirect()->route('escalafon.historiales.index')->with($result);
  }

  public function destroy(Historiales $historial){
    if ($historial->delete()) {
      $result = ['successMessage' => 'Area eliminada con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo eliminar el Area'];
    }

    return redirect()->back()->with($result);
  }

  public function restore($id) 
  {                   
    try {
      $historial = Historiales::withTrashed()->findOrFail($id);
      $historial->restore();
      $result = ['successMessage' => 'Area restaurada con éxito'];
    }
    catch(\Exception $e) {
      $result = ['errorMessage' => 'No se pudo restaurar el area'];
      \Log::warning('HistorialesController@restore, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());           
    }        

    return redirect()->back()->with($result);
  }
}
