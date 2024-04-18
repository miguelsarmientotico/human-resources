<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\EstadoValidacione;
use App\Models\InfoValidacion;
use App\Models\Validacion;
use App\Models\ValidacionObservacion;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class EstadoValidacioneController extends Controller
{
  public function index(Request $request)
  {
    if (!$request->has('page')) {
      return Inertia::render('Escalafon/EstadoValidaciones/Listar');
    }

    $query = EstadoValidacione::where('nombre', 'like', '%' . $request->filter . '%')
      ->orderBy('id', 'ASC');

    $sortby = $request->sortby;

    if ($sortby && !empty($sortby)) {
      $sortdirection = $request->sortdesc == "true" ? 'desc' : 'asc';
      $query = $query->orderBy($sortby, $sortdirection);
    } else {
      $query = $query->withTrashed();
    }

    return $query->paginate($request->size);
  }

  public function show(EstadoValidacione $estado_validacione)
  {
    $historial_usuario = new HistorialUsuarioController;
    $historial = new Request;
    $historial_t = array(
      "nombre_tabla" => "estado_validaciones",
      "statement" => "view",
      "element" => $estado_validacione,
    );
    $historial_usuario->store(json_decode(json_encode($historial_t)));
    return Inertia::render('Escalafon/EstadoValidaciones/NuevoMostrar', compact('estado_validacione'));
  }

  public function create()
  {
    $estado_validacione = null;
    return Inertia::render('Escalafon/EstadoValidaciones/NuevoMostrar', compact('estado_validacione'));
  }

  public function store(Request $request)
  {

    $input = $request->validate([
      'nombre' => 'required',
      'acronimo' => 'required',
      'short' => 'required',
    ]);

    $estado_validacione = new EstadoValidacione;
    $estado_validacione->nombre = $request->nombre;
    $estado_validacione->parent_id = $request->parent_id;
    $estado_validacione->acronimo = $request->acronimo;
    $estado_validacione->short = $request->short;

    if ($estado_validacione->save()) {
      $result = ['successMessage' => 'EstadoValidacione creada con éxito'];
      $historial_usuario = new HistorialUsuarioController;
      $historial = new Request;
      $historial_t = array(
        "nombre_tabla" => "estado_validaciones",
        "statement" => "insert",
        "element" => $estado_validacione,
      );
      $historial_usuario->store(json_decode(json_encode($historial_t)));
    } else {
      $result = ['errorMessage' => 'No se pudo crear el EstadoValidacione'];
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
    return redirect()->route('escalafon.estado_validaciones.index')->with($result);
  }

  public function update(Request $request, EstadoValidacione $estado_validacione)
  {
    $input = $request->validate([
      'nombre' => 'required',
      'acronimo' => 'required',
      'short' => 'required',
    ]);

    $estado_validacione->nombre = $request->nombre;
    $estado_validacione->parent_id = $request->parent_id;
    $estado_validacione->acronimo = $request->acronimo;
    $estado_validacione->short = $request->short;

    if ($estado_validacione->update()) {
      $result = ['successMessage' => 'Actualizado con éxito'];
      $historial_usuario = new HistorialUsuarioController;
      $historial = new Request;
      $historial_t = array(
        "nombre_tabla" => "estado_validaciones",
        "statement" => "update",
        "element" => $estado_validacione,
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
    return redirect()->route('escalafon.estado_validaciones.index')->with($result);
  }

  public function destroy(EstadoValidacione $estado_validacione)
  {
    if ($estado_validacione->delete()) {
      $result = ['successMessage' => 'EstadoValidacione eliminada con éxito'];
      $historial_usuario = new HistorialUsuarioController;
      $historial = new Request;
      $historial_t = array(
        "nombre_tabla" => "estado_validaciones",
        "statement" => "destroy",
        "element" => $estado_validacione,
      );
      $historial_usuario->store(json_decode(json_encode($historial_t)));
    } else {
      $result = ['errorMessage' => 'No se pudo eliminar el EstadoValidacione'];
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
      $estado_validacione = EstadoValidacione::withTrashed()->findOrFail($id);
      $estado_validacione->restore();
      $result = ['successMessage' => 'EstadoValidacione restaurada con éxito'];
      $historial_usuario = new HistorialUsuarioController;
      $historial = new Request;
      $historial_t = array(
        "nombre_tabla" => "estado_validaciones",
        "statement" => "restore",
        "element" => $estado_validacione,
      );
      $historial_usuario->store(json_decode(json_encode($historial_t)));
    } catch (\Exception $e) {
      $result = ['errorMessage' => 'No se pudo restaurar el EstadoValidacione'];
      \Log::warning('EstadoValidacione@restore, Detalle: "' . $e->getMessage() . '" on file ' . $e->getFile() . ':' . $e->getLine());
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

  public static function cambiarEstado($validacion_id, $tipo_estado)
  {
    $estado_validacion = null;
    try {
      $estado_validacion = EstadoValidacione::create([
        "validacion_id" => $validacion_id,
        "tipo_estado" => $tipo_estado,
        "user_atencion_id" => auth()->user()->id,
      ]);
    } catch (\Throwable $th) {
      Log::error($th);
      return response()->json(['mensaje' => 'Error en el cambio de estados'], 400);
    }
    try {
      if ($tipo_estado === 'OBSERVADO') {
        $info_validaciones = InfoValidacion::where('validacion_id', $validacion_id)->where('estado_id', 2)->with('tipo_validacion')->get();
        foreach ($info_validaciones as $info_validacion) {
          ValidacionObservacion::create([
            'tab_name' => $info_validacion->tipo_validacion->descripcion,
            'descripcion' => $info_validacion->observacion,
            'estado_validacion_id' => $estado_validacion->id,
          ]);
        }
      }
    } catch (\Throwable $th) {
      Log::error($th);
      return response()->json(['mensaje' => 'Error en el cambio de estados'], 400);
    }

    try {
      if ($tipo_estado === 'OBSERVADO') {
        $info_validaciones = InfoValidacion::where('validacion_id', $validacion_id)->whereIn('estado_id', [null, 2])->with('tipo_validacion')->get();
        foreach ($info_validaciones as $info_validacion) {
          ValidacionObservacion::create([
            'tab_name' => $info_validacion->tipo_validacion->nombre,
            'descripcion' => !$info_validacion->observacion ? 'Complete los datos faltantes' : $info_validacion->observacion,
            'estado_validacion_id' => $estado_validacion->id,
          ]);
        }
      }
    } catch (\Throwable $th) {
      Log::error('error en la validacion Observaciones', $th);
      return response()->json(['mensaje' => 'Error en el registro de observaciones'], 400);
    }
    return response()->json(['mensaje' => 'Solicitud procesada correctamente'], 200);
  }
}
