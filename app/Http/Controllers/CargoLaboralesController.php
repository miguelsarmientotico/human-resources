<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CargoLaborales;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;

class CargoLaboralesController extends Controller
{
  public function index(Request $request)
  {
    if(!$request->has('page')){
      return Inertia::render('Escalafon/CargoLaboral/Listar');
    }

    $query = CargoLaborales::where('nombre', 'like', '%' . $request->filter . '%')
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

  public function show(CargoLaborales $cargolaboral){
    return Inertia::render('Escalafon/CargoLaboral/Nuevo', compact('cargolaboral'));
  }

  public function create()
  {
    $cargolaboral = null;
    return Inertia::render('Escalafon/CargoLaboral/NuevoCargoLaboral', compact('cargolaboral'));
  }

  public function store(Request $request)
  {
    $input = $request->validate([
      'nombre' => 'required',
      'dependencia_id' => 'required',
    ]);

    $cargolaboral = new CargoLaborales;
    $cargolaboral->nombre = $request->nombre;
    $cargolaboral->dependencia_id = $request->dependencia_id;

    if ($cargolaboral->save()) {
      $result = ['successMessage' => 'cargo laboral creado exitosamente'];
    } else {
      $result = ['errorMessage' => 'No se pudo crear el cargo laboral'];
    }

    return redirect()->route('escalafon.cargolaborales.index')->with($result);
  }

  public function update(Request $request, CargoLaborales $cargolaboral)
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

    return redirect()->route('admin.cargolaboral.index')->with($result);
  }

  public function destroy(CargoLaborales $cargolaboral){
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
      $cargolaboral = CargoLaborales::withTrashed()->findOrFail($id);
      $cargolaboral->restore();
      $result = ['successMessage' => 'Area restaurada con éxito'];
    }
    catch(\Exception $e) {
      $result = ['errorMessage' => 'No se pudo restaurar el area'];
      \Log::warning('CargoLaboralesController@restore, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());           
    }        

    return redirect()->back()->with($result);
  }
}
