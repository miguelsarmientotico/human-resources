<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TipoValidacione;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;

class TipoValidacioneController extends Controller
{
  public function index(Request $request)
  {
    if(!$request->has('page')){
      return Inertia::render('Escalafon/TipoValidaciones/Listar');
    }

    $query = TipoValidacione::where('nombre', 'like', '%' . $request->filter . '%')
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

  public function show(TipoValidacione $tipo_validacione){
    return Inertia::render('Escalafon/TipoValidaciones/NuevoMostrar', compact('tipo_validacione'));
  }

  public function create()
  {
    $tipo_validacione = null;
    return Inertia::render('Escalafon/TipoValidaciones/NuevoMostrar', compact('tipo_validacione'));
  }

  public function store(Request $request)
  {

    $input = $request->validate([
      'nombre' => 'required',
      'acronimo' => 'required',
      'short' => 'required',
    ]);

    $tipo_validacione = new TipoValidacione;
    $tipo_validacione->nombre = $request->nombre;
    $tipo_validacione->parent_id = $request->parent_id;
    $tipo_validacione->acronimo = $request->acronimo;
    $tipo_validacione->short = $request->short;

    if ($tipo_validacione->save()) {
      $result = ['successMessage' => 'TipoValidacione creada con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo crear el TipoValidacione'];
    }

    return redirect()->route('escalafon.tipo_validaciones.index')->with($result);
  }

  public function update(Request $request, TipoValidacione $tipo_validacione)
  {
    $input = $request->validate([
      'nombre' => 'required',
      'acronimo' => 'required',
      'short' => 'required',
    ]);

    $tipo_validacione->nombre = $request->nombre;
    $tipo_validacione->parent_id = $request->parent_id;
    $tipo_validacione->acronimo = $request->acronimo;
    $tipo_validacione->short = $request->short;

    if ($tipo_validacione->update()) {
      $result = ['successMessage' => 'Actualizado con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo actualizar'];
    }

    return redirect()->route('escalafon.tipo_validaciones.index')->with($result);
  }

  public function destroy(TipoValidacione $tipo_validacione){
    if ($tipo_validacione->delete()) {
      $result = ['successMessage' => 'TipoValidacione eliminada con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo eliminar el TipoValidacione'];
    }

    return redirect()->back()->with($result);
  }

  public function restore($id) 
  {                   
    try {
      $tipo_validacione = TipoValidacione::withTrashed()->findOrFail($id);
      $tipo_validacione->restore();
      $result = ['successMessage' => 'TipoValidacione restaurada con éxito'];
    }
    catch(\Exception $e) {
      $result = ['errorMessage' => 'No se pudo restaurar el TipoValidacione'];
      \Log::warning('TipoValidacione@restore, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());           
    }        

    return redirect()->back()->with($result);
  }
}
