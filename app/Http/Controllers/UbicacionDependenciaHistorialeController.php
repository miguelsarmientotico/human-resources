<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\UbicacionDependenciaHistoriale;
use App\Models\RolInformacionDocumentoLegajo;
use App\Models\Dependencia;
use App\Models\Ubicacion;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;

class UbicacionDependenciaHistorialeController extends Controller
{
  public function index(Request $request)
  {
    $query = UbicacionDependenciaHistoriale::where('rol_informacion_documento_legajo_id', $request->rol_informacion_documento_legajo_id) 
      ->orderBy('id', 'ASC');
    return $query->paginate($request->size);
  }  

  public function show(UbicacionDependenciaHistoriale $ubicacion_dependencia_historiale){
    $ubicacion_dependencia_historiales = UbicacionDependenciaHistoriale::select('*')->get();
    return Inertia::render('Escalafon/UbicacionDependenciaHistoriales/NuevoMostrar', compact('ubicacion_dependencia_historiale','ubicacion_dependencia_historiales'));
  }

  public function create()
  {
    $ubicacion_dependencia_historiale = null;
    $ubicacion_dependencia_historiales = UbicacionDependenciaHistoriale::select('*')->get();
    return Inertia::render('Escalafon/UbicacionDependenciaHistoriales/NuevoMostrar', compact('ubicacion_dependencia_historiale', 'ubicacion_dependencia_historiales'));
  }
  public function createForRol(RolInformacionDocumentoLegajo $rol_informacion_documento_legajo)
  {
    $dependencias = Dependencia::select('*')->get();
    $ubicaciones = Ubicacion::select('*')->get();
    return Inertia::render('Escalafon/UbicacionDependenciaHistoriales/NuevoMostrar', compact('rol_informacion_documento_legajo', 'dependencias', 'ubicaciones'));
  }

  public function store(Request $request)
  {

    $input = $request->validate([
      'dependencia_id' => 'required',
      'ubicacion_id' => 'required',
      'fecha_inicio' => 'required',
    ]);

    $ubicacion_dependencia_historiale = new UbicacionDependenciaHistoriale;
    $ubicacion_dependencia_historiale->dependencia_id = $request->dependencia_id;
    $ubicacion_dependencia_historiale->ubicacion_id = $request->ubicacion_id;
    $ubicacion_dependencia_historiale->fecha_inicio = $request->fecha_inicio;
    $ubicacion_dependencia_historiale->fecha_fin = $request->fecha_fin;
    $ubicacion_dependencia_historiale->estado = true;
    $ubicacion_dependencia_historiale->rol_informacion_documento_legajo_id = $request->rol_informacion_documento_legajo_id;

    if ($ubicacion_dependencia_historiale->save()) {
      $result = ['successMessage' => 'ubicacion creada con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo crear la  Ubicacion'];
    }

    $rol_informacion_documento_legajo = RolInformacionDocumentoLegajo::where('id', $request->rol_informacion_documento_legajo_id)->first();

    return redirect()->route('escalafon.rolinformaciondocumentolegajopersonashow', compact('rol_informacion_documento_legajo'))->with($result);
  }

  public function update(Request $request, UbicacionDependenciaHistoriale $ubicacion_dependencia_historiale)
  {
    $input = $request->validate([
      'dependencia_id' => 'required',
      'ubicacion_id' => 'required',
      'fecha_inicio' => 'required',
    ]);

    $ubicacion_dependencia_historiale = new UbicacionDependenciaHistoriale;
    $ubicacion_dependencia_historiale->dependencia_id = $request->dependencia_id;
    $ubicacion_dependencia_historiale->ubicacion_id = $request->ubicacion_id;
    $ubicacion_dependencia_historiale->fecha_inicio = $request->fecha_inicio;
    $ubicacion_dependencia_historiale->fecha_fin = $request->fecha_fin;
    $ubicacion_dependencia_historiale->estado = true;
    $ubicacion_dependencia_historiale->rol_informacion_documento_legajo_id = $request->rol_informacion_documento_legajo_id;

    dd($ubicacion_dependencia_historiale);
    if ($ubicacion_dependencia_historiale->update()) {
      $result = ['successMessage' => 'Actualizado con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo actualizar'];
    }

    return redirect()->route('escalafon.ubicacion_dependencia_historiales.index')->with($result);
  }

  public function destroy(Dependencia $dependencia){
    if ($dependencia->delete()) {
      $result = ['successMessage' => 'Dependencia eliminada con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo eliminar el Dependencia'];
    }

    $historial_usuario = new HistorialUsuarioController;
    $historial = new Request;
    $historial_t = array(
      "nombre_tabla" => "dependencias",
      "statement" => "destroy",
      "element" => $dependencia,
    );
    $historial_usuario->store(json_decode(json_encode($historial_t)));
    /*
    $historial_usuario = new HistorialUsuarioController;
    $historial = new Request;
    $historial_t = array(
      "nombre_tabla" => "rol_informacion_documento_legajos",
      "statement" => "insert",
      "element" => $rol_informacion_documento_legajo,
    );
    $historial_usuario->store(json_decode(json_encode($historial_t)));
    */
    return redirect()->back()->with($result);
  }

  public function restore($id) 
  {                   
    try {
      $dependencia = Dependencia::withTrashed()->findOrFail($id);
      $dependencia->restore();
      $result = ['successMessage' => 'Dependencia restaurada con éxito'];
      $historial_usuario = new HistorialUsuarioController;
      $historial = new Request;
      $historial_t = array(
        "nombre_tabla" => "dependencias",
        "statement" => "restore",
        "element" => $dependencia,
      );
      $historial_usuario->store(json_decode(json_encode($historial_t)));
    }
    catch(\Exception $e) {
      $result = ['errorMessage' => 'No se pudo restaurar el Dependencia'];           
    }        

    /*
    $historial_usuario = new HistorialUsuarioController;
    $historial = new Request;
    $historial_t = array(
      "nombre_tabla" => "rol_informacion_documento_legajos",
      "statement" => "insert",
      "element" => $rol_informacion_documento_legajo,
    );
    $historial_usuario->store(json_decode(json_encode($historial_t)));
    */
    return redirect()->back()->with($result);
  }

  public function get_dependencias() {
    return Dependencia::select('id as value', 'nombre as text')->get();
  }

  /**Request id */
  public function get_sub_dependencias(Request $request){
    return Dependencia::select('id as value', 'nombre as text')->where('parent_id', $request->id)->get();
  }
}