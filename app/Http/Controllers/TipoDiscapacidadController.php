<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TipoDiscapacidad;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;

class TipoDiscapacidadController extends Controller
{
  public function buscarDiscTipo()
  {
      $tipo_disc = TipoDiscapacidad::select('id as value', 'descripcion as text')->get(); 
      return $tipo_disc;
  }
    //
  public function index(Request $request)
  {
    if(!$request->has('page')){
      return Inertia::render('Escalafon/TipoDiscapacidades/Listar');
    }

    $query = TipoDiscapacidad::where('descripcion', 'like', '%' . $request->filter . '%')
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

  public function show(TipoDiscapacidad $tipo_discapacidade){
    return Inertia::render('Escalafon/TipoDiscapacidades/NuevoMostrar', compact('tipo_discapacidade'));
  }

  public function create()
  {
    $tipo_discapacidade = null;
    return Inertia::render('Escalafon/TipoDiscapacidades/NuevoMostrar', compact('tipo_discapacidade'));
  }

  public function store(Request $request)
  {
    $input = $request->validate([
      'descripcion' => 'required',
    ]);

    $tipo_discapacidade = new TipoDiscapacidad;
    $tipo_discapacidade->descripcion = $request->descripcion;

    if ($tipo_discapacidade->save()) {
      $result = ['successMessage' => 'Tipo de Discapacidad creado con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo crear el Tipo de Discapacidad'];
    }

    return redirect()->route('escalafon.tipo_discapacidades.index')->with($result);
  }

  public function update(Request $request, TipoDiscapacidad $tipo_discapacidade)
  {
    $input = $request->validate([
      'descripcion' => 'required',
    ]);

    $tipo_discapacidade->descripcion = $request->descripcion;

    if ($tipo_discapacidade->update()) {
      $result = ['successMessage' => 'Actualizado con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo actualizar'];
    }

    return redirect()->route('escalafon.tipo_discapacidades.index')->with($result);
  }

  public function destroy(TipoDiscapacidad $tipo_discapacidade){
    if ($tipo_discapacidade->delete()) {
      $result = ['successMessage' => 'Tipo de Discapacidad eliminado con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo eliminar el Tipo de Discapacidad'];
    }

    return redirect()->back()->with($result);
  }

  public function restore($id) 
  {                   
    try {
      $tipo_discapacidade = TipoDiscapacidad::withTrashed()->findOrFail($id);
      $tipo_discapacidade->restore();
      $result = ['successMessage' => 'Tipo de Discapacidad restaurado con éxito'];
    }
    catch(\Exception $e) {
      $result = ['errorMessage' => 'No se pudo restaurar el area'];
      \Log::warning('TipoDiscapacidadController@restore, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());           
    }        

    return redirect()->back()->with($result);
  }
}
