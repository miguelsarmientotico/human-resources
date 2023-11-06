<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TipoTrabajador;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;
use App\Http\Requests\StoreTipoTrabajadorRequest;
use App\Services\TipoTrabajadorService;

class TipoTrabajadorController extends Controller
{
    public TipoTrabajadorService $tipoTrabajadorService;
    public function __construct(
        TipoTrabajadorService $tipoTrabajadorService
    ){
      $this->tipoTrabajadorService = $tipoTrabajadorService;
    }

  public function index(Request $request)
  {
    if(!$request->has('page')){
      return Inertia::render('Escalafon/TipoTrabajadores/Listar');
    }

    $query = TipoTrabajador::where('nombre', 'like', '%' . $request->filter . '%')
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

  public function show(TipoTrabajador $tipo_trabajadore){
    $historial_usuario = new HistorialUsuarioController;
    $historial = new Request;
    $historial_t = array(
      "nombre_tabla" => "tipo_trabajadores",
      "statement" => "view",
      "element" => $tipo_trabajadore,
    );
    $historial_usuario->store(json_decode(json_encode($historial_t)));
    return Inertia::render('Escalafon/TipoTrabajadores/NuevoMostrar', compact('tipo_trabajadore'));
  }

  public function create()
  {
    $tipo_trabajadore = null;
    return Inertia::render('Escalafon/TipoTrabajadores/NuevoMostrar', compact('tipo_trabajadore'));
  }

  public function store(StoreTipoTrabajadorRequest $request)
  {
      $tipoTrabajador = $this->tipoTrabajadorService->create($request->tipoTrabajador);

      dd($tipoTrabajador);
    if ($tipo_trabajadore->save()) {
      $result = ['successMessage' => 'Tipo de Trabajador creado con éxito'];
    $historial_usuario = new HistorialUsuarioController;
    $historial = new Request;
    $historial_t = array(
      "nombre_tabla" => "tipo_trabajadores",
      "statement" => "insert",
      "element" => $tipo_trabajadore,
    );
    $historial_usuario->store(json_decode(json_encode($historial_t)));
    } else {
      $result = ['errorMessage' => 'No se pudo crear el Tipo de Periodo'];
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
    return redirect()->route('escalafon.tipo_trabajadores.index')->with($result);
  }

  public function update(Request $request, TipoTrabajador $tipo_trabajadore)
  {
    $input = $request->validate([
      'nombre' => 'required',
      'descripcion' => 'required',
    ]);

    $tipo_trabajadore->nombre = $request->nombre;
    $tipo_trabajadore->descripcion = $request->descripcion;

    if ($tipo_trabajadore->update()) {
      $result = ['successMessage' => 'Actualizado con éxito'];
    $historial_usuario = new HistorialUsuarioController;
    $historial = new Request;
    $historial_t = array(
      "nombre_tabla" => "tipo_trabajadores",
      "statement" => "update",
      "element" => $tipo_trabajadore,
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
    return redirect()->route('escalafon.tipo_trabajadores.index')->with($result);
  }

  public function destroy(TipoTrabajador $tipo_trabajadore){
    if ($tipo_trabajadore->delete()) {
      $result = ['successMessage' => 'Tipo de Periodo eliminado con éxito'];
    $historial_usuario = new HistorialUsuarioController;
    $historial = new Request;
    $historial_t = array(
      "nombre_tabla" => "tipo_trabajadores",
      "statement" => "destroy",
      "element" => $tipo_trabajadore,
    );
    $historial_usuario->store(json_decode(json_encode($historial_t)));
    } else {
      $result = ['errorMessage' => 'No se pudo eliminar el Tipo de Periodo'];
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
      $tipo_trabajadore = TipoTrabajador::withTrashed()->findOrFail($id);
      $tipo_trabajadore->restore();
      $result = ['successMessage' => 'Tipo de Periodo restaurado con éxito'];
    $historial_usuario = new HistorialUsuarioController;
    $historial = new Request;
    $historial_t = array(
      "nombre_tabla" => "tipo_trabajadores",
      "statement" => "restore",
      "element" => $tipo_trabajadore,
    );
    $historial_usuario->store(json_decode(json_encode($historial_t)));
    }
    catch(\Exception $e) {
      $result = ['errorMessage' => 'No se pudo restaurar el Tipo de Periodo'];
      \Log::warning('TipoTrabajadorController@restore, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());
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
