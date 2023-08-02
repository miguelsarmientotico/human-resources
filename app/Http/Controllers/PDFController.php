<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RolInformacionDocumentoLegajo;
use App\Models\Persona;
use App\Models\CargoLaboral;
use App\Models\TipoCategoria;
use App\Models\TipoPeriodo;
use App\Models\TipoReconocimiento;
use App\Models\Historial;
use App\Models\Reconocimiento;
use App\Models\RolUsuario;
use App\Models\Estudio;
use App\Models\Institucion;
use App\Models\Grado;
use Inertia\Inertia;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use PDF;

class PDFController extends Controller
{
    //
  public function index(Request $request)
  {
    if(!$request->has('page')){
      return Inertia::render('Escalafon/RolInformacionDocumentoLegajos/Personas/Listar');
    }

    $query = RolInformacionDocumentoLegajo::where('persona_id', 'like', '%' . $request->filter . '%')
      ->orderBy('id', 'ASC');
    //$query = RolInformacionDocumentoLegajo::where('rol_id', 'like', '%' . $request->filter . '%')
      //->orderBy('id', 'ASC');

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

  public function show(RolInformacionDocumentoLegajo $rol_informacion_documento_legajo){
    dd($rol_informacion_documento_legajo);
    $rol_usuarios = RolUsuario::select('id', 'nombre')->get();
    return Inertia::render('Escalafon/RolInformacionDocumentoLegajos/Personas/NuevoMostrar', compact('rol_informacion_documento_legajo', 'rol_usuarios'));
  }

  //public function create(RolInformacionDocumentoLegajo $rol_informacion_documento_legajo)
  public function create(Persona $persona)
  {
    $rol_usuarios = RolUsuario::select('id', 'nombre')->get();
    $rol_informacion_documento_legajo = null;
    return Inertia::render('Escalafon/RolInformacionDocumentoLegajos/Personas/NuevoMostrar', 
      compact(
        'rol_informacion_documento_legajo',
        'persona'
      ));
  }

  public function store(Request $request)
  {
    $input = $request->validate([
      'persona_id' => 'required',
      'rol_usuario_id' => 'required',
    ]);
    $rol_informacion_documento_legajo = new RolInformacionDocumentoLegajo;
    $rol_informacion_documento_legajo->rol_usuario_id = $request->rol_usuario_id;
    $rol_informacion_documento_legajo->persona_id = $request->persona_id;

    if ($rol_informacion_documento_legajo->save()) {
      $result = ['successMessage' => 'Usuario creada con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo crear el usuario'];
    }
    dd($result);
    return redirect()->route('escalafon.rol_informacion_documento_legajos.index')->with($result);
  }

  public function update(Request $request, RolInformacionDocumentoLegajo $rol_informacion_documento_legajo)
  {
    $input = $request->validate([
      'rol_usuario_id' => 'required',
    ]);

    $rol_informacion_documento_legajo->rol_usuario_id = $request->rol_usuario_id;

    if ($rol_informacion_documento_legajo->update()) {
      $result = ['successMessage' => 'Actualizado con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo actualizar'];
    }

    return redirect()->route('escalafon.rol_informacion_documento_legajos.index')->with($result);
  }

  public function destroy(RolInformacionDocumentoLegajo $rol_informacion_documento_legajo){
    if ($rol_informacion_documento_legajo->delete()) {
      $result = ['successMessage' => 'Area eliminada con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo eliminar el Area'];
    }

    return redirect()->back()->with($result);
  }

  public function restore($id) 
  {                   
    try {
      $rol_informacion_documento_legajo = RolInformacionDocumentoLegajo::withTrashed()->findOrFail($id);
      $rol_informacion_documento_legajo->restore();
      $result = ['successMessage' => 'Area restaurada con éxito'];
    }
    catch(\Exception $e) {
      $result = ['errorMessage' => 'No se pudo restaurar el area'];
      \Log::warning('RolInformacionDocumentoLegajoController@restore, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());           
    }        

    return redirect()->back()->with($result);
  }

  public function personas(Persona $persona)
  {
    $rol_usuarios = RolUsuario::select('id', 'nombre')->get();
    $rol_informacion_documento_legajo = null;
    return Inertia::render('Escalafon/RolInformacionDocumentoLegajos/Personas/NuevoMostrar', 
      compact(
        'rol_informacion_documento_legajo',
        'rol_usuarios',
        'persona'
      ));
  }
  public function downloadpdf(Persona $persona)
  {
// $idioma = "";
//     SELECT info_idiomas.persona_id, info_idiomas.es_principal, info_idiomas.nivel_conversacion, 
// info_idiomas.nivel_escritura, idiomas.descripcion FROM info_idiomas
// INNER JOIN idiomas on info_idiomas.idioma_id = idiomas.id
// WHERE persona_id = 128
$idioma=\DB::table('info_idiomas')
->join('idiomas', 'info_idiomas.idioma_id', '=', 'idiomas.id')
->select("info_idiomas.persona_id","info_idiomas.es_principal","info_idiomas.nivel_conversacion","info_idiomas.nivel_escritura","idiomas.descripcion")
->where('persona_id', '=', $persona->id)
->get();   
// \Log::info($idioma);
// SELECT estudios.persona_id, grados.descripcion, estudios.escuela_grado, instituciones.descripcion as institucion, 
// tipo_instituciones.descripcion as tipo_institucion, estudios.fecha_obtencion, estudios.validado_sunedu FROM estudios 
// INNER JOIN grados ON estudios.grado_id = grados.id
// INNER JOIN instituciones ON estudios.institucion_id = instituciones.id
// INNER JOIN tipo_instituciones ON instituciones.tipo_institucion_id = tipo_instituciones.id
// WHERE persona_id = 128
$estudios=\DB::table('estudios')
->join('grados', 'estudios.grado_id', '=', 'grados.id')
->join('instituciones', 'estudios.institucion_id', '=', 'instituciones.id')
->join('tipo_instituciones', 'instituciones.tipo_institucion_id', '=', 'tipo_instituciones.id')
->select("estudios.persona_id","grados.descripcion","estudios.escuela_grado","instituciones.descripcion as institucion","tipo_instituciones.descripcion as tipo_institucion","estudios.fecha_obtencion","estudios.validado_sunedu")
->where('persona_id', '=', $persona->id)
->get();   
\Log::info($estudios);

// SELECT personas.apellido_materno, personas.apellido_paterno, personas.nombres,
// tipo_familiares.descripcion as tipo_familiar
// from familiares
// INNER JOIN personas on familiares.familiar_persona_id = personas.id
// INNER JOIN tipo_familiares on familiares.tipo_familiar_id = tipo_familiares.id
// WHERE familiares.titular_persona_id= 127

$familiar= \DB::table('familiares')
->join('personas', 'familiares.familiar_persona_id', '=','personas.id')
->join('tipo_familiares', 'familiares.tipo_familiar_id', '=', 'tipo_familiares.id')
->select("personas.apellido_materno","personas.apellido_paterno","personas.nombres", "tipo_familiares.descripcion as tipo_familiar")
->where('familiares.titular_persona_id', '=', $persona->id)
->get();   
// SELECT tipo_discapacidades.descripcion as discapacidad FROM info_discapacidades 
// INNER JOIN tipo_discapacidades on info_discapacidades.tipo_discapacidad_id = tipo_discapacidades.id 
// WHERE info_discapacidades.persona_id = 128

$discapacidad = \DB::table('info_discapacidades')
->join('tipo_discapacidades', 'info_discapacidades.tipo_discapacidad_id', '=', 'tipo_discapacidades.id')
->select("tipo_discapacidades.descripcion as discapacidad")
->where('info_discapacidades.persona_id', '=', $persona->id)
->get();   
// SELECT ubigeos.pais, ubigeos.dpto, ubigeos.prov, ubigeos.dist, ubigeos.description, ubigeos.ubigeo,
// info_direcciones.direccion, info_direcciones.referencia, info_direcciones.tipo
// FROM info_direcciones
// INNER JOIN ubigeos ON info_direcciones.ubigeo_id = ubigeos.id
// WHERE info_direcciones.persona_id = 129

$direcciones = \DB::table('info_direcciones')
->join('ubigeos','info_direcciones.ubigeo_id', '=', 'ubigeos.id')
->select("ubigeos.pais", "ubigeos.dpto", "ubigeos.prov", "ubigeos.dist", "ubigeos.description", "ubigeos.ubigeo", "info_direcciones.direccion", 
"info_direcciones.referencia", "info_direcciones.tipo")
->where('info_direcciones.persona_id', '=', $persona->id)
->get();

// SELECT historiales.fecha_inicio, historiales.fecha_fin, tipo_periodos.descripcion as tipo_periodo FROM rol_informacion_documento_legajos
// INNER JOIN informacion_roles ON rol_informacion_documento_legajos.informacion_rol_id = informacion_roles.id
// INNER JOIN historiales ON informacion_roles.historial_id = historiales.id
// INNER JOIN tipo_periodos ON tipo_periodos.id = historiales.tipo_periodo_id

// WHERE rol_informacion_documento_legajos.persona_id = 128

// $historial = \DB::table('rol_informacion_documento_legajos')
//   ->join('informacion_roles','rol_informacion_documento_legajos.informacion_rol_id', '=', 'informacion_roles.id')
//   ->join('historiales','informacion_roles.historial_id', '=', 'historiales.id')
//   ->join('tipo_periodos','tipo_periodos.id', '=', 'historiales.tipo_periodo_id')
//   ->select("historiales.fecha_inicio", "historiales.fecha_fin", "tipo_periodos.descripcion")
//   ->where('rol_informacion_documento_legajos.persona_id', '=', $persona->id)
//   ->get();

// HISTORIALLLL:::::::::::::::::::::
// SELECT cargo_laborales.nombre as cargo ,tipo_periodos.descripcion as periodo ,historiales.fecha_inicio ,historiales.fecha_fin ,informacion_roles.horas_semanales FROM rol_informacion_documento_legajos
// INNER JOIN informacion_roles ON rol_informacion_documento_legajos.id = informacion_roles.rol_informacion_documento_legajo_id
// INNER JOIN cargo_laborales ON informacion_roles.cargo_laboral_id = cargo_laborales.id
// INNER JOIN historiales ON informacion_roles.id = historiales.informacion_rol_id
// INNER JOIN tipo_periodos ON tipo_periodos.id = historiales.tipo_periodo_id
// WHERE rol_informacion_documento_legajos.persona_id = 1

$historial = \DB::table('rol_informacion_documento_legajos')
->join('informacion_roles','rol_informacion_documento_legajos.id', '=', 'informacion_roles.rol_informacion_documento_legajo_id')
// ->join('cargo_laborales','informacion_roles.cargo_laboral_id', '=', 'cargo_laborales.id')
->join('historiales','informacion_roles.id', '=', 'historiales.informacion_rol_id')
->join('tipo_periodos','tipo_periodos.id', '=', 'historiales.tipo_periodo_id')
// ->select("cargo_laborales.nombre as cargo", "tipo_periodos.descripcion as periodo", "historiales.fecha_inicio", "historiales.fecha_fin", "informacion_roles.horas_semanales")
->select("tipo_periodos.descripcion as periodo", "historiales.fecha_inicio", "historiales.fecha_fin", "informacion_roles.horas_semanales")
->where('rol_informacion_documento_legajos.persona_id', '=', $persona->id)
->get();

// SELECT tipo_reconocimientos.descripcion , reconocimientos.tiempo_efectivo , reconocimientos.fecha  FROM rol_informacion_documento_legajos
// 	INNER JOIN informacion_roles ON rol_informacion_documento_legajos.id = informacion_roles.rol_informacion_documento_legajo_id
// 	INNER JOIN reconocimientos ON informacion_roles.id = reconocimientos.informacion_rol_id
// 	INNER JOIN tipo_reconocimientos ON reconocimientos.tipo_reconocimiento_id = tipo_reconocimientos.id
// 	WHERE rol_informacion_documento_legajos.persona_id = 1

$reconocimiento = \DB::table('rol_informacion_documento_legajos')
->join('informacion_roles','rol_informacion_documento_legajos.id', '=', 'informacion_roles.rol_informacion_documento_legajo_id')
->join('reconocimientos','informacion_roles.id', '=', 'reconocimientos.informacion_rol_id')
->join('tipo_reconocimientos','reconocimientos.tipo_reconocimiento_id', '=', 'tipo_reconocimientos.id')
->select("tipo_reconocimientos.descripcion as reconocimiento", "reconocimientos.tiempo_efectivo", "reconocimientos.fecha")
->where('rol_informacion_documento_legajos.persona_id', '=', $persona->id)
->get();

$pdf = PDF::loadView('ficha_persona', 
[
'persona' => $persona,
'estudios' => $estudios,
'idioma' => $idioma,
'familiar' => $familiar,
'discapacidad' => $discapacidad,
'direcciones' => $direcciones,
'historial' => $historial,
'reconocimiento' => $reconocimiento,
]);
return $pdf->stream('test.pdf');
  }

  public function downloadpdf2(Persona $persona)
  {
// $idioma = "";
//     SELECT info_idiomas.persona_id, info_idiomas.es_principal, info_idiomas.nivel_conversacion, 
// info_idiomas.nivel_escritura, idiomas.descripcion FROM info_idiomas
// INNER JOIN idiomas on info_idiomas.idioma_id = idiomas.id
// WHERE persona_id = 128
  $idioma=\DB::table('info_idiomas')
      ->join('idiomas', 'info_idiomas.idioma_id', '=', 'idiomas.id')
      ->select("info_idiomas.persona_id","info_idiomas.es_principal","info_idiomas.nivel_conversacion","info_idiomas.nivel_escritura","idiomas.descripcion")
      ->where('persona_id', '=', $persona->id)
      ->get();   
// \Log::info($idioma);
// SELECT estudios.persona_id, grados.descripcion, estudios.escuela_grado, instituciones.descripcion as institucion, 
// tipo_instituciones.descripcion as tipo_institucion, estudios.fecha_obtencion, estudios.validado_sunedu FROM estudios 
// INNER JOIN grados ON estudios.grado_id = grados.id
// INNER JOIN instituciones ON estudios.institucion_id = instituciones.id
// INNER JOIN tipo_instituciones ON instituciones.tipo_institucion_id = tipo_instituciones.id
// WHERE persona_id = 128
  $estudios=\DB::table('estudios')
    ->join('grados', 'estudios.grado_id', '=', 'grados.id')
    ->join('instituciones', 'estudios.institucion_id', '=', 'instituciones.id')
    ->join('tipo_instituciones', 'instituciones.tipo_institucion_id', '=', 'tipo_instituciones.id')
    ->select("estudios.persona_id","grados.descripcion","estudios.escuela_grado","instituciones.descripcion as institucion","tipo_instituciones.descripcion as tipo_institucion","estudios.fecha_obtencion","estudios.validado_sunedu")
    ->where('persona_id', '=', $persona->id)
    ->get();   
    \Log::info($estudios);

// SELECT personas.apellido_materno, personas.apellido_paterno, personas.nombres,
// tipo_familiares.descripcion as tipo_familiar
// from familiares
// INNER JOIN personas on familiares.familiar_persona_id = personas.id
// INNER JOIN tipo_familiares on familiares.tipo_familiar_id = tipo_familiares.id
// WHERE familiares.titular_persona_id= 127

  $familiar= \DB::table('familiares')
    ->join('personas', 'familiares.familiar_persona_id', '=','personas.id')
    ->join('tipo_familiares', 'familiares.tipo_familiar_id', '=', 'tipo_familiares.id')
    ->select("personas.apellido_materno","personas.apellido_paterno","personas.nombres", "tipo_familiares.descripcion as tipo_familiar")
    ->where('familiares.titular_persona_id', '=', $persona->id)
    ->get();   
    // SELECT tipo_discapacidades.descripcion as discapacidad FROM info_discapacidades 
    // INNER JOIN tipo_discapacidades on info_discapacidades.tipo_discapacidad_id = tipo_discapacidades.id 
    // WHERE info_discapacidades.persona_id = 128

  $discapacidad = \DB::table('info_discapacidades')
    ->join('tipo_discapacidades', 'info_discapacidades.tipo_discapacidad_id', '=', 'tipo_discapacidades.id')
    ->select("tipo_discapacidades.descripcion as discapacidad")
    ->where('info_discapacidades.persona_id', '=', $persona->id)
    ->get();   
    // SELECT ubigeos.pais, ubigeos.dpto, ubigeos.prov, ubigeos.dist, ubigeos.description, ubigeos.ubigeo,
    // info_direcciones.direccion, info_direcciones.referencia, info_direcciones.tipo
    // FROM info_direcciones
    // INNER JOIN ubigeos ON info_direcciones.ubigeo_id = ubigeos.id
    // WHERE info_direcciones.persona_id = 129

  $direcciones = \DB::table('info_direcciones')
    ->join('ubigeos','info_direcciones.ubigeo_id', '=', 'ubigeos.id')
    ->select("ubigeos.pais", "ubigeos.dpto", "ubigeos.prov", "ubigeos.dist", "ubigeos.description", "ubigeos.ubigeo", "info_direcciones.direccion", 
    "info_direcciones.referencia", "info_direcciones.tipo")
    ->where('info_direcciones.persona_id', '=', $persona->id)
    ->get();

    // SELECT historiales.fecha_inicio, historiales.fecha_fin, tipo_periodos.descripcion as tipo_periodo FROM rol_informacion_documento_legajos
    // INNER JOIN informacion_roles ON rol_informacion_documento_legajos.informacion_rol_id = informacion_roles.id
    // INNER JOIN historiales ON informacion_roles.historial_id = historiales.id
    // INNER JOIN tipo_periodos ON tipo_periodos.id = historiales.tipo_periodo_id
    
    // WHERE rol_informacion_documento_legajos.persona_id = 128

  // $historial = \DB::table('rol_informacion_documento_legajos')
  //   ->join('informacion_roles','rol_informacion_documento_legajos.informacion_rol_id', '=', 'informacion_roles.id')
  //   ->join('historiales','informacion_roles.historial_id', '=', 'historiales.id')
  //   ->join('tipo_periodos','tipo_periodos.id', '=', 'historiales.tipo_periodo_id')
  //   ->select("historiales.fecha_inicio", "historiales.fecha_fin", "tipo_periodos.descripcion")
  //   ->where('rol_informacion_documento_legajos.persona_id', '=', $persona->id)
  //   ->get();

  // HISTORIALLLL:::::::::::::::::::::
  // SELECT cargo_laborales.nombre as cargo ,tipo_periodos.descripcion as periodo ,historiales.fecha_inicio ,historiales.fecha_fin ,informacion_roles.horas_semanales FROM rol_informacion_documento_legajos
  // INNER JOIN informacion_roles ON rol_informacion_documento_legajos.id = informacion_roles.rol_informacion_documento_legajo_id
  // INNER JOIN cargo_laborales ON informacion_roles.cargo_laboral_id = cargo_laborales.id
  // INNER JOIN historiales ON informacion_roles.id = historiales.informacion_rol_id
  // INNER JOIN tipo_periodos ON tipo_periodos.id = historiales.tipo_periodo_id
  // WHERE rol_informacion_documento_legajos.persona_id = 1

$historial = \DB::table('rol_informacion_documento_legajos')
->join('informacion_roles','rol_informacion_documento_legajos.id', '=', 'informacion_roles.rol_informacion_documento_legajo_id')
// ->join('cargo_laborales','informacion_roles.cargo_laboral_id', '=', 'cargo_laborales.id')
->join('historiales','informacion_roles.id', '=', 'historiales.informacion_rol_id')
->join('tipo_periodos','tipo_periodos.id', '=', 'historiales.tipo_periodo_id')
// ->select("cargo_laborales.nombre as cargo", "tipo_periodos.descripcion as periodo", "historiales.fecha_inicio", "historiales.fecha_fin", "informacion_roles.horas_semanales")
->select("tipo_periodos.descripcion as periodo", "historiales.fecha_inicio", "historiales.fecha_fin", "informacion_roles.horas_semanales")
->where('rol_informacion_documento_legajos.persona_id', '=', $persona->id)
->get();

// SELECT tipo_reconocimientos.descripcion , reconocimientos.tiempo_efectivo , reconocimientos.fecha  FROM rol_informacion_documento_legajos
// 	INNER JOIN informacion_roles ON rol_informacion_documento_legajos.id = informacion_roles.rol_informacion_documento_legajo_id
// 	INNER JOIN reconocimientos ON informacion_roles.id = reconocimientos.informacion_rol_id
// 	INNER JOIN tipo_reconocimientos ON reconocimientos.tipo_reconocimiento_id = tipo_reconocimientos.id
// 	WHERE rol_informacion_documento_legajos.persona_id = 1

$reconocimiento = \DB::table('rol_informacion_documento_legajos')
->join('informacion_roles','rol_informacion_documento_legajos.id', '=', 'informacion_roles.rol_informacion_documento_legajo_id')
->join('reconocimientos','informacion_roles.id', '=', 'reconocimientos.informacion_rol_id')
->join('tipo_reconocimientos','reconocimientos.tipo_reconocimiento_id', '=', 'tipo_reconocimientos.id')
->select("tipo_reconocimientos.descripcion as reconocimiento", "reconocimientos.tiempo_efectivo", "reconocimientos.fecha")
->where('rol_informacion_documento_legajos.persona_id', '=', $persona->id)
->get();

    $pdf = PDF::loadView('ficha_persona_2', 
    [
      'persona' => $persona,
      'estudios' => $estudios,
      'idioma' => $idioma,
      'familiar' => $familiar,
      'discapacidad' => $discapacidad,
      'direcciones' => $direcciones,
      'historial' => $historial,
      'reconocimiento' => $reconocimiento,
    ]);
    return $pdf->stream('test.pdf');
  }
}
