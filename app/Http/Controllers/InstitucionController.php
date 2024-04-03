<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Institucion;
use App\Models\TipoInstitucion;
use App\Models\Ubigeo;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class InstitucionController extends Controller
{
  public function buscarInstTipo()
  {
      $tipo_inst = Institucion::select('id as value', 'descripcion as text')->get();
      return $tipo_inst;
  }

  public function buscarInstTipoId($grado_id, $ubigeo_id)
  {
    // dd($ubigeo_id);
    $null = ($ubigeo_id == "null") ? null : $ubigeo_id;
    // dd($grado_id . $ubigeo_id);
    \Log::info("Aqui entre para las instituciones");
    $inst = Institucion::select('id as value', 'descripcion as text')
    // $inst = Institucion::select('instituciones.id as value', DB::raw("CONCAT(instituciones.descripcion, ' - ', ubigeos.description) as text"))
    // ->join('ubigeos', 'ubigeos.id', 'instituciones.ubigeo_id')
    
    ->when($grado_id == 1, function ($q) use ($grado_id) {
      return $q->where('tipo_institucion_id', '<=' ,3);
      })
      ->when($grado_id == 2, function ($q) use ($grado_id) {
      return $q->where('tipo_institucion_id', '<=' ,3);
      })
      ->when($grado_id == 3, function ($q) use ($grado_id) {
      return $q->where('tipo_institucion_id', '<=' ,3);
      })
      ->when($grado_id == 4, function ($q) use ($grado_id) {
      return $q->where('tipo_institucion_id', '<=' ,4);
      })
      ->when($grado_id == 5, function ($q) use ($grado_id) {
      return $q->where('tipo_institucion_id', '>' ,3);
      })
      ->when($grado_id == 6, function ($q) use ($grado_id) {
      return $q->where('tipo_institucion_id', '>' ,3);
      })
      ->when($grado_id == 7, function ($q) use ($grado_id) {
      return $q->where('tipo_institucion_id', '>' ,3);
      })
      ->when($grado_id >= 8, function ($q) use ($grado_id) {
      return $q->where('tipo_institucion_id', '>' ,3);
      })
      ->where('ubigeo_id', $null)
      ->get();

    // ->where('tipo_institucion_id', $id)->get();
    return $inst;
  }

  public function buscarInstUniInst()
  {
    $inst = Institucion::select('id as value', 'descripcion as text')
      // ->where('tipo_institucion_id',6)
      ->where('tipo_institucion_id','>=',6)
      ->get();
    return $inst;
  }

  public function index(Request $request)
  {
    $tipo_instituciones = TipoInstitucion::select('id', 'descripcion')->get();
    if(!$request->has('page')){
      return Inertia::render('Escalafon/Instituciones/Listar',  compact('tipo_instituciones'));
    }

    $query = Institucion::where('tipo_institucion_id', 'like', '%' . $request->filter . '%')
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

  public function show(Institucion $institucione){
    $tipo_instituciones = TipoInstitucion::select('id', 'descripcion')->get();
    $historial_usuario = new HistorialUsuarioController;
    $historial = new Request;
    $historial_t = array(
      "nombre_tabla" => "instituciones",
      "statement" => "view",
      "element" => $institucione,
    );
    $historial_usuario->store(json_decode(json_encode($historial_t)));
    $ubigeos = Ubigeo::select('id', 'pais', 'dpto', 'prov', 'dist', 'description', 'flag_upda', 'ubigeo', 'parent_id' )->get();
    //dd($ubigeos);
    return Inertia::render('Escalafon/Instituciones/NuevoMostrar', compact(
      'institucione',
      'tipo_instituciones',
      'ubigeos',
    ));
  }

  public function create()
  {
    $institucione = null;
    $tipo_instituciones = TipoInstitucion::select('id', 'descripcion')->get();
    $ubigeos = Ubigeo::select('id', 'pais', 'dpto', 'prov', 'dist', 'description', 'flag_upda', 'ubigeo', 'parent_id' )->get();
    return Inertia::render('Escalafon/Instituciones/NuevoMostrar', compact(
      'institucione',
      'tipo_instituciones',
      'ubigeos',
    ));
  }

  public function store(Request $request)
  {
    $input = $request->validate([
      'descripcion' => 'required',
      'tipo_institucion_id' => 'required',
      'ubigeo_id' => 'required',
    ]);

    $institucione = new Institucion;
    $institucione->descripcion = $request->descripcion;
    $institucione->tipo_institucion_id = $request->tipo_institucion_id;
    $institucione->ubigeo_id = $request->ubigeo_id;

    if ($institucione->save()) {
      $result = ['successMessage' => 'Institución creada con éxito'];
    $historial_usuario = new HistorialUsuarioController;
    $historial = new Request;
    $historial_t = array(
      "nombre_tabla" => "instituciones",
      "statement" => "insert",
      "element" => $institucione,
    );
    $historial_usuario->store(json_decode(json_encode($historial_t)));
    } else {
      $result = ['errorMessage' => 'No se pudo crear la Institución'];
    }

    return redirect()->route('escalafon.instituciones.index')->with($result);
  }

  public function update(Request $request, Institucion $institucione)
  {
    $input = $request->validate([
      'descripcion' => 'required',
      'tipo_institucion_id' => 'required',
      'ubigeo_id' => 'required',
    ]);

    $institucione->descripcion = $request->descripcion;
    $institucione->tipo_institucion_id = $request->tipo_institucion_id;
    $institucione->ubigeo_id = $request->ubigeo_id;

    if ($institucione->update()) {
      $result = ['successMessage' => 'Actualizado con éxito'];
    $historial_usuario = new HistorialUsuarioController;
    $historial = new Request;
    $historial_t = array(
      "nombre_tabla" => "instituciones",
      "statement" => "update",
      "element" => $institucione,
    );
    $historial_usuario->store(json_decode(json_encode($historial_t)));
    } else {
      $result = ['errorMessage' => 'No se pudo actualizar'];
    }

    return redirect()->route('escalafon.instituciones.index')->with($result);
  }

  public function destroy(Institucion $institucione){
    if ($institucione->delete()) {
      $result = ['successMessage' => 'Institución eliminada con éxito'];
    $historial_usuario = new HistorialUsuarioController;
    $historial = new Request;
    $historial_t = array(
      "nombre_tabla" => "instituciones",
      "statement" => "destroy",
      "element" => $institucione,
    );
    $historial_usuario->store(json_decode(json_encode($historial_t)));
    } else {
      $result = ['errorMessage' => 'No se pudo eliminar el Institución'];
    }

    return redirect()->back()->with($result);
  }

  public function restore($id)
  {
    try {
      $institucione = Institucion::withTrashed()->findOrFail($id);
      $institucione->restore();
      $result = ['successMessage' => 'Institución restaurada con éxito'];
    $historial_usuario = new HistorialUsuarioController;
    $historial = new Request;
    $historial_t = array(
      "nombre_tabla" => "instituciones",
      "statement" => "restore",
      "element" => $institucione,
    );
    $historial_usuario->store(json_decode(json_encode($historial_t)));
    }
    catch(\Exception $e) {
      $result = ['errorMessage' => 'No se pudo restaurar el Institución'];
      \Log::warning('InstitucionController@restore, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());
    }

    return redirect()->back()->with($result);
  }
}
