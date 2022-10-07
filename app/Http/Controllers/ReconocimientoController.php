<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\InformacionRol;
use App\Models\TipoPeriodo;
use App\Models\Persona;
use App\Models\DocumentoIdentidad;
use App\Models\Reconocimiento;
use App\Models\TipoReconocimiento;
use App\Models\RolInformacionDocumentoLegajo;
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
    $historial_usuario = new HistorialUsuarioController;
    $historial = new Request;
    $historial_t = array(
      "nombre_tabla" => "reconocimientos",
      "statement" => "view",
      "element" => $reconocimiento,
    );
    $historial_usuario->store(json_decode(json_encode($historial_t)));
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
    $historial_usuario = new HistorialUsuarioController;
    $historial = new Request;
    $historial_t = array(
      "nombre_tabla" => "reconocimientos",
      "statement" => "insert",
      "element" => $reconocimiento,
    );
    $historial_usuario->store(json_decode(json_encode($historial_t)));
    } else {
      $result = ['errorMessage' => 'No se pudo crear el usuario'];
    }
    $informacion_role = InformacionRol::select('*' )
      ->where('id',$reconocimiento->informacion_rol_id)
      ->first();

    $rol_informacion_documento_legajo = RolInformacionDocumentoLegajo::select('*' )
      ->where('id',$informacion_role->rol_informacion_documento_legajo_id)
      ->first();

    return redirect()->route('escalafon.rolinformaciondocumentolegajopersonashow',compact('rol_informacion_documento_legajo'))->with($result);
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
    $historial_usuario = new HistorialUsuarioController;
    $historial = new Request;
    $historial_t = array(
      "nombre_tabla" => "reconocimientos",
      "statement" => "update",
      "element" => $reconocimiento,
    );
    $historial_usuario->store(json_decode(json_encode($historial_t)));
    } else {
      $result = ['errorMessage' => 'No se pudo actualizar'];
    }

    $informacion_role = InformacionRol::select('*' )
      ->where('id',$reconocimiento->informacion_rol_id)
      ->first();

    $rol_informacion_documento_legajo = RolInformacionDocumentoLegajo::select('*' )
      ->where('id',$informacion_role->rol_informacion_documento_legajo_id)
      ->first();

    return redirect()->route('escalafon.rolinformaciondocumentolegajopersonashow',compact('rol_informacion_documento_legajo'))->with($result);

  }

  public function destroy(Reconocimiento $reconocimiento){
    if ($reconocimiento->delete()) {
      $result = ['successMessage' => 'Reconocimiento eliminada con éxito'];
    $historial_usuario = new HistorialUsuarioController;
    $historial = new Request;
    $historial_t = array(
      "nombre_tabla" => "reconocimientos",
      "statement" => "destroy",
      "element" => $reconocimiento,
    );
    $historial_usuario->store(json_decode(json_encode($historial_t)));
    } else {
      $result = ['errorMessage' => 'No se pudo eliminar el Reconocimiento'];
    }

    return redirect()->back()->with($result);
  }

  public function restore($id) 
  {                   
    try {
      $reconocimiento = Reconocimiento::withTrashed()->findOrFail($id);
      $reconocimiento->restore();
      $result = ['successMessage' => 'Reconocimiento restaurada con éxito'];
    $historial_usuario = new HistorialUsuarioController;
    $historial = new Request;
    $historial_t = array(
      "nombre_tabla" => "reconocimientos",
      "statement" => "restore",
      "element" => $reconocimiento,
    );
    $historial_usuario->store(json_decode(json_encode($historial_t)));
    }
    catch(\Exception $e) {
      $result = ['errorMessage' => 'No se pudo restaurar el area'];
      \Log::warning('ReconocimientoController@restore, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());           
    }        

    return redirect()->back()->with($result);
  }

  public function reconocimientorol(RolInformacionDocumentoLegajo $rol_informacion_documento_legajo){
    //$informacion_role = InformacionRol::find($rol_informacion_documento_legajo->informacion_rol_id);
    $informacion_role = InformacionRol::where('rol_informacion_documento_legajo_id','like','%'.$rol_informacion_documento_legajo->id.'%')->first();
    if($informacion_role == null){
      $result = ['successMessage' => "Complete los Datos de Informacion Rol"];
      return redirect()->back()->with($result);
    }
    $reconocimientos = Reconocimiento::select('*')->where('informacion_rol_id', $informacion_role->id )
      ->orderBy('id', 'ASC')->get();
    return Inertia::render('Escalafon/Reconocimientos/ListarEspecifico', compact('informacion_role', 'reconocimientos'));
  }

  public function reconocimientoinformacionrol(InformacionRol $informacion_role){

    $reconocimientos = Reconocimiento::select('*')->where('informacion_rol_id',  $informacion_role->id )
      ->orderBy('id', 'ASC')->get();
    return Inertia::render('Escalafon/Reconocimientos/ListarEspecifico', compact('informacion_role', 'reconocimientos'));
  }
  
  public function reconocimientoinformacionrolcreate(InformacionRol $informacion_role){
    $tipo_reconocimientos = TipoReconocimiento::select('id', 'descripcion')->get();
    $rol_informacion_documento_legajo = RolInformacionDocumentoLegajo::select('*' )
      ->where('id',$informacion_role->rol_informacion_documento_legajo_id)
      ->first();
    $persona = Persona::select('*' )
      ->where('id',$rol_informacion_documento_legajo->persona_id)
      ->first();
    $documento_identidad = DocumentoIdentidad::select('*' )
      ->where('persona_id',$persona->id)
      ->first();
    return Inertia::render('Escalafon/Reconocimientos/NuevoMostrarEspecifico', compact('tipo_reconocimientos', 'informacion_role', 'persona','documento_identidad'));
  }
  
  public function reconocimientoinformacionrolshow(Reconocimiento $reconocimiento){
    $tipo_reconocimientos = TipoReconocimiento::select('id', 'descripcion')->get();
    $informacion_role = InformacionRol::select('*' )
      ->where('id',$reconocimiento->informacion_rol_id)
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
    return Inertia::render('Escalafon/Reconocimientos/NuevoMostrarEspecifico', compact('tipo_reconocimientos', 'reconocimiento','persona','documento_identidad')); 
  }
  
  public function reconocimientoinformacionrolupdate(Request $request, Reconocimiento $reconocimiento){
    $input = $request->validate([
      'tipo_reconocimiento_id' => 'required',
      'tiempo_efectivo' => 'required',
      'fecha' => 'required',
    ]);

    $reconocimiento->tipo_reconocimiento_id = $request->tipo_reconocimiento_id;
    $reconocimiento->tiempo_efectivo = $request->tiempo_efectivo;
    $reconocimiento->fecha = $request->fecha;

    if ($reconocimiento->update()) {
      $result = ['successMessage' => 'Actualizado con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo actualizar'];
    }

    $informacion_role = InformacionRol::find($reconocimiento->informacion_rol_id);

    return redirect()->route('escalafon.reconocimientoinformacionrol', [$informacion_role])->with($result);
  }
}
