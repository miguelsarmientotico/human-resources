<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Historial;
use App\Models\DocumentoIdentidad;
use App\Models\TipoPeriodo;
use App\Models\Persona;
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

    $informacion_role = InformacionRol::select('*' )
      ->where('id',$historial->informacion_rol_id)
      ->first();

    $rol_informacion_documento_legajo = RolInformacionDocumentoLegajo::select('*' )
      ->where('id',$informacion_role->rol_informacion_documento_legajo_id)
      ->first();

    return redirect()->route('escalafon.rolinformaciondocumentolegajopersonashow',compact('rol_informacion_documento_legajo'))->with($result);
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

  public function destroy(Historial $historiale){
    if ($historiale->delete()) {
      $result = ['successMessage' => 'Historial eliminada con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo eliminar el Historial'];
    }

    return redirect()->back()->with($result);
  }

  public function restore($id) 
  {                   
    try {
      $historiale = Historial::withTrashed()->findOrFail($id);
      $historiale->restore();
      $result = ['successMessage' => 'Historial restaurada con éxito'];
    }
    catch(\Exception $e) {
      $result = ['errorMessage' => 'No se pudo restaurar el area'];
      \Log::warning('HistorialController@restore, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());           
    }        

    return redirect()->back()->with($result);
  }

  public function historialrol(RolInformacionDocumentoLegajo $rol_informacion_documento_legajo){
    //$informacion_role = InformacionRol::find($rol_informacion_documento_legajo->informacion_rol_id);
    $informacion_role = InformacionRol::where('rol_informacion_documento_legajo_id','like','%'.$rol_informacion_documento_legajo->id.'%')->first();
    if($informacion_role == null){
      $result = ['successMessage' => "Complete los Datos de Informacion Rol"];
      return redirect()->back()->with($result);
    }
    $historiales = Historial::select('*')->where('informacion_rol_id',$informacion_role->id)
      ->orderBy('id', 'ASC')->get();
    return Inertia::render('Escalafon/Historiales/ListarEspecifico', compact('informacion_role', 'historiales'));
  }

  public function historialinformacionrol(InformacionRol $informacion_role){

    $historiales = Historial::select('*')->where('informacion_rol_id', $informacion_role->id)
      ->orderBy('id', 'ASC')->get();
    return Inertia::render('Escalafon/Historiales/ListarEspecifico', compact('informacion_role', 'historiales'));
  }
  
  public function historialinformacionrolcreate(InformacionRol $informacion_role){
    $tipo_periodos = TipoPeriodo::select('id', 'descripcion')->get();
    $rol_informacion_documento_legajo = RolInformacionDocumentoLegajo::select('*' )
      ->where('id',$informacion_role->rol_informacion_documento_legajo_id)
      ->first();
    $persona = Persona::select('*' )
      ->where('id',$rol_informacion_documento_legajo->persona_id)
      ->first();
    $documento_identidad = DocumentoIdentidad::select('*' )
      ->where('persona_id',$persona->id)
      ->first();
    return Inertia::render('Escalafon/Historiales/NuevoMostrarEspecifico', compact('tipo_periodos', 'informacion_role', 'persona','documento_identidad'));
  }
  
  public function historialinformacionrolshow(Historial $historiale){
    //dd($historiale);
    $tipo_periodos = TipoPeriodo::select('id', 'descripcion')->get();
    $informacion_role = InformacionRol::select('*' )
      ->where('id',$historiale->informacion_rol_id)
      ->first();
    $rol_informacion_documento_legajo = RolInformacionDocumentoLegajo::select('*' )
      ->where('id',$informacion_role->rol_informacion_documento_legajo_id)
      ->first();
    $persona = Persona::select('*' )
      ->where('id',$rol_informacion_documento_legajo->persona_id)
      ->first();
    $documento_identidad = DocumentoIdentidad::select('*' )
      ->where('persona_id',$persona->id)
      ->first();
    return Inertia::render('Escalafon/Historiales/NuevoMostrarEspecifico', compact('tipo_periodos',  'historiale','persona','documento_identidad'));
  }
  public function historialinformacionrolupdate(Request $request, Historial $historiale){
    $input = $request->validate([
      'tipo_periodo_id' => 'required',
      'fecha_inicio' => 'required',
      'fecha_fin' => 'required',
    ]);

    $historiale->tipo_periodo_id = $request->tipo_periodo_id;
    $historiale->fecha_inicio = $request->fecha_inicio;
    $historiale->fecha_fin = $request->fecha_fin;

    if ($historiale->update()) {
      $result = ['successMessage' => 'Actualizado con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo actualizar'];
    }
    $informacion_role = InformacionRol::find($historiale->informacion_rol_id);

    return redirect()->route('escalafon.historialinformacionrol', [$informacion_role])->with($result);
  }
}
