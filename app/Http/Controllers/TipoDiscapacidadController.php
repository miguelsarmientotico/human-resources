<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TipoDiscapacidad;
use App\Models\InfoDiscapacidad;
use App\Models\TempInfoDiscapacidad;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;

class TipoDiscapacidadController extends Controller
{
  public function buscarDiscTipo(Request $request)
  {
      $newData = $request->all();
      
      $form = json_decode($newData['discapacidadForm']);
      // \Log::info("seleccion discapacidad ".$form->tipo_discapacidad_id);
      // \Log::info("id  persona ".$form->persona_id);

      $discapacidad_seleccionado = InfoDiscapacidad::select('tipo_discapacidades.id  as value')
      ->join("tipo_discapacidades","tipo_discapacidades.id","info_discapacidades.tipo_discapacidad_id")
      ->where("persona_id","=",$form->persona_id)
      ->where("tipo_discapacidades.id","!=",$form->tipo_discapacidad_id)
      ->get();
      $tipo_disc = TipoDiscapacidad::select('id as value', 'descripcion as text')
      ->whereNotIn('id',$discapacidad_seleccionado)->get();
      
      return $tipo_disc;
  }
  public function buscarDiscTipoTemp(Request $request)
  {
      $newData = $request->all();
      
      $form = json_decode($newData['discapacidadForm']);
      // \Log::info("seleccion discapacidad  temp".$form->tipo_discapacidad_id);
      // \Log::info("id  persona temp ".$form->persona_id);

      $discapacidad_seleccionado_temp = TempInfoDiscapacidad::select('tipo_discapacidad_id as value')
      // ->join("tipo_discapacidades","tipo_discapacidades.id","temp_info_discapacidades.tipo_discapacidad_id")
      ->where('temp_info_discapacidades.temp_persona_id',"=",$form->persona_id)
      ->where('tipo_discapacidad_id',"!=",$form->tipo_discapacidad_id)
      ->get();

      $tipo_disc = TipoDiscapacidad::select('id as value', 'descripcion as text')
      ->whereNotIn('id',$discapacidad_seleccionado_temp)->OrderBy('descripcion','ASC')->get();

      // \Log::info("discapacidad_seleccionado_temp :".$discapacidad_seleccionado_temp );
      // \Log::info("tipo discapacidad :".$tipo_disc);

      
      return $tipo_disc;
  }
    //
  public function index(Request $request)
  {
    if(!$request->has('page')){
      return Inertia::render('Escalafon/TipoDiscapacidades/Listar');
    }

    $query = TipoDiscapacidad::where('descripcion', 'like', '%' . $request->filter . '%')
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

  public function show(TipoDiscapacidad $tipo_discapacidade){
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
    return Inertia::render('Escalafon/TipoDiscapacidades/NuevoMostrar', compact('tipo_discapacidade'));
  }

  public function create()
  {
    $tipo_discapacidade = null;
    return Inertia::render('Escalafon/TipoDiscapacidades/NuevoMostrar', compact('tipo_discapacidade'));
  }

  public function store(Request $request)
  {
    $input = $request->validate([
      'descripcion' => 'required',
    ]);

    $tipo_discapacidade = new TipoDiscapacidad;
    $tipo_discapacidade->descripcion = $request->descripcion;

    if ($tipo_discapacidade->save()) {
      $result = ['successMessage' => 'Tipo de Discapacidad creado con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo crear el Tipo de Discapacidad'];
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

    return redirect()->route('escalafon.tipo_discapacidades.index')->with($result);
  }

  public function update(Request $request, TipoDiscapacidad $tipo_discapacidade)
  {
    $input = $request->validate([
      'descripcion' => 'required',
    ]);

    $tipo_discapacidade->descripcion = $request->descripcion;

    if ($tipo_discapacidade->update()) {
      $result = ['successMessage' => 'Actualizado con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo actualizar'];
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

    return redirect()->route('escalafon.tipo_discapacidades.index')->with($result);
  }

  public function destroy(TipoDiscapacidad $tipo_discapacidade){
    if ($tipo_discapacidade->delete()) {
      $result = ['successMessage' => 'Tipo de Discapacidad eliminado con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo eliminar el Tipo de Discapacidad'];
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

  public function restore($id) 
  {                   
    try {
      $tipo_discapacidade = TipoDiscapacidad::withTrashed()->findOrFail($id);
      $tipo_discapacidade->restore();
      $result = ['successMessage' => 'Tipo de Discapacidad restaurado con éxito'];
    }
    catch(\Exception $e) {
      $result = ['errorMessage' => 'No se pudo restaurar el area'];
      \Log::warning('TipoDiscapacidadController@restore, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());           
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
}
