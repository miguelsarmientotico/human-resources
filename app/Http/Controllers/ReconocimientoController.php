<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\InformacionRol;
use App\Models\Reconocimiento;
use App\Models\TipoReconocimiento;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;

class ReconocimientoController extends Controller
{
  public function index(Request $request)
  {
    if(!$request->has('page')){
      return Inertia::render('Escalafon/Reconocimientos/Listar');
    }

    $query = Reconocimiento::where('tipo_reconocimiento_id', 'like', '%' . $request->filter . '%')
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

  public function show(Reconocimiento $reconocimiento){
    $tipo_reconocimientos = TipoReconocimiento::select('id', 'descripcion')->get();
    return Inertia::render('Escalafon/Reconocimientos/NuevoMostrar', compact('reconocimiento', 'tipo_reconocimientos'));
  }

  public function create()
  {
    $reconocimiento = null;
    $tipo_reconocimientos = TipoReconocimiento::select('id', 'descripcion')->get();
    return Inertia::render('Escalafon/Reconocimientos/NuevoMostrar', compact('reconocimiento', 'tipo_reconocimientos'));
  }

  public function store(Request $request)
  {
    $informacion_role = InformacionRol::find($request->informacion_rol_id);
    $input = $request->validate([
      'tipo_reconocimiento_id' => 'required',
      'tiempo_efectivo' => 'required',
      'fecha' => 'required',
    ]);

    $reconocimiento = new Reconocimiento;
    $reconocimiento->tipo_reconocimiento_id = $request->tipo_reconocimiento_id;
    $reconocimiento->tiempo_efectivo = $request->tiempo_efectivo;
    $reconocimiento->fecha = $request->fecha;
    $reconocimiento->informacion_rol_id = $request->informacion_rol_id;

    if ($reconocimiento->save()) {
      $result = ['successMessage' => 'Usuario creada con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo crear el usuario'];
    }

    return redirect()->route('escalafon.reconocimientoinformacionrol', compact('informacion_role'))->with($result);
  }

  public function update(Request $request, Reconocimiento $reconocimiento)
  {
    $input = $request->validate([
      'tipo_reconocimiento_id' => 'required',
      'tiempo_efectivo_unsa' => 'required',
    ]);

    $reconocimiento->tipo_reconocimiento_id = $request->tipo_reconocimiento_id;
    $reconocimiento->tiempo_efectivo_unsa = $request->tiempo_efectivo_unsa;

    if ($reconocimiento->update()) {
      $result = ['successMessage' => 'Actualizado con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo actualizar'];
    }

    return redirect()->route('escalafon.reconocimientos.index')->with($result);
  }

  public function destroy(Reconocimiento $reconocimiento){
    if ($reconocimiento->delete()) {
      $result = ['successMessage' => 'Area eliminada con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo eliminar el Area'];
    }

    return redirect()->back()->with($result);
  }

  public function restore($id) 
  {                   
    try {
      $reconocimiento = Reconocimiento::withTrashed()->findOrFail($id);
      $reconocimiento->restore();
      $result = ['successMessage' => 'Area restaurada con éxito'];
    }
    catch(\Exception $e) {
      $result = ['errorMessage' => 'No se pudo restaurar el area'];
      \Log::warning('ReconocimientoController@restore, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());           
    }        

    return redirect()->back()->with($result);
  }

  public function reconocimientoinformacionrol(InformacionRol $informacion_role){

    $reconocimientos = Reconocimiento::where('informacion_rol_id', 'like', '%' . $informacion_role->id . '%')
      ->orderBy('id', 'ASC');
    return Inertia::render('Escalafon/Reconocimientos/ListarEspecifico', compact('informacion_role', 'reconocimientos'));
  }
  
  public function reconocimientoinformacionrolcreate(InformacionRol $informacion_role){
    $tipo_reconocimientos = TipoReconocimiento::select('id', 'descripcion')->get();
    return Inertia::render('Escalafon/Reconocimientos/NuevoMostrarEspecifico', compact('tipo_reconocimientos', 'informacion_role'));
  }
  
  public function reconocimientoinformacionrolshow(InformacionRol $informacion_role, Reconocimiento $reconocimiento){
    $tipo_periodos = TipoPeriodo::select('id', 'descripcion')->get();
    return Inertia::render('Escalafon/Reconocimientos/NuevoMostrarEspecifico', compact('tipo_periodos', 'informacion_role', 'reconocimiento'));
  }
}
