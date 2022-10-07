<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\Evento;
use App\Models\Historial;
use App\Models\DocumentoLegajo;
use App\Models\Archivo;
use App\Models\DocumentoIdentidad;
use App\Models\TipoPeriodo;
use App\Models\TipoDocumentoLegajo;
use App\Models\Persona;
use App\Models\RolInformacionDocumentoLegajo;
use App\Models\InformacionRol;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;

class EventoController extends Controller
{
  public function index(Request $request)
  {
    if(!$request->has('page')){
      return Inertia::render('Escalafon/Eventos/Listar');
    }
    $query = Evento::where('fecha_inicio', 'like', '%' . $request->filter . '%')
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

  public function show(Evento $evento){
    $tipo_eventos = TipoPeriodo::select('id', 'descripcion')->get();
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
    return Inertia::render('Escalafon/Eventos/NuevoMostrar', compact('evento','tipo_eventos'));
  }

  public function create()
  {
    $evento = null;
    $tipo_eventos = TipoPeriodo::select('id', 'descripcion')->get();
    return Inertia::render('Escalafon/Eventos/NuevoMostrar', compact('evento', 'tipo_eventos'));
  }

  public function store(Request $request)
  {
    $informacion_role = InformacionRol::find($request->informacion_rol_id);
    $tipo_evento = TipoPeriodo::find($request->tipo_evento_id);

    $input = $request->validate([
      'tipo_evento_id' => 'required',
      'fecha_inicio' => 'required',
      'fecha_fin' => 'required',
      'informacion_rol_id' => 'required',
    ]);

    $evento = new Evento;
    $evento->tipo_evento_id = $request->tipo_evento_id;
    $evento->fecha_inicio = $request->fecha_inicio;
    $evento->fecha_fin = $request->fecha_fin;
    $evento->informacion_rol_id = $request->informacion_rol_id;
    $evento->documento_legajo_id = strval(2);
    //$historial->documento_legajo_id = strval($documento_legajo->id);

    if ($evento->save()) {
      $result = ['successMessage' => 'Usuario creada con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo crear el usuario'];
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
    $informacion_role = InformacionRol::select('*' )
      ->where('id',$evento->informacion_rol_id)
      ->first();

    $rol_informacion_documento_legajo = RolInformacionDocumentoLegajo::select('*' )
      ->where('id',$informacion_role->rol_informacion_documento_legajo_id)
      ->first();

    return redirect()->route('escalafon.rolinformaciondocumentolegajopersonashow',compact('rol_informacion_documento_legajo'))->with($result);
  }

  public function update(Request $request, Evento $evento)
  {
    $input = $request->validate([
      'tipo_evento_id' => 'required',
      'fecha_inicio' => 'required',
      'fecha_fin' => 'required',
    ]);

    $evento->tipo_evento_id = $request->tipo_evento_id;
    $evento->fecha_inicio = $request->fecha_inicio;
    $evento->fecha_fin = $request->fecha_fin;

    if ($evento->update()) {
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
    return redirect()->route('escalafon.eventos.index')->with($result);
  }

  public function destroy(Evento $evento){
    if ($evento->delete()) {
      $result = ['successMessage' => 'Evento eliminada con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo eliminar el Evento'];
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
      $evento = Evento::withTrashed()->findOrFail($id);
      $evento->restore();
      $result = ['successMessage' => 'Evento restaurada con éxito'];
    }
    catch(\Exception $e) {
      $result = ['errorMessage' => 'No se pudo restaurar el area'];
      \Log::warning('EventoController@restore, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());           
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

  public function eventorol(RolInformacionDocumentoLegajo $rol_informacion_documento_legajo){
    //$informacion_role = InformacionRol::find($rol_informacion_documento_legajo->informacion_rol_id);
    $informacion_role = InformacionRol::where('rol_informacion_documento_legajo_id','like','%'.$rol_informacion_documento_legajo->id.'%')->first();
    if($informacion_role == null){
      $result = ['successMessage' => "Complete los Datos de Informacion Rol"];
      return redirect()->back()->with($result);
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
    $eventos = Evento::select('*')->where('informacion_rol_id',$informacion_role->id)
      ->orderBy('id', 'ASC')->get();
    return Inertia::render('Escalafon/Eventos/ListarEspecifico', compact('informacion_role', 'eventos'));
  }

  public function eventoinformacionrol(InformacionRol $informacion_role){

    $eventos = Evento::select('*')->where('informacion_rol_id', $informacion_role->id)
      ->orderBy('id', 'ASC')->get();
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
    return Inertia::render('Escalafon/Eventos/ListarEspecifico', compact('informacion_role', 'eventos'));
  }
  
  public function eventoinformacionrolcreate(InformacionRol $informacion_role){
    $tipo_eventos = TipoPeriodo::select('id', 'descripcion')->get();
    $rol_informacion_documento_legajo = RolInformacionDocumentoLegajo::select('*' )
      ->where('id',$informacion_role->rol_informacion_documento_legajo_id)
      ->first();
    $persona = Persona::select('*' )
      ->where('id',$rol_informacion_documento_legajo->persona_id)
      ->first();
    $documento_identidad = DocumentoIdentidad::select('*' )
      ->where('persona_id',$persona->id)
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
    return Inertia::render('Escalafon/Eventos/NuevoMostrarEspecifico', compact('tipo_eventos', 'informacion_role', 'persona','documento_identidad', 'tipo_documento_legajos'));
  }
  
  public function eventoinformacionrolshow(Evento $evento){
    //dd($historiale);
    $tipo_eventos = TipoPeriodo::select('id', 'descripcion')->get();
    $informacion_role = InformacionRol::select('*' )
      ->where('id',$evento->informacion_rol_id)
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
    return Inertia::render('Escalafon/Eventos/NuevoMostrarEspecifico', compact('tipo_eventos',  'evento','persona','documento_identidad', 'tipo_documento_legajos'));
  }
  public function eventoinformacionrolupdate(Request $request, Evento $evento){
    $input = $request->validate([
      'tipo_evento_id' => 'required',
      'fecha_inicio' => 'required',
      'fecha_fin' => 'required',
    ]);

    $evento->tipo_evento_id = $request->tipo_evento_id;
    $evento->fecha_inicio = $request->fecha_inicio;
    $evento->fecha_fin = $request->fecha_fin;

    if ($evento->update()) {
      $result = ['successMessage' => 'Actualizado con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo actualizar'];
    }
    $informacion_role = InformacionRol::find($evento->informacion_rol_id);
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

    return redirect()->route('escalafon.eventoinformacionrol', [$informacion_role])->with($result);
  }

  public function getNombreArchivo($documento_legajo, $descripcion, $num_doc){
    return strtolower($this->eliminar_acentos($documento_legajo.'_'.$descripcion.'_'.$num_doc.'_'.now()->format('Y-M-D_H:m:s').'.pdf'));
  }

    function eliminar_acentos($cadena){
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
            $cadena );
     
            //Reemplazamos la I y i
            $cadena = str_replace(
            array('Í', 'Ì', 'Ï', 'Î', 'í', 'ì', 'ï', 'î'),
            array('I', 'I', 'I', 'I', 'i', 'i', 'i', 'i'),
            $cadena );
     
            //Reemplazamos la O y o
            $cadena = str_replace(
            array('Ó', 'Ò', 'Ö', 'Ô', 'ó', 'ò', 'ö', 'ô'),
            array('O', 'O', 'O', 'O', 'o', 'o', 'o', 'o'),
            $cadena );
     
            //Reemplazamos la U y u
            $cadena = str_replace(
            array('Ú', 'Ù', 'Û', 'Ü', 'ú', 'ù', 'ü', 'û'),
            array('U', 'U', 'U', 'U', 'u', 'u', 'u', 'u'),
            $cadena );
     
            //Reemplazamos la N, n, C y c
            $cadena = str_replace(
            array('Ñ', 'ñ', 'Ç', 'ç'),
            array('N', 'n', 'C', 'c'),
            $cadena
            );
            
            return $cadena;
    }
}
