<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TipoTrabajador;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;

class TipoTrabajadorController extends Controller
{
    //
  public function index(Request $request)
  {
    if(!$request->has('page')){
      return Inertia::render('Escalafon/TipoTrabajadores/Listar');
    }

    $query = TipoTrabajador::where('nombre', 'like', '%' . $request->filter . '%')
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

  public function show(TipoTrabajador $tipo_trabajadore){
    return Inertia::render('Escalafon/TipoTrabajadores/NuevoMostrar', compact('tipo_trabajadore'));
  }

  public function create()
  {
    $tipo_trabajadore = null;
    return Inertia::render('Escalafon/TipoTrabajadores/NuevoMostrar', compact('tipo_trabajadore'));
  }

  public function store(Request $request)
  {
    $input = $request->validate([
      'nombre' => 'required',
      'descripcion' => 'required',
    ]);

    $tipo_trabajadore = new TipoTrabajador;
    $tipo_trabajadore->nombre = $request->nombre;
    $tipo_trabajadore->descripcion = $request->descripcion;

    if ($tipo_trabajadore->save()) {
      $result = ['successMessage' => 'Tipo de Trabajador creado con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo crear el Tipo de Periodo'];
    }

    return redirect()->route('escalafon.tipo_trabajadores.index')->with($result);
  }

  public function update(Request $request, TipoTrabajador $tipo_trabajadore)
  {
    $input = $request->validate([
      'nombre' => 'required',
      'descripcion' => 'required',
    ]);

    $tipo_trabajadore->nombre = $request->nombre;
    $tipo_trabajadore->descripcion = $request->descripcion;

    if ($tipo_trabajadore->update()) {
      $result = ['successMessage' => 'Actualizado con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo actualizar'];
    }

    return redirect()->route('escalafon.tipo_trabajadores.index')->with($result);
  }

  public function destroy(TipoTrabajador $tipo_trabajadore){
    if ($tipo_trabajadore->delete()) {
      $result = ['successMessage' => 'Tipo de Periodo eliminado con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo eliminar el Tipo de Periodo'];
    }

    return redirect()->back()->with($result);
  }

  public function restore($id) 
  {                   
    try {
      $tipo_trabajadore = TipoTrabajador::withTrashed()->findOrFail($id);
      $tipo_trabajadore->restore();
      $result = ['successMessage' => 'Tipo de Periodo restaurado con éxito'];
    }
    catch(\Exception $e) {
      $result = ['errorMessage' => 'No se pudo restaurar el Tipo de Periodo'];
      \Log::warning('TipoTrabajadorController@restore, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());           
    }        

    return redirect()->back()->with($result);
  }
}
