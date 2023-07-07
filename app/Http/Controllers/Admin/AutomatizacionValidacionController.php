<?php

namespace App\Http\Controllers\Admin;

use App\Models\InfoVacuna;
use App\Models\TempInfoVacuna;
use Illuminate\Http\Request;
use App\Models\Validacion;
use App\Models\InfoValidacion;
use App\Models\TipoVacuna;
use App\Models\TipoValidacione;
use App\Models\TipoValidacion;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;

class AutomatizacionValidacionController extends Controller
{

  public function index(Request $request)
  {
    $validaciones = Validacion::with("persona","estado_validacion")->select('*')->get();
    if(!$request->has('page')){
      return Inertia::render('Escalafon/AutomatizacionValidaciones/Listar', compact('validaciones'));
    }

    $query = Validacion::with("persona","estado_validacion")
      //->where('id', 'like', '%' . $request->filter . '%')
      //->orWhere('estado_validacion_id', $request->estado_validacion)
      ->orderBy('updated_at', 'DESC');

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

  public function show(Validacion $validacion){
    //$validaciones = Validacion::select('*')->get();
    $validacion->load('info_validaciones','persona');
    $tipo_validaciones = TipoValidacion::all();
    //$historial_usuario = new HistorialUsuarioController;
    //$historial = new Request;
    //$historial_t = array(
      //"nombre_tabla" => "dependencias",
      ////"statement" => "view",
      //"element" => $dependencia,
    //);
    //$historial_usuario->store(json_decode(json_encode($historial_t)));
    return Inertia::render('Escalafon/AutomatizacionValidaciones/Editar', compact('validacion', 'tipo_validaciones'));
  }

  public function create()
  {
    $dependencia = null;
    $dependencias = Dependencia::select('id', 'nombre')->get();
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
    return Inertia::render('Escalafon/Dependencias/NuevoMostrar', compact('dependencia', 'dependencias'));
  }

  public function store(Request $request)
  {

    $input = $request->validate([
      'nombre' => 'required',
      'acronimo' => 'required',
      'short' => 'required',
    ]);

    $dependencia = new Dependencia;
    $dependencia->nombre = $request->nombre;
    $dependencia->parent_id = $request->parent_id;
    $dependencia->acronimo = $request->acronimo;
    $dependencia->short = $request->short;

    if ($dependencia->save()) {
      $result = ['successMessage' => 'Dependencia creada con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo crear el Dependencia'];
    }
    $historial_usuario = new HistorialUsuarioController;
    $historial = new Request;
    $historial_t = array(
      "nombre_tabla" => "dependencias",
      "statement" => "insert",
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

    return redirect()->route('escalafon.dependencias.index')->with($result);
  }

  public function update(Validacion $validacion, Request $request)
  {
    dd($request);
    $info_validaciones_all = InfoValidacion::withTrashed()->select('*');
    $info_validaciones = InfoValidacion::where("validacion_id", $validacion->id)->get();
    $info_validaciones_trash = InfoValidacion::withTrashed()->where("validacion_id", $validacion->id)->get();
    $info_validaciones_a = $request->selected_tipo_validaciones;
    $info_validaciones_b = array_map(function($x){
      return $x['tipo_validacion_id'];
    }, $info_validaciones->toArray());
    $info_validaciones_c = array_map(function($x){
      return $x['tipo_validacion_id'];
    }, $info_validaciones_trash->toArray());

    $info_validaciones_d = array_diff($info_validaciones_a, $info_validaciones_c);
    foreach ($info_validaciones_d as $element) {
      $info_validacion = new InfoValidacion;
      $info_validacion->tipo_validacion_id = $element;
      $info_validacion->validacion_id = $validacion->id;
      $info_validacion->save();
    }
    $info_validaciones_e = array_diff($info_validaciones_c, $info_validaciones_a);
    foreach ($info_validaciones_e as $element) {
      $info_validacion = $info_validaciones_trash->where("tipo_validacion_id", $element)->first();
      if($info_validacion->delete()){
        $result = ['successMessage' => 'Info Validacion eliminada con éxito'];
      }
      else{
        $result = ['errorMessage' => 'No se pudo eliminar el Dependencia'];
      }
    }
    $info_validaciones_f = array_unique(array_merge($info_validaciones_b, $info_validaciones_d));
    $info_validaciones_g = array_diff($info_validaciones_a, $info_validaciones_f);
    foreach ($info_validaciones_g as $element) {
      try{
        $info_validacion = $info_validaciones_trash->where("tipo_validacion_id", $element)->first();
        $info_validacion->restore();
      }
      catch(\Exception $e){
        $result = ['errorMessage' => 'No se pudo restaurar el Dependencia'];
      }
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
    //return redirect()->route('escalafon.automatizacion_validaciones')->with($result);
    return redirect()->route('escalafon.automatizacion_validaciones');
  }


  public static function update_validacion(Validacion $validacion, Request $request)
  {
    $info_validaciones_all = InfoValidacion::withTrashed()->select('*');
    $info_validaciones = InfoValidacion::where("validacion_id", $validacion->id)->get();
    $info_validaciones_trash = InfoValidacion::withTrashed()->where("validacion_id", $validacion->id)->get();
    $info_validaciones_a = $request->selected_tipo_validaciones;
    $info_validaciones_b = array_map(function($x){
      return $x['tipo_validacion_id'];
    }, $info_validaciones->toArray());
    $info_validaciones_c = array_map(function($x){
      return $x['tipo_validacion_id'];
    }, $info_validaciones_trash->toArray());

    $info_validaciones_d = array_diff($info_validaciones_a, $info_validaciones_c);
    foreach ($info_validaciones_d as $element) {
      $info_validacion = new InfoValidacion;
      $info_validacion->tipo_validacion_id = $element;
      $info_validacion->validacion_id = $validacion->id;
      $info_validacion->save();
    }
    $info_validaciones_e = array_diff($info_validaciones_c, $info_validaciones_a);
    foreach ($info_validaciones_e as $element) {
      $info_validacion = $info_validaciones_trash->where("tipo_validacion_id", $element)->first();
      if($info_validacion->delete()){
        $result = ['successMessage' => 'Info Validacion eliminada con éxito'];
      }
      else{
        $result = ['errorMessage' => 'No se pudo eliminar el Dependencia'];
      }
    }
    $info_validaciones_f = array_unique(array_merge($info_validaciones_b, $info_validaciones_d));
    $info_validaciones_g = array_diff($info_validaciones_a, $info_validaciones_f);
    foreach ($info_validaciones_g as $element) {
      try{
        $info_validacion = $info_validaciones_trash->where("tipo_validacion_id", $element)->first();
        $info_validacion->restore();
      }
      catch(\Exception $e){
        $result = ['errorMessage' => 'No se pudo restaurar el Dependencia'];
      }
    }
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
