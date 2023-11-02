<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\Historial;
use App\Models\DocumentoLegajo;
use App\Models\Vacaciones;
use App\Models\DocumentoIdentidad;
use App\Models\TipoPeriodo;
use App\Models\TipoDocumentoLegajo;
use App\Models\Persona;
use App\Models\RolInformacionDocumentoLegajo;
use App\Models\InformacionRol;
use App\Models\Archivo;
use App\Exports\HistorialesExport;
use Inertia\Inertia;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;

class HistorialController extends Controller
{
  public function index(Request $request)
  {
    if (!$request->has('page')) {
      return Inertia::render('Escalafon/Historiales/Listar');
    }
    $informacion_role = InformacionRol::where('id', $request->informacion_rol)->first();
    $informacion_role = InformacionRol::where('rol_informacion_documento_legajo_id', $informacion_role->rol_informacion_documento_legajo_id)
    ->where('estado', true)
    ->first();
    $query = Historial::where('informacion_rol_id', $informacion_role->id)
      ->with('documento_legajo.archivo')
      ->orderBy('id', 'ASC')
      //->whereDate('fecha_inicio','<', $request->fecha_inicio)
      //->where(Carbon::parse('fecha_inicio')->gte(Carbon::parse($request->fecha_fin)))
      //->get()
      //->append( 'day_count' )
      ;

    if ($request->fecha_inicio){
      $query = $query->whereDate('fecha_inicio','>=', $request->fecha_inicio);
    }
    if ($request->fecha_fin){
      $query = $query->whereDate('fecha_fin','<=', $request->fecha_fin);
    }
    if ($request->tipo_eventos){
      $array_tipo_eventos = explode(",", $request->tipo_eventos);
      $array_tipo_eventos = array_map(function($tipo){
        return (int)$tipo;
      }, $array_tipo_eventos);

      $query = $query->whereIn('tipo_periodo_id', $array_tipo_eventos);
    }
    $sortby = $request->sortby;

    if ($sortby && !empty($sortby)) {
      $sortdirection = $request->sortdesc == "true" ? 'desc' : 'asc';
      $query = $query->orderBy($sortby, $sortdirection);
    } else {
      $query = $query->withTrashed();
    }
    return $query->with('tipo_periodo')->paginate($request->size)->append('day_count');
  }

  public function show(Historial $historial)
  {
    $tipo_periodos = TipoPeriodo::select('id', 'descripcion')->get();
    $historial_usuario = new HistorialUsuarioController;
    $historial = new Request;
    $historial_t = array(
      "nombre_tabla" => "historiales",
      "statement" => "view",
      "element" => $historial,
    );
    $historial_usuario->store(json_decode(json_encode($historial_t)));
    return Inertia::render('Escalafon/Historiales/NuevoMostrar', compact('historial', 'tipo_periodos'));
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
    $tipo_periodo = TipoPeriodo::find($request->tipo_periodo_id);
    $tipo_documento_legajo = TipoDocumentoLegajo::find($request->tipo_documento_legajo_id);

    $informacion_role->load('rol_informacion_documento_legajo.persona');

    $persona = $informacion_role->rol_informacion_documento_legajo->persona;

    $input = $request->validate([
      'tipo_periodo_id' => 'required',
      'fecha_inicio' => 'required',
      'fecha_fin' => 'required',
      'informacion_rol_id' => 'required',
    ]);

    try {
      DB::beginTransaction();
      Log::info($request);
      $historial = new Historial;
      $historial->tipo_periodo_id = $request->tipo_periodo_id;
      $historial->fecha_inicio = $request->fecha_inicio;
      $historial->fecha_fin = $request->fecha_fin;
      $historial->informacion_rol_id = $request->informacion_rol_id;
      //$historial->documento_legajo_id = strval(2);
      //$historial->documento_legajo_id = strval($documento_legajo->id);
      $archivo_controller = new ArchivoController;
      $name = $archivo_controller->getNombreArchivo($tipo_documento_legajo->nombre, $tipo_periodo->descripcion, $persona->id);
      $archivo_t = new Request();
      $archivo_t = array(
        "nombre" => $name,
        "extension" => "pdf",
        "mime" => "application/pdf",
        "estado" => "f",
        "path" => $persona->path.'/'.$name,
      );
      //$archivo_t = array(
        //"nombre" => $name,
        //"extension" => "pdf",
        //"mime" => "application/pdf",
        //"estado" => "f",
        //"path" => $persona->path.'/'.$name,
      //);
      //$archivo = $archivo_controller->store(json_decode(json_encode($archivo_t)));
      $archivo = $archivo_controller->store(json_decode(json_encode($archivo_t)));
      $file = $request->file('file');
      $file->move(\Storage::path($persona->path), $name);

      $documento_legajo_controller = new DocumentoLegajoController;
      $documento_legajo_t = array(
        "archivo_id" => $archivo->id,
        "tipo_documento_legajo_id" => $tipo_documento_legajo->id,
        "rol_informacion_documento_legajo_id" => $informacion_role->rol_informacion_documento_legajo_id,
      );
      $documento_legajo = $documento_legajo_controller->store(json_decode(json_encode($documento_legajo_t)));
      $historial->documento_legajo_id = $documento_legajo->id;

      if ($historial->save()) {
        $historial_usuario = new HistorialUsuarioController;
        $historial_t = array(
          "nombre_tabla" => "historiales",
          "statement" => "insert",
          "element" => $historial,
        );
        $historial_usuario->store(json_decode(json_encode($historial_t)));
      }

      if($historial->tipo_periodo->descripcion == 'LICENCIA'){
        $contrato = InformacionRol::find($request->informacion_rol_id)->rol_informacion_documento_legajo;
        $diferencia = $contrato->meses_trabajados - $request->dias_evento;
        if($diferencia < 0){
          $vacaciones = Vacaciones::where('fecha_inicio', '>', $request->fecha_inicio)->latest()->first();
          if($vacaciones){
            foreach ($vacaciones->previas as $key => $previa) {
              $previa->delete();
            }
            $vacaciones->delete();
          }
          $contrato->meses_trabajados = 365 + $diferencia;
        }else{
          $contrato->meses_trabajados -= $request->dias_evento;
        }
        $contrato->update();
      }

      DB::commit();
      $result = ['successMessage' => 'Evento creado con éxito'];
    } catch (\Exception $e) {
      DB::rollBack();
      $result = ['errorMessage' => 'No se pudo crear el Evento'];
      Log::error('HistorialController@store, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());
    }

    $informacion_role = InformacionRol::select('*')
      ->where('id', $historial->informacion_rol_id)
      ->first();

    $rol_informacion_documento_legajo = RolInformacionDocumentoLegajo::select('*')
      ->where('id', $informacion_role->rol_informacion_documento_legajo_id)
      ->first();

    return redirect()->route('escalafon.puestos_laborales.detalle_rol', $rol_informacion_documento_legajo)->with($result);
    //return redirect()->route('escalafon.rolinformaciondocumentolegajopersonashow', compact('rol_informacion_documento_legajo'))->with($result);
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
      $historial_usuario = new HistorialUsuarioController;
      $historial = new Request;
      $historial_t = array(
        "nombre_tabla" => "historiales",
        "statement" => "update",
        "element" => $historial,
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
    return redirect()->route('escalafon.historiales.index')->with($result);
  }

  public function destroy(Historial $historiale)
  {
    if ($historiale->delete()) {
      $result = ['successMessage' => 'Historial eliminada con éxito'];
      $historial_usuario = new HistorialUsuarioController;
      $historial = new Request;
      $historial_t = array(
        "nombre_tabla" => "historiales",
        "statement" => "destroy",
        "element" => $historial,
      );
      $historial_usuario->store(json_decode(json_encode($historial_t)));
    } else {
      $result = ['errorMessage' => 'No se pudo eliminar el Historial'];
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
      $historiale = Historial::withTrashed()->findOrFail($id);
      $historiale->restore();
      $result = ['successMessage' => 'Historial restaurada con éxito'];
      $historial_usuario = new HistorialUsuarioController;
      $historial = new Request;
      $historial_t = array(
        "nombre_tabla" => "historiales",
        "statement" => "restore",
        "element" => $historial,
      );
      $historial_usuario->store(json_decode(json_encode($historial_t)));
    } catch (\Exception $e) {
      $result = ['errorMessage' => 'No se pudo restaurar el area'];
      Log::warning('HistorialController@restore, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());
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

  public function historialrol(RolInformacionDocumentoLegajo $rol_informacion_documento_legajo)
  {
    //$informacion_role = InformacionRol::find($rol_informacion_documento_legajo->informacion_rol_id);
    $informacion_role = InformacionRol::where('rol_informacion_documento_legajo_id', 'like', '%' . $rol_informacion_documento_legajo->id . '%')->first();
    if ($informacion_role == null) {
      $result = ['successMessage' => "Complete los Datos de Informacion Rol"];
      return redirect()->back()->with($result);
    }
    $historiales = Historial::select('*')->where('informacion_rol_id', $informacion_role->id)
      ->orderBy('id', 'ASC')->get();
    return Inertia::render('Escalafon/Historiales/ListarEspecifico', compact('informacion_role', 'historiales'));
  }

  public function historialinformacionrol(InformacionRol $informacion_role)
  {

    $historiales = Historial::select('*')->where('informacion_rol_id', $informacion_role->id)
      ->orderBy('id', 'ASC')->get();
    return Inertia::render('Escalafon/Historiales/ListarEspecifico', compact('informacion_role', 'historiales'));
  }

  public function historialinformacionrolcreate(InformacionRol $informacion_role)
  {
    $tipo_periodos = TipoPeriodo::select('id', 'descripcion')->get();
    $informacion_role = InformacionRol::
      where('rol_informacion_documento_legajo_id', $informacion_role->rol_informacion_documento_legajo_id)
      ->where('estado', true)
      ->with('rol_informacion_documento_legajo')
      ->first();
    $informacion_role->rol_informacion_documento_legajo
    ->load('persona', 'tipo_trabajador', 'condicion_trabajador', 'categoria_trabajador', 'dependencia', 'ubicacion');
    $rol_informacion_documento_legajo = RolInformacionDocumentoLegajo::select('*')
      ->where('id', $informacion_role->rol_informacion_documento_legajo_id)
      ->first();
    $persona = Persona::select('*')
      ->where('id', $rol_informacion_documento_legajo->persona_id)
      ->first();
    $documento_identidad = DocumentoIdentidad::select('*')
      ->where('persona_id', $persona->id)
      ->first();
    $tipo_documento_legajos = TipoDocumentoLegajo::select('id', 'nombre')->get();
    return Inertia::render('Escalafon/Historiales/NuevoMostrarEspecifico', compact('tipo_periodos', 'informacion_role', 'persona', 'documento_identidad', 'tipo_documento_legajos'));
  }

  public function historialinformacionrolshow(Historial $historiale)
  {
    $historiale = $historiale->load('documento_legajo.archivo');
    //dd($historiale);
    $tipo_periodos = TipoPeriodo::select('id', 'descripcion')->get();
    $informacion_role = InformacionRol::select('*')
      ->where('id', $historiale->informacion_rol_id)
      ->with('rol_informacion_documento_legajo')
      ->first();
    $informacion_role->rol_informacion_documento_legajo
    ->load('persona', 'tipo_trabajador', 'condicion_trabajador', 'categoria_trabajador', 'dependencia', 'ubicacion');
    $rol_informacion_documento_legajo = RolInformacionDocumentoLegajo::select('*')
      ->where('id', $informacion_role->rol_informacion_documento_legajo_id)
      ->first();
    $persona = Persona::select('*')
      ->where('id', $rol_informacion_documento_legajo->persona_id)
      ->with('documento_identidades')
      ->first();
    $documento_identidad = DocumentoIdentidad::select('*')
      ->where('persona_id', $persona->id)
      ->first();
    $tipo_documento_legajos = TipoDocumentoLegajo::select('id', 'nombre')->get();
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
    return Inertia::render('Escalafon/Historiales/NuevoMostrarEspecifico', compact('tipo_periodos',  'historiale', 'persona', 'documento_identidad', 'tipo_documento_legajos', 'informacion_role'));
  }

  public function historialrolshow(RolInformacionDocumentoLegajo $rol_informacion_documento_legajo ){
    $rol_informacion_documento_legajo->load('persona');
    $tipo_periodos = TipoPeriodo::select('id', 'descripcion')->get();

    return Inertia::render('Escalafon/RolInformacionDocumentoLegajos/MostrarRolHistoriales',
      compact(
        'tipo_periodos',
        'rol_informacion_documento_legajo'
      ));
  }

  public function historialrolindex(Request $request){
    //dd($request);
    $informacion_roles = InformacionRol::where('rol_informacion_documento_legajo_id', $request->rol_informacion_documento_legajo_id)->get();
    $array_informacion_roles = array();
    $query = Historial::select('*');
    foreach($informacion_roles as $index=>$informacion_rol){
      array_push($array_informacion_roles, $informacion_rol->id);
    }
    $query = $query->whereIn('informacion_rol_id', $array_informacion_roles);
    $query = $query->orderBy('id', 'ASC');

    if ($request->fecha_inicio){
      $query = $query->whereDate('fecha_inicio','>=', $request->fecha_inicio);
    }
    if ($request->fecha_fin){
      $query = $query->whereDate('fecha_fin','<=', $request->fecha_fin);
    }
    if ($request->tipo_eventos){
      $array_tipo_eventos = explode(",", $request->tipo_eventos);
      $array_tipo_eventos = array_map(function($tipo){
        return (int)$tipo;
      }, $array_tipo_eventos);
      $query = $query->whereIn('tipo_periodo_id', $array_tipo_eventos);
    }

    $sortby = $request->sortby;

    if ($sortby && !empty($sortby)) {
      $sortdirection = $request->sortdesc == "true" ? 'desc' : 'asc';
      $query = $query->orderBy($sortby, $sortdirection);
    } else {
      $query = $query->withTrashed();
    }
    return $query->with('tipo_periodo')->paginate($request->size)->append('day_count');
  }

  public function historialpuestolaboralshow(Persona $persona ){
    $tipo_periodos = TipoPeriodo::select('id', 'descripcion')->get();

    return Inertia::render('Escalafon/RolInformacionDocumentoLegajos/MostrarPuestoLaboralHistoriales',
      compact(
        'tipo_periodos',
        'persona'
      ));
  }

  public function historialpuestolaboralindex(Request $request){
    $rol_informacion_documento_legajos = RolInformacionDocumentoLegajo::where('persona_id', $request->persona_id)->get();
    $informacion_roles = InformacionRol::select('*');
    $array_rol_informacion_documento_legajos = array();
    foreach($rol_informacion_documento_legajos as $index=>$rol_informacion_documento_legajo){
      array_push($array_rol_informacion_documento_legajos, $rol_informacion_documento_legajo->id);
    }
    $informacion_roles = $informacion_roles->whereIn('rol_informacion_documento_legajo_id', $array_rol_informacion_documento_legajos)->get();
    $query = Historial::select('*');
    $array_informacion_roles = array();
    foreach($informacion_roles as $index=>$informacion_rol){
      array_push($array_informacion_roles, $informacion_rol->id);
    }
    $query = $query->whereIn('informacion_rol_id', $array_informacion_roles);

    $query = $query->orderBy('id', 'ASC');

    if ($request->fecha_inicio){
      $query = $query->whereDate('fecha_inicio','>=', $request->fecha_inicio);
    }
    if ($request->fecha_fin){
      $query = $query->whereDate('fecha_fin','<=', $request->fecha_fin);
    }
    if ($request->tipo_eventos){
      $array_tipo_eventos = explode(",", $request->tipo_eventos);
      $array_tipo_eventos = array_map(function($tipo){
        return (int)$tipo;
      }, $array_tipo_eventos);

      $query = $query->whereIn('tipo_periodo_id', $array_tipo_eventos);
    }

    $sortby = $request->sortby;

    if ($sortby && !empty($sortby)) {
      $sortdirection = $request->sortdesc == "true" ? 'desc' : 'asc';
      $query = $query->orderBy($sortby, $sortdirection);
    } else {
      $query = $query->withTrashed();
    }
    return $query->with('tipo_periodo')->paginate($request->size)->append('day_count');
  }

  public function historialinformacionrolupdate(Request $request, Historial $historiale)
  {
    //dd($request);
    $informacion_role = InformacionRol::find($request->informacion_rol_id);
    $tipo_periodo = TipoPeriodo::find($request->tipo_periodo_id);
    $tipo_documento_legajo = TipoDocumentoLegajo::find($request->tipo_documento_legajo_id);

    $informacion_role = $informacion_role->load('rol_informacion_documento_legajo.persona');

    $persona = $informacion_role->rol_informacion_documento_legajo->persona;

    $input = $request->validate([
      'tipo_periodo_id' => 'required',
      'fecha_inicio' => 'required',
      'fecha_fin' => 'required',
      'informacion_rol_id' => 'required',
    ]);

    try {
      DB::beginTransaction();
      Log::info($request);
      $historiale->tipo_periodo_id = $request->tipo_periodo_id;
      $historiale->fecha_inicio = $request->fecha_inicio;
      $historiale->fecha_fin = $request->fecha_fin;

      $archivo_controller = new ArchivoController;
      $name = $archivo_controller->getNombreArchivo($tipo_documento_legajo->nombre, $tipo_periodo->descripcion, $persona->id);
      $archivo_t = new Request();
      $archivo_t = array(
        "nombre" => $name,
        "extension" => "pdf",
        "mime" => "application/pdf",
        "estado" => "f",
        "path" => $persona->path.'/'.$name,
      );
      //$archivo_t = array(
        //"nombre" => $name,
        //"extension" => "pdf",
        //"mime" => "application/pdf",
        //"estado" => "f",
        //"path" => $persona->path.'/'.$name,
      //);
      //$archivo = $archivo_controller->store(json_decode(json_encode($archivo_t)));
      $archivo = $archivo_controller->store(json_decode(json_encode($archivo_t)));
      $file = $request->file('file');
      $file->move(\Storage::path($persona->path), $name);

      $documento_legajo_controller = new DocumentoLegajoController;
      $documento_legajo_t = array(
        "archivo_id" => $archivo->id,
        "tipo_documento_legajo_id" => $tipo_documento_legajo->id,
        "rol_informacion_documento_legajo_id" => $informacion_role->rol_informacion_documento_legajo_id,
      );
      $documento_legajo = $documento_legajo_controller->store(json_decode(json_encode($documento_legajo_t)));
      $historiale->documento_legajo_id = $documento_legajo->id;

      if ($historiale->update()) {
        $historial_usuario = new HistorialUsuarioController;
        $historial_t = array(
          "nombre_tabla" => "historiales",
          "statement" => "insert",
          "element" => $historiale,
        );
        $historial_usuario->store(json_decode(json_encode($historial_t)));
      }

      if($historiale->tipo_periodo->descripcion == 'LICENCIA'){
        $contrato = InformacionRol::find($request->informacion_rol_id)->rol_informacion_documento_legajo;
        $diferencia = $contrato->meses_trabajados - $request->dias_evento;
        if($diferencia < 0){
          $vacaciones = Vacaciones::where('fecha_inicio', '>', $request->fecha_inicio)->latest()->first();
          if($vacaciones){
            foreach ($vacaciones->previas as $key => $previa) {
              $previa->delete();
            }
            $vacaciones->delete();
          }
          $contrato->meses_trabajados = 365 + $diferencia;
        }else{
          $contrato->meses_trabajados -= $request->dias_evento;
        }
        $contrato->update();
      }

      DB::commit();
      $result = ['successMessage' => 'Evento creado con éxito'];
    } catch (\Exception $e) {
      DB::rollBack();
      $result = ['errorMessage' => 'No se pudo crear el Evento'];
      Log::error('HistorialController@store, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());
    }

    $informacion_role = InformacionRol::select('*')
      ->where('id', $historiale->informacion_rol_id)
      ->first();

    $rol_informacion_documento_legajo = RolInformacionDocumentoLegajo::select('*')
      ->where('id', $informacion_role->rol_informacion_documento_legajo_id)
      ->first();

    return redirect()->route('escalafon.rolinformaciondocumentolegajopersonashow', compact('rol_informacion_documento_legajo'))->with($result);

    /*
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
      $historial_usuario = new HistorialUsuarioController;
      $historial = new Request;
      $historial_t = array(
        "nombre_tabla" => "historiales",
        "statement" => "update",
        "element" => $historial,
      );
      $historial_usuario->store(json_decode(json_encode($historial_t)));
    } else {
      $result = ['errorMessage' => 'No se pudo actualizar'];
    }
    $informacion_role = InformacionRol::find($historiale->informacion_rol_id);
    */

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
    //return redirect()->route('escalafon.historialinformacionrol', [$informacion_role])->with($result);
  }

  public function getNombreArchivo($documento_legajo, $descripcion, $num_doc)
  {
    dd($documento_legajo);
    dd($descripcion);
    dd($num_doc);
    return strtolower($this->eliminar_acentos($documento_legajo . '_' . $descripcion . '_' . $num_doc . '_' . now()->format('Y-M-D_H:m:s') . '.pdf'));
  }

  function eliminar_acentos($cadena)
  {
    //Reemplazamos la A y a
    $cadena = str_replace(
      array('Á', 'À', 'Â', 'Ä', 'á', 'à', 'ä', 'â', 'ª'),
      array('A', 'A', 'A', 'A', 'a', 'a', 'a', 'a', 'a'),
      $cadena
    );

    //Reemplazamos la E y e
    $cadena = str_replace(
      array('É', 'È', 'Ê', 'Ë', 'é', 'è', 'ë', 'ê'),
      array('E', 'E', 'E', 'E', 'e', 'e', 'e', 'e'),
      $cadena
    );

    //Reemplazamos la I y i
    $cadena = str_replace(
      array('Í', 'Ì', 'Ï', 'Î', 'í', 'ì', 'ï', 'î'),
      array('I', 'I', 'I', 'I', 'i', 'i', 'i', 'i'),
      $cadena
    );

    //Reemplazamos la O y o
    $cadena = str_replace(
      array('Ó', 'Ò', 'Ö', 'Ô', 'ó', 'ò', 'ö', 'ô'),
      array('O', 'O', 'O', 'O', 'o', 'o', 'o', 'o'),
      $cadena
    );

    //Reemplazamos la U y u
    $cadena = str_replace(
      array('Ú', 'Ù', 'Û', 'Ü', 'ú', 'ù', 'ü', 'û'),
      array('U', 'U', 'U', 'U', 'u', 'u', 'u', 'u'),
      $cadena
    );

    //Reemplazamos la N, n, C y c
    $cadena = str_replace(
      array('Ñ', 'ñ', 'Ç', 'ç'),
      array('N', 'n', 'C', 'c'),
      $cadena
    );

    return $cadena;
  }

  public function exportHistorial(Request $request){
    $persona_id = $request->persona_id;
    $rol_informacion_documento_legajo_id = $request->rol_informacion_documento_legajo_id;
    $informacion_rol_id = $request->informacion_rol_id;
    $fecha_inicio = $request->fecha_inicio;
    $fecha_fin = $request->fecha_fin;
    $tipo_eventos = $request->tipo_eventos;
    return Excel::download(new HistorialesExport($persona_id, $rol_informacion_documento_legajo_id, $informacion_rol_id, $fecha_inicio, $fecha_fin, $tipo_eventos), 'historial.xlsx');
  }

}
