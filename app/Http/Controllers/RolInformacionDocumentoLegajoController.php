<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RolInformacionDocumentoLegajo;
use App\Models\Persona;
use App\Models\DocumentoIdentidad;
use App\Models\TipoCategoria;
use App\Models\TipoReconocimiento;
use App\Models\Historial;
use App\Models\Ingreso;
use App\Models\Reconocimiento;
use App\Models\Rol;
use App\Models\InformacionRol;
use App\Models\TipoPeriodo;
use App\Models\Ubicacion;
use App\Models\Dependencia;
use App\Models\TipoTrabajador;
use App\Models\CondicionTrabajador;
use App\Models\CategoriaTrabajador;
use App\Models\DocumentoPatrimonioConcepto;
use App\Models\LeyIngreso;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;

class RolInformacionDocumentoLegajoController extends Controller
{
    //
  public function index(Request $request)
  {
    if(!$request->has('page')){
      return Inertia::render('Escalafon/RolInformacionDocumentoLegajos/Listar');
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
    $rol_usuarios = null;
    return Inertia::render('Escalafon/RolInformacionDocumentoLegajos/NuevoMostrar', compact('rol_informacion_documento_legajo', 'rol_usuarios'));
  }

  //public function create(RolInformacionDocumentoLegajo $rol_informacion_documento_legajo)
  public function create()
  {
    $rol_usuarios = null;
    $rol_informacion_documento_legajo = null;
    return Inertia::render('Escalafon/RolInformacionDocumentoLegajos/NuevoMostrar', 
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
      $result = ['successMessage' => 'Rol eliminada con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo eliminar el Rol'];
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
    $rol_usuarios = null;
    $rol_informacion_documento_legajo = null;
    return Inertia::render('Escalafon/RolInformacionDocumentoLegajos/Personas/NuevoMostrar', 
      compact(
        'rol_informacion_documento_legajo',
        'rol_usuarios',
        'persona'
      ));
  }

  public function rolinformaciondocumentolegajopersona(Persona $persona){
    $rol_informacion_documento_legajos = RolInformacionDocumentoLegajo::select('*')
      ->with('informacion_rol')
      ->with('tipo_trabajador')
      ->with('condicion_trabajador')
      ->with('categoria_trabajador')
      ->with('dependencia')
      ->with('ubicacion')
      ->where('persona_id', $persona->id)
      ->orderby('id', 'asc')->get();
    //dd($rol_informacion_documento_legajos);
    $roles= Rol::select('id', 'name' )
      ->orderBy('name', 'ASC')
      ->get();
    $rol_usuarios = null;
    $documento_identidad = DocumentoIdentidad::select('*' )
      ->where('persona_id',$persona->id)
      ->first();
    return inertia::render('Escalafon/RolInformacionDocumentoLegajos/ListarEspecifico', 
      compact(
        'persona', 
        'rol_informacion_documento_legajos',
        'roles',
        'documento_identidad',
        'rol_usuarios'
      ));
  }
  
  public function rolinformaciondocumentolegajopersonacreate(Persona $persona){

    $tipo_trabajadores = TipoTrabajador::select('id', 'nombre')->get();
    $condicion_trabajadores = CondicionTrabajador::select('id', 'nombre', 'tipo_trabajador_id')->get();
    $categoria_trabajadores = CategoriaTrabajador::select('id', 'nombre', 'condicion_trabajador_id')->get();
    $dependencias = Dependencia::select('*')->get();
    $ubicaciones = Ubicacion::select('*')
      ->orderBy('nombre', 'ASC')
      ->get();

    $roles= Rol::select('id', 'name', 'tipo_rol_id' )
      ->orderBy('name', 'ASC')
      ->get();
    $rol_usuarios = null;
    $tipo_categorias = TipoCategoria::select('*')
      ->orderBy('descripcion', 'ASC')
      ->get();
    $informacion_role = null;

    $documento_patrimonio_concepto = DocumentoPatrimonioConcepto::select('*')
    ->orderBy('descripcion', 'ASC')
    ->get();
    //dd($persona);
    return Inertia::render('Escalafon/RolInformacionDocumentoLegajos/NuevoMostrarEspecificoDetalle', 
      compact(
        'rol_usuarios', 
        'tipo_categorias',
        'roles',
        'tipo_trabajadores',
        'condicion_trabajadores',
        'categoria_trabajadores',
        'dependencias',
        'ubicaciones',
        'persona',
        'documento_patrimonio_concepto',
      ));
  }
  
  public function rolinformaciondocumentolegajopersonashow(RolInformacionDocumentoLegajo $rol_informacion_documento_legajo ){
    $tipo_trabajadores = TipoTrabajador::select('id', 'nombre')->get();
    $condicion_trabajadores = CondicionTrabajador::select('id', 'nombre', 'tipo_trabajador_id')->get();
    $categoria_trabajadores = CategoriaTrabajador::select('id', 'nombre', 'condicion_trabajador_id')->get();
    $dependencias = Dependencia::select('*')->get();
    $ubicaciones = Ubicacion::select('*')
      ->orderBy('nombre', 'ASC')
      ->get();
    $roles= Rol::select('id', 'name', 'tipo_rol_id' )
      ->orderBy('name', 'ASC')
      ->get();
    $rol_usuarios = null;
    $tipo_categorias = TipoCategoria::select('id', 'descripcion')
      ->orderBy('descripcion', 'ASC')
      ->get();
    $persona = Persona::select('*' )
      ->where('id',$rol_informacion_documento_legajo->persona_id)
      ->first();
    $documento_identidad = DocumentoIdentidad::select('*' )
      ->where('persona_id',$persona->id)
      ->first();
    $tipo_periodos = TipoPeriodo::select('id', 'descripcion')
      ->orderBy('descripcion', 'ASC')
      ->get();
    $tipo_reconocimientos = TipoReconocimiento::select('id', 'descripcion')
      ->orderBy('descripcion', 'ASC')
      ->get();
    $informacion_role = InformacionRol::select('*')->where('rol_informacion_documento_legajo_id',$rol_informacion_documento_legajo->id)
      ->first();
    $ley_ingresos = LeyIngreso::select('id', 'descripcion')->get();
    $documento_patrimonio_concepto = DocumentoPatrimonioConcepto::select('*')
    ->orderBy('descripcion', 'ASC')
    ->get();

    if($informacion_role==null){
      return Inertia::render('Escalafon/RolInformacionDocumentoLegajos/NuevoMostrarEspecificoDetalle', 
        compact(
          'rol_informacion_documento_legajo',
          'informacion_role',
          'rol_usuarios', 
          'roles',
          'tipo_categorias',
          'persona',
          'documento_identidad',
          'tipo_periodos',
          'tipo_trabajadores',
          'condicion_trabajadores',
          'categoria_trabajadores',
          'dependencias',
          'ubicaciones',
        'ley_ingresos',
          'tipo_reconocimientos',
          'documento_patrimonio_concepto',
        ));
    }
    $historiales = Historial::withTrashed()->select('*')->where('informacion_rol_id',$informacion_role->id)
      ->orderBy('id', 'ASC')->get();
    $reconocimientos = Reconocimiento::withTrashed()->select('*')->where('informacion_rol_id', $informacion_role->id )
      ->orderBy('id', 'ASC')->get();
    $ingresos = Ingreso::withTrashed()->select('*')->with('tipo_ingreso')->where('informacion_rol_id',$informacion_role->id)
      ->orderBy('id', 'ASC')->get();
    $documento_patrimonio_concepto = DocumentoPatrimonioConcepto::select('*')
      ->orderBy('descripcion', 'ASC')
      ->get();
    return Inertia::render('Escalafon/RolInformacionDocumentoLegajos/NuevoMostrarEspecificoDetalle', 
      compact(
        'rol_informacion_documento_legajo',
        'informacion_role',
        'rol_usuarios', 
        'roles',
        'tipo_categorias',
        'persona',
          'tipo_trabajadores',
          'condicion_trabajadores',
          'categoria_trabajadores',
          'dependencias',
        'ubicaciones',
        'ley_ingresos',
        'documento_identidad',
        'historiales',
        'ingresos',
        'reconocimientos',
        'tipo_periodos',
        'tipo_reconocimientos',
        'documento_patrimonio_concepto',
      ));
  }

  public function rolstore(Request $request)
  {
    $input = $request->validate([
      'persona_id' => 'required',
      'codigo' => 'required',
      'estado' => 'required',
      'tipo_trabajador_id' => 'required',
      'condicion_trabajador_id' => 'required',
      'categoria_trabajador_id' => 'required',
      'dependencia_id' => 'required',
      'ubicacion_id' => 'required',
    ]);
    dd($request);
    $rol_informacion_documento_legajo = new RolInformacionDocumentoLegajo;
    $rol_informacion_documento_legajo->codigo = $request->codigo;
    $rol_informacion_documento_legajo->estado = $request->estado;
    $rol_informacion_documento_legajo->tipo_trabajador_id = $request->tipo_trabajador_id;
    $rol_informacion_documento_legajo->condicion_trabajador_id = $request->condicion_trabajador_id;
    $rol_informacion_documento_legajo->categoria_trabajador_id = $request->categoria_trabajador_id;
    $rol_informacion_documento_legajo->dependencia_id = $request->dependencia_id;
    $rol_informacion_documento_legajo->ubicacion_id = $request->ubicacion_id;
    $rol_informacion_documento_legajo->persona_id = $request->persona_id;

    // if ($rol_informacion_documento_legajo->save()) {
    //   $result = ['successMessage' => [
    //     'rol_informacion_documento_legajo' => $rol_informacion_documento_legajo,
    //     'tipo' => 1,
    //     'message' => 'Rol Creado con Exito'
    //   ]];
    // } else {
    //   $result = ['errorMessage' => 'No se pudo crear el usuario'];
    // }
    // return redirect()->back()->with($result);

    //return redirect()->route('escalafon.rol_informacion_documento_legajos.index')->with($result);
  }

  public function rolinformacionstore(Request $request)
  {
    $input = $request->validate([
      'horas_semanales' => 'required',
      'fecha_inicio' => 'required',
      'fecha_fin' => 'required',
      'rol_informacion_documento_legajo_id' => 'required',
    ]);
    $informacion_role = new InformacionRol;
    $informacion_role->horas_semanales = $request->horas_semanales;
    $informacion_role->fecha_inicio = $request->fecha_inicio;
    $informacion_role->fecha_fin = $request->fecha_fin;
    $informacion_role->observacion = $request->observacion;
    $informacion_role->rol_informacion_documento_legajo_id = $request->rol_informacion_documento_legajo_id;

    if ($informacion_role->save()) {
      $result = ['successMessage' => 'Rol creado Exitosamente'];
    } else {
      $result = ['errorMessage' => 'No se pudo crear el usuario'];
    }
    $rol_informacion_documento_legajo = RolInformacionDocumentoLegajo::find($informacion_role->rol_informacion_documento_legajo_id);
    $persona = Persona::find($rol_informacion_documento_legajo->persona_id);

    $rol_informacion_documento_legajos = RolInformacionDocumentoLegajo::where('persona_id', 'like', '%' . $persona->id . '%')
      ->orderby('id', 'asc');
    return redirect()->route('escalafon.rolinformaciondocumentolegajopersona',compact('persona'))->with($result);
    //return redirect()->back()->with($result);
    //return inertia::render('Escalafon/RolInformacionDocumentoLegajos/ListarEspecifico', compact('persona', 'rol_informacion_documento_legajos'));
    //return redirect()->back()->with($result);
    //return redirect()->route('escalafon.rol_informacion_documento_legajos.index')->with($result);
  }
  public function rolupdate(Request $request, RolInformacionDocumentoLegajo $rol_informacion_documento_legajo)
  {
    $input = $request->validate([
      'rol_id' => 'required',
    ]);
    $rol_informacion_documento_legajo->rol_id = $request->rol_id;

    if ($rol_informacion_documento_legajo->update()) {
      $result = ['successMessage' => 'Se actualizo el rol informacion documento legajo'];
    } else {
      $result = ['errorMessage' => 'No se pudo crear el usuario'];
    }
    return redirect()->back()->with($result);
    //return redirect()->route('escalafon.rol_informacion_documento_legajos.index')->with($result);
  }

  public function rolinformacionupdate(Request $request, InformacionRol $informacion_role)
  {
    //dd($request);
    $input = $request->validate([
      'codigo' => 'required',
      'estado' => 'required',
      'horas_semanales' => 'required',
      'fecha_inicio' => 'required',
      'fecha_fin' => 'required',
      'rol_informacion_documento_legajo_id' => 'required',
    ]);

    $informacion_role->codigo = $request->codigo;
    $informacion_role->estado = $request->estado;
    $informacion_role->horas_semanales = $request->horas_semanales;
    $informacion_role->fecha_inicio = $request->fecha_inicio;
    $informacion_role->fecha_fin = $request->fecha_fin;
    $informacion_role->rol_informacion_documento_legajo_id = $request->rol_informacion_documento_legajo_id;
    $informacion_role->observacion = $request->observacion;

    if ($informacion_role->update()) {
      $result = ['successMessage' => 'Se Actulizo la Informacion'];
    } else {
      $result = ['errorMessage' => 'No se pudo crear el usuario'];
    }
    return redirect()->back()->with($result);
    //return redirect()->back()->with($result);
    //return redirect()->route('escalafon.rol_informacion_documento_legajos.index')->with($result);
  }
}
