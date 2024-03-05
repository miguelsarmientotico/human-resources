<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ubigeo;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class UbigeoController extends Controller
{
  public function index(Request $request)
  {
    if(!$request->has('page')){
      return Inertia::render('Escalafon/Ubigeos/Listar');
    }

    $query = Ubigeo::where('id', 'like', '%' . $request->filter . '%')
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

  public function show(Ubigeo $ubigeo){
    $ubigeos = Ubigeo::select('id', 'pais', 'dpto', 'prov', 'dist', 'description', 'flag_upda', 'ubigeo', 'parent_id' )
      ->orderBy('description', 'ASC')
      ->get();
    $historial_usuario = new HistorialUsuarioController;
    $historial = new Request;
    $historial_t = array(
      "nombre_tabla" => "ubigeos",
      "statement" => "view",
      "element" => $ubigeo,
    );
    $historial_usuario->store(json_decode(json_encode($historial_t)));
    return Inertia::render('Escalafon/Ubigeos/NuevoMostrar', compact('ubigeo', 'ubigeos'));
  }

  public function create()
  {
    $ubigeo = null;
    $ubigeos = Ubigeo::select('id', 'pais', 'dpto', 'prov', 'dist', 'description', 'flag_upda', 'ubigeo', 'parent_id' )
      ->orderBy('description', 'ASC')
      ->get();
    return Inertia::render('Escalafon/Ubigeos/NuevoMostrar', compact('ubigeo', 'ubigeos'));
  }

  public function store(Request $request)
  {
    $input = $request->validate([
      'pais' => 'required',
      'dpto' => 'required',
      'prov' => 'required',
      'dist' => 'required',
      'description' => 'required',
      'flag_upda' => 'required',
      'ubigeo' => 'required',
    ]);
    $ubigeos = Ubigeo::select('id', 'pais', 'dpto', 'prov', 'dist', 'description', 'flag_upda', 'ubigeo', 'parent_id' )->get();
    $ubigeo = new Ubigeo;
    $ubigeo->id = (count($ubigeos)+2);
    $ubigeo->pais = $request->pais;
    $ubigeo->dpto = $request->dpto;
    $ubigeo->prov = $request->prov;
    $ubigeo->dist = $request->dist;
    $ubigeo->description = $request->description;
    $ubigeo->flag_upda = $request->flag_upda;
    $ubigeo->ubigeo = $request->ubigeo;
    $ubigeo->parent_id = $request->parent_id;

    if ($ubigeo->save()) {
      $result = ['successMessage' => 'Ubigeo creado con éxito'];
    $historial_usuario = new HistorialUsuarioController;
    $historial = new Request;
    $historial_t = array(
      "nombre_tabla" => "ubigeos",
      "statement" => "insert",
      "element" => $ubigeo,
    );
    $historial_usuario->store(json_decode(json_encode($historial_t)));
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
    return redirect()->route('escalafon.ubigeos.index')->with($result);
  }

  public function update(Request $request, Ubigeo $ubigeo)
  {
    $input = $request->validate([
      'pais' => 'required',
      'dpto' => 'required',
      'prov' => 'required',
      'dist' => 'required',
      'description' => 'required',
      'flag_upda' => 'required',
      'ubigeo' => 'required',
      'parent_id' => 'required',
    ]);

    $ubigeo->pais = $request->pais;
    $ubigeo->dpto = $request->dpto;
    $ubigeo->prov = $request->prov;
    $ubigeo->dist = $request->dist;
    $ubigeo->description = $request->description;
    $ubigeo->flag_upda = $request->flag_upda;
    $ubigeo->ubigeo = $request->ubigeo;
    $ubigeo->parent_id = $request->parent_id;

    if ($ubigeo->update()) {
      $result = ['successMessage' => 'Actualizado con éxito'];
    $historial_usuario = new HistorialUsuarioController;
    $historial = new Request;
    $historial_t = array(
      "nombre_tabla" => "ubigeos",
      "statement" => "update",
      "element" => $ubigeo,
    );
    $historial_usuario->store(json_decode(json_encode($historial_t)));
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
    return redirect()->route('escalafon.ubigeos.index')->with($result);
  }

  public function destroy(Ubigeo $ubigeo){
    if ($ubigeo->delete()) {
      $result = ['successMessage' => 'Area eliminada con éxito'];
    $historial_usuario = new HistorialUsuarioController;
    $historial = new Request;
    $historial_t = array(
      "nombre_tabla" => "ubigeos",
      "statement" => "destroy",
      "element" => $ubigeo,
    );
    $historial_usuario->store(json_decode(json_encode($historial_t)));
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
    $historial_usuario = new HistorialUsuarioController;
    $historial = new Request;
    $historial_t = array(
      "nombre_tabla" => "ubigeos",
      "statement" => "restore",
      "element" => $ubigeo,
    );
    $historial_usuario->store(json_decode(json_encode($historial_t)));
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
  public function getPaisesP()
    {
      $ubigeos = Ubigeo::select('id', 'ubigeo as value', 'description as text')->where('dpto', '00')->where('prov', '00')->where('dist', '00')->get();
      return $ubigeos;
    }

    public function getDepartamentos()
    {
      $ubigeos = Ubigeo::select('id as value', DB::raw("CONCAT(description, ' - ', dpto) AS text"))->where('parent_id', 1)->orderBy('description', 'ASC')->get();
      return $ubigeos;
    }

    public function getProvincias($dpto)
    {
      $ubigeos = Ubigeo::select('id as value', DB::raw("CONCAT(description, ' - ', prov) AS text"))->where('parent_id', $dpto)->orderBy('description', 'ASC')->get();
      return $ubigeos;
    }
    public function getDistritos($prov)
    {
      $ubigeos = Ubigeo::select('id as value', DB::raw("CONCAT(description, ' - ', dist) AS text"))->where('parent_id', $prov)->orderBy('description', 'ASC')->get();
      return $ubigeos;
    }
}
