<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CargoLaboral;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;

class CargoLaboralController extends Controller
{
  public function index(Request $request)
  {
    if(!$request->has('page')){
      return Inertia::render('Escalafon/CargoLaborales/Listar');
    }

    $query = CargoLaboral::where('nombre', 'like', '%' . $request->filter . '%')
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

  public function show(CargoLaboral $cargolaboral){
    return Inertia::render('Escalafon/CargoLaborales/NuevoMostrar', compact('cargolaboral'));
  }

  public function create()
  {
    $cargolaboral = null;
    return Inertia::render('Escalafon/CargoLaborales/NuevoMostrar', compact('cargolaboral'));
  }

  public function store(Request $request)
  {
    $input = $request->validate([
      'nombre' => 'required',
      'dependencia_id' => 'required',
    ]);

    $cargolaboral = new CargoLaboral;
    $cargolaboral->nombre = $request->nombre;
    $cargolaboral->dependencia_id = $request->dependencia_id;

    if ($cargolaboral->save()) {
      $result = ['successMessage' => 'cargo laboral creado exitosamente'];
    } else {
      $result = ['errorMessage' => 'No se pudo crear el cargo laboral'];
    }

    return redirect()->route('escalafon.cargo_laborales.index')->with($result);
  }

  public function update(Request $request, CargoLaboral $cargolaboral)
  {
    $input = $request->validate([
      'nombre' => 'required',
      'dependencia_id' => 'required',
    ]);

    $cargolaboral->nombre = $request->nombre;
    $cargolaboral->dependencia_id = $request->dependencia_id;

    if ($cargolaboral->update()) {
      $result = ['successMessage' => 'Actualizado con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo actualizar'];
    }

    return redirect()->route('escalafon.cargo_laborales.index')->with($result);
  }

  public function destroy(CargoLaboral $cargolaboral){
    if ($cargolaboral->delete()) {
      $result = ['successMessage' => 'Area eliminada con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo eliminar el Area'];
    }

    return redirect()->back()->with($result);
  }

  public function restore($id) 
  {                   
    try {
      $cargolaboral = CargoLaboral::withTrashed()->findOrFail($id);
      $cargolaboral->restore();
      $result = ['successMessage' => 'Area restaurada con éxito'];
    }
    catch(\Exception $e) {
      $result = ['errorMessage' => 'No se pudo restaurar el area'];
      \Log::warning('CargoLaboral@restore, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());           
    }        

    return redirect()->back()->with($result);
  }
}
