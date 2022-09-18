<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\InformacionRol;
use App\Models\TipoPeriodo;
use App\Models\RolInformacionDocumentoLegajo;
use App\Models\Persona;
use App\Models\DocumentoIdentidad;
use App\Models\TipoDocumentoLegajo;
use App\Models\TipoIngreso;
use App\Models\Ingreso;
use App\Models\LeyIngreso;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;

class IngresoController extends Controller
{
  public function index(Request $request)
  {
    if(!$request->has('page')){
      return Inertia::render('Escalafon/Ingresos/Listar');
    }
    $query = Ingreso::where('fecha_inicio', 'like', '%' . $request->filter . '%')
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

  public function show(Ingreso $ingreso){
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
    $tipo_periodos = TipoPeriodo::select('id', 'descripcion')->get();
    return Inertia::render('Escalafon/Ingresos/NuevoMostrar', compact('ingreso','tipo_periodos'));
  }

  public function create()
  {
    $ingreso = null;
    $tipo_periodos = TipoPeriodo::select('id', 'descripcion')->get();
    return Inertia::render('Escalafon/Ingresos/NuevoMostrar', compact('ingreso', 'tipo_periodos'));
  }

  public function store(Request $request)
  {
    $informacion_role = InformacionRol::find($request->informacion_rol_id);

    $input = $request->validate([
      'descripcion' => 'required',
    ]);

    $ingreso = new Ingreso;
    $ingreso->tipo_ingreso_id = $request->tipo_ingreso_id;
    $ingreso->descripcion = $request->descripcion;
    $ingreso->monto = $request->monto;
    $ingreso->informacion_rol_id = $request->informacion_rol_id;

    if ($ingreso->save()) {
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
      ->where('id',$ingreso->informacion_rol_id)
      ->first();

    $rol_informacion_documento_legajo = RolInformacionDocumentoLegajo::select('*' )
      ->where('id',$informacion_role->rol_informacion_documento_legajo_id)
      ->first();

    return redirect()->route('escalafon.rolinformaciondocumentolegajopersonashow',compact('rol_informacion_documento_legajo'))->with($result);
  }

  public function update(Request $request, Ingreso $ingreso)
  {
    $input = $request->validate([
      'tipo_periodo_id' => 'required',
      'fecha_inicio' => 'required',
      'fecha_fin' => 'required',
    ]);

    $ingreso->tipo_periodo_id = $request->tipo_periodo_id;
    $ingreso->fecha_inicio = $request->fecha_inicio;
    $ingreso->fecha_fin = $request->fecha_fin;

    if ($ingreso->update()) {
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

    return redirect()->route('escalafon.ingresos.index')->with($result);
  }

  public function destroy(Ingreso $ingreso){
    if ($ingreso->delete()) {
      $result = ['successMessage' => 'Ingreso eliminada con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo eliminar el Ingreso'];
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
      $ingreso = Ingreso::withTrashed()->findOrFail($id);
      $ingreso->restore();
      $result = ['successMessage' => 'Ingreso restaurada con éxito'];
    }
    catch(\Exception $e) {
      $result = ['errorMessage' => 'No se pudo restaurar el area'];
      \Log::warning('Ingreso@restore, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());           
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

  public function ingresorol(RolInformacionDocumentoLegajo $rol_informacion_documento_legajo){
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
    $ingresos = Ingreso::select('*')->where('informacion_rol_id',$informacion_role->id)
      ->orderBy('id', 'ASC')->get();
    return Inertia::render('Escalafon/Ingresos/ListarEspecifico', compact('informacion_role', 'ingresos'));
  }

  public function ingresoinformacionrol(InformacionRol $informacion_role){

    //dd($informacion_role);
    $rol_informacion_documento_legajo = RolInformacionDocumentoLegajo::select('*' )
      ->where('id',$informacion_role->rol_informacion_documento_legajo_id)
      ->first();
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

    return redirect()->route('escalafon.rolinformaciondocumentolegajopersonashow',compact('rol_informacion_documento_legajo'))->with($result);
  }
  
  public function ingresoinformacionrolcreate(InformacionRol $informacion_role){
    $tipo_ingresos = TipoIngreso::select('id', 'descripcion')->get();
    $tipo_periodos = TipoPeriodo::select('id', 'descripcion')->get();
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
    return Inertia::render('Escalafon/Ingresos/NuevoMostrarEspecifico', compact('tipo_periodos', 'informacion_role', 'persona','documento_identidad', 'tipo_documento_legajos', 'tipo_ingresos'));
  }

  
  public function ingresoinformacionrolshow(Ingreso $ingreso){
    //dd($ingreso);
    $tipo_ingresos = TipoIngreso::select('id', 'descripcion')->get();
    $tipo_periodos = TipoPeriodo::select('id', 'descripcion')->get();
    $informacion_role = InformacionRol::select('*' )
      ->where('id',$ingreso->informacion_rol_id)
      ->first();
    //dd($informacion_role);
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
    return Inertia::render('Escalafon/Ingresos/NuevoMostrarEspecifico', compact('tipo_periodos','tipo_ingresos', 'ingreso','persona','documento_identidad', 'tipo_documento_legajos'));
  }
  public function ingresoinformacionrolupdate(Request $request, Ingreso $ingreso){
    //dd($ingreso);
    //dd($request);
    $input = $request->validate([
      'descripcion' => 'required',
      'monto' => 'required',
      'tipo_ingreso_id' => 'required',
      'informacion_rol_id' => 'required',
    ]);

    $ingreso->tipo_ingreso_id = $request->tipo_ingreso_id;
    $ingreso->descripcion = $request->descripcion;
    $ingreso->monto = $request->monto;
    //dd($ingreso);

    if ($ingreso->update()) {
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
    //dd($result);
    $informacion_role = InformacionRol::find($ingreso->informacion_rol_id);
    //dd($informacion_role);
    return redirect()->route('escalafon.ingresoinformacionrol', [$informacion_role])->with($result);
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
