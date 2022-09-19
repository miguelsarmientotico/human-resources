<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CargoLaboral;
use App\Models\Dependencia;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;

class CargoLaboralController extends Controller
{
  public function index(Request $request)
  {
    $dependencias = Dependencia::select('id', 'nombre')->get();
    if(!$request->has('page')){
      return Inertia::render('Escalafon/CargoLaborales/Listar', compact('dependencias'));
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

  public function show(CargoLaboral $cargo_laborale){
    $dependencias = Dependencia::select('id', 'nombre')->get();
    return Inertia::render('Escalafon/CargoLaborales/NuevoMostrar', compact('cargo_laborale','dependencias'));
  }

  public function create()
  {
    $cargo_laborale = null;
    $dependencias = Dependencia::select('id', 'nombre')->get();
    return Inertia::render('Escalafon/CargoLaborales/NuevoMostrar', compact('cargo_laborale','dependencias'));
  }

  public function store(Request $request)
  {
    $input = $request->validate([
      'nombre' => 'required',
      'dependencia_id' => 'required',
    ]);

    $cargo_laborale = new CargoLaboral;
    $cargo_laborale->nombre = $request->nombre;
    $cargo_laborale->dependencia_id = $request->dependencia_id;

    if ($cargo_laborale->save()) {
      $result = ['successMessage' => 'Cargo Laboral creado exitosamente'];
    } else {
      $result = ['errorMessage' => 'No se pudo crear el Cargo Laboral'];
    }

    return redirect()->route('escalafon.cargo_laborales.index')->with($result);
  }

  public function update(Request $request, CargoLaboral $cargo_laborale)
  {
    $input = $request->validate([
      'nombre' => 'required',
      'dependencia_id' => 'required',
    ]);

    $cargo_laborale->nombre = $request->nombre;
    $cargo_laborale->dependencia_id = $request->dependencia_id;

    if ($cargo_laborale->update()) {
      $result = ['successMessage' => 'Actualizado con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo actualizar'];
    }

    return redirect()->route('escalafon.cargo_laborales.index')->with($result);
  }

  public function destroy(CargoLaboral $cargo_laborale){
    if ($cargo_laborale->delete()) {
      $result = ['successMessage' => 'Cargo Laboral eliminado con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo eliminar el Cargo Laboral'];
    }

    return redirect()->back()->with($result);
  }

  public function restore($id) 
  {                   
    try {
      $cargo_laborale = CargoLaboral::withTrashed()->findOrFail($id);
      $cargo_laborale->restore();
      $result = ['successMessage' => 'Cargo Laboral restaurado con éxito'];
    }
    catch(\Exception $e) {
      $result = ['errorMessage' => 'No se pudo restaurar el Cargo Laboral'];
      \Log::warning('CargoLaboral@restore, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());           
    }        

    return redirect()->back()->with($result);
  }
}
