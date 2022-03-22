<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Historial;
use App\Models\TipoPeriodo;
use App\Models\RolInformacionDocumentoLegajo;
use App\Models\InformacionRol;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;

class HistorialController extends Controller
{
  public function index(Request $request)
  {
    if(!$request->has('page')){
      return Inertia::render('Escalafon/Historiales/Listar');
    }
    $query = Historial::where('fecha_inicio', 'like', '%' . $request->filter . '%')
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

  public function show(Historial $historial){
    $tipo_periodos = TipoPeriodo::select('id', 'descripcion')->get();
    return Inertia::render('Escalafon/Historiales/NuevoMostrar', compact('historial','tipo_periodos'));
  }

  public function create()
  {
    $historial = null;
    $tipo_periodos = TipoPeriodo::select('id', 'descripcion')->get();
    return Inertia::render('Escalafon/Historiales/NuevoMostrar', compact('historial', 'tipo_periodos'));
  }

  public function store(Request $request)
  {
    $informacion_role = InformacionRol::find($request->informacion_rol_id);

    $input = $request->validate([
      'tipo_periodo_id' => 'required',
      'fecha_inicio' => 'required',
      'fecha_fin' => 'required',
    ]);

    $historial = new Historial;
    $historial->tipo_periodo_id = $request->tipo_periodo_id;
    $historial->fecha_inicio = $request->fecha_inicio;
    $historial->fecha_fin = $request->fecha_fin;
    $historial->informacion_rol_id = $request->informacion_rol_id;

    if ($historial->save()) {
      $result = ['successMessage' => 'Usuario creada con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo crear el usuario'];
    }


    return redirect()->route('escalafon.historialinformacionrol',compact('informacion_role'))->with($result);
  }

  public function update(Request $request, Historial $historial)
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

  public function destroy(Historial $historial){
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
      $historial = Historial::withTrashed()->findOrFail($id);
      $historial->restore();
      $result = ['successMessage' => 'Area restaurada con éxito'];
    }
    catch(\Exception $e) {
      $result = ['errorMessage' => 'No se pudo restaurar el area'];
      \Log::warning('HistorialController@restore, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());           
    }        

    return redirect()->back()->with($result);
  }

  public function historialrol(RolInformacionDocumentoLegajo $rol_informacion_documento_legajo){

    $historiales = Historial::where('informacion_rol_id', 'like', '%' . $informacion_role->id . '%')
      ->orderBy('id', 'ASC');
    $informacion_role = InformacionRol::find($rol_informacion_documento_legajo->informacion_rol_id);
    $query = InformacionRol::where('rol_informacion_documento_legajo_id', 'like', '%' . $rol_informacion_documento_legajo->id . '%')
    return Inertia::render('Escalafon/Historiales/ListarEspecifico', compact('informacion_role', 'historiales'));
  }
  public function historialinformacionrol(InformacionRol $informacion_role){

    $historiales = Historial::where('informacion_rol_id', 'like', '%' . $informacion_role->id . '%')
      ->orderBy('id', 'ASC');
    return Inertia::render('Escalafon/Historiales/ListarEspecifico', compact('informacion_role', 'historiales'));
  }
  
  public function historialinformacionrolcreate(InformacionRol $informacion_role){
    $tipo_periodos = TipoPeriodo::select('id', 'descripcion')->get();
    return Inertia::render('Escalafon/Historiales/NuevoMostrarEspecifico', compact('tipo_periodos', 'informacion_role'));
  }
  
  public function historialinformacionrolshow(InformacionRol $informacion_role, Historial $historiale){
    $tipo_periodos = TipoPeriodo::select('id', 'descripcion')->get();
    return Inertia::render('Escalafon/Historiales/NuevoMostrarEspecifico', compact('tipo_periodos', 'informacion_role', 'historiale'));
  }
}
