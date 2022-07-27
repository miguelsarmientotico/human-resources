<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ubicacion;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class UbicacionController extends Controller
{
  public function index(Request $request)
  {
    if(!$request->has('page')){
      return Inertia::render('Escalafon/Ubicaciones/Listar');
    }

    $query = Ubicacion::where('id', 'like', '%' . $request->filter . '%')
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

  public function show(Ubicacion $ubicacione){
    $ubicaciones = Ubicacion::select('*')
      ->orderBy('nombre', 'ASC')
      ->get();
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
    return Inertia::render('Escalafon/Ubicaciones/NuevoMostrar', compact('ubicacione', 'ubicaciones'));
  }

  public function create()
  {
    $ubicacione = null;
    $ubicaciones = Ubicacion::select('*')
      ->orderBy('nombre', 'ASC')
      ->get();
    return Inertia::render('Escalafon/Ubicaciones/NuevoMostrar', compact('ubicacione', 'ubicaciones'));
  }

  public function store(Request $request)
  {
    //dd($request);
    $input = $request->validate([
      'nombre' => 'required',
      'descripcion' => 'required',
    ]);
    //$Ubicaciones = Ubicacion::select('*' )->get();
    $ubicacione = new Ubicacion;
    $ubicacione->nombre = $request->nombre;
    $ubicacione->descripcion = $request->descripcion;
    $ubicacione->parent_id = $request->parent_id;

    if ($ubicacione->save()) {
      $result = ['successMessage' => 'Ubigeo creado con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo crear el Ubigeo'];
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
    return redirect()->route('escalafon.ubicaciones.index')->with($result);
  }

  public function update(Request $request, Ubicacion $ubicacione)
  {
    $input = $request->validate([
      'nombre' => 'required',
      'descripcion' => 'required',
    ]);

    $ubicacione->nombre = $request->nombre;
    $ubicacione->descripcion = $request->descripcion;
    $ubicacione->parent_id = $request->parent_id;

    if ($ubicacione->update()) {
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
    return redirect()->route('escalafon.ubicaciones.index')->with($result);
  }

  public function destroy(Ubigeo $ubigeo){
    if ($ubigeo->delete()) {
      $result = ['successMessage' => 'Area eliminada con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo eliminar el Area'];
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
      $ubigeo = Ubigeo::withTrashed()->findOrFail($id);
      $ubigeo->restore();
      $result = ['successMessage' => 'Ubigeo restaurada con éxito'];
    }
    catch(\Exception $e) {
      $result = ['errorMessage' => 'No se pudo restaurar el Ubigeo'];
      \Log::warning('UbigeoController@restore, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());           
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

  public function getPaises()
    {
      $ubigeos = Ubigeo::select('id', 'description as value', 'description as text')->where('dpto', '00')->where('prov', '00')->where('dist', '00')->get();
      return $ubigeos;
    }

    public function getDepartamentos()
    {
      $ubigeos = Ubigeo::select('id as value', DB::raw("CONCAT(description, ' - ', dpto) AS text"))->where('parent_id', 1)->get();
      return $ubigeos;
    }

    public function getProvincias($dpto)
    {
      $ubigeos = Ubigeo::select('id as value', DB::raw("CONCAT(description, ' - ', prov) AS text"))->where('parent_id', $dpto)->get();
      return $ubigeos;
    }

    public function getDistritos($prov)
    {
      $ubigeos = Ubigeo::select('id as value', DB::raw("CONCAT(description, ' - ', dist) AS text"))->where('parent_id', $prov)->get();
      return $ubigeos;
    }
}
