<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TipoIngreso;
use App\Models\LeyIngreso;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;

class TipoIngresoController extends Controller
{
  public function index(Request $request)
  {
    if(!$request->has('page')){
      return Inertia::render('Escalafon/TipoIngresos/Listar');
    }

    $query = TipoIngreso::with('ley_ingreso')->where('descripcion', 'like', '%' . $request->filter . '%')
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

  public function show(TipoIngreso $tipo_ingreso){
    return Inertia::render('Escalafon/TipoIngresos/NuevoMostrar', compact('tipo_ingreso'));
  }

  public function create()
  {
    $tipo_ingreso = null;
    $ley_ingresos = LeyIngreso::select('id', 'descripcion')->get();
    return Inertia::render('Escalafon/TipoIngresos/NuevoMostrar', compact('tipo_ingreso', 'ley_ingresos'));
  }

  public function store(Request $request)
  {
    $input = $request->validate([
      'descripcion' => 'required',
      'monto' => 'required',
      'variable' => 'required',
      'ley_ingreso_id' => 'required',
    ]);

    $tipo_ingreso = new TipoIngreso;
    $tipo_ingreso->descripcion = $request->descripcion;
    $tipo_ingreso->variable = $request->variable;
    $tipo_ingreso->monto = $request->monto;
    $tipo_ingreso->ley_ingreso_id = $request->ley_ingreso_id;

    if ($tipo_ingreso->save()) {
      $result = ['successMessage' => 'Tipo de Categoria creado con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo crear el Tipo de Categoria'];
    }

    return redirect()->route('escalafon.tipo_ingresos.index')->with($result);
  }

  public function update(Request $request, TipoIngreso $tipo_ingreso)
  {
    $input = $request->validate([
      'descripcion' => 'required',
      'monto' => 'required',
      'variable' => 'required',
    ]);

    $tipo_ingreso->descripcion = $request->descripcion;
    $tipo_ingreso->variable = $request->variable;
    $tipo_ingreso->monto = $request->monto;

    if ($tipo_ingreso->update()) {
      $result = ['successMessage' => 'Actualizado con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo actualizar'];
    }

    return redirect()->route('escalafon.tipo_ingresos.index')->with($result);
  }

  public function destroy(TipoIngreso $tipo_ingreso){
    if ($tipo_ingreso->delete()) {
      $result = ['successMessage' => 'Tipo de Categoria eliminado con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo eliminar el Tipo de Categoria'];
    }

    return redirect()->back()->with($result);
  }

  public function restore($id) 
  {                   
    try {
      $tipo_ingreso = TipoIngreso::withTrashed()->findOrFail($id);
      $tipo_ingreso->restore();
      $result = ['successMessage' => 'Tipo de Categoria restaurado con éxito'];
    }
    catch(\Exception $e) {
      $result = ['errorMessage' => 'No se pudo restaurar el Tipo de Categoria'];
      \Log::warning('TipoCategoriaController@restore, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());           
    }        

    return redirect()->back()->with($result);
  }
}
