<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\InformacionRol;
use App\Models\RolInformacionDocumentoLegajo;
use App\Models\CargoLaboral;
use App\Models\TipoCategoria;
use App\Models\DocumentoIdentidad;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;

class InformacionRolController extends Controller
{
  public function index(Request $request)
  {
    if(!$request->has('page')){
      return Inertia::render('Escalafon/InformacionRoles/ListarEspecifico');
    }

    $query = InformacionRol::where('rol_informacion_documento_legajo_id', 'like', '%' . $request->filter . '%')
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

  public function show(RolInformacionDocumentoLegajo $informacion_role ){
    $rol_informacion_documento_legajo = $informacion_role;
    $cargo_laborales = CargoLaboral::select('id', 'nombre' )
      ->orderBy('nombre', 'ASC')
      ->get();
    $tipo_categorias = TipoCategoria::select('id', 'descripcion')
      ->orderBy('descripcion', 'ASC')
      ->get();
    $historial_usuario = new HistorialUsuarioController;
    $historial = new Request;
    $historial_t = array(
      "nombre_tabla" => "informacion_roles",
      "statement" => "view",
      "element" => $informacion_role,
    );
    $historial_usuario->store(json_decode(json_encode($historial_t)));
    return Inertia::render('Escalafon/InformacionRoles/NuevoMostrar', compact(
      'cargo_laborales',
      'tipo_categorias',
      'rol_informacion_documento_legajo',
    ));
  }

  public function create()
  {
    $informacion_rol = null;
    $cargo_laborales = CargoLaboral::select('id', 'nombre' )
      ->orderBy('nombre', 'ASC')
      ->get();
    $tipo_categorias = TipoCategoria::select('id', 'descripcion')
      ->orderBy('descripcion', 'ASC')
      ->get();
    return Inertia::render('Escalafon/InformacionRoles/NuevoMostrar', compact('informacion_rol', 'cargo_laborales', 'tipo_categorias'));
  }

  public function store(Request $request)
  {
    $input = $request->validate([
      'codigo' => 'required',
      'estado' => 'required',
      'horas_semanales' => 'required',
      'cargo_laboral_id' => 'required',
      'tipo_categoria_id' => 'required',
      'ubicacion_id' => 'required',
      'observacion' => 'required',
    ]);
    $informacion_rol = new InformacionRol;
    $informacion_rol->codigo = $request->codigo;
    $informacion_rol->estado = $request->estado;
    $informacion_rol->horas_semanales = $request->horas_semanales;
    $informacion_rol->cargo_laboral_id = $request->cargo_laboral_id;
    $informacion_rol->tipo_categoria_id = $request->tipo_categoria_id;
    $informacion_rol->ubicacion_id = $request->ubicacion_id;
    $informacion_rol->observacion = $request->observacion;
    $informacion_rol->rol_informacion_documento_legajo_id = $request->rol_informacion_documento_legajo_id;
    dd($informacion_rol);

    if ($informacion_rol->save()) {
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
    return redirect()->route('escalafon.informacion_roles.index')->with($result);
  }

  public function update(Request $request, InformacionRol $informacion_rol)
  {
    $input = $request->validate([
      'codigo' => 'required',
      'estado' => 'required',
      'horas_semanales' => 'required',
      'cargo_laboral_id' => 'required',
      'tipo_categoria_id' => 'required',
      'observacion' => 'required',
      'rol_informacion_documento_legajo_id' => 'required',
    ]);

    $informacion_rol->codigo = $request->codigo;
    $informacion_rol->estado = $request->estado;
    $informacion_rol->horas_semanales = $request->horas_semanales;
    $informacion_rol->cargo_laboral_id = $request->cargo_laboral_id;
    $informacion_rol->tipo_categoria_id = $request->tipo_categoria_id;
    $informacion_rol->observacion = $request->observacion;
    $informacion_rol->rol_informacion_documento_legajo_id = $request->rol_informacion_documento_legajo_id;

    if ($informacion_rol->update()) {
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

    return redirect()->route('escalafon.informacion_roles.index')->with($result);
  }

  public function destroy(InformacionRol $informacion_rol){
    if ($informacion_rol->delete()) {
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
      $informacion_rol = InformacionRol::withTrashed()->findOrFail($id);
      $informacion_rol->restore();
      $result = ['successMessage' => 'Area restaurada con éxito'];
    }
    catch(\Exception $e) {
      $result = ['errorMessage' => 'No se pudo restaurar el area'];
      \Log::warning('InformacionRolController@restore, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());           
    }        

    return redirect()->back()->with($result);
  }

  public function informacionrolridl(RolInformacionDocumentoLegajo $rol_informacion_documento_legajo){
    //dd($rol_informacion_documento_legajo);
    $informacion_roles = InformacionRol::where('rol_informacion_documento_legajo_id', 'like', '%' . $rol_informacion_documento_legajo->id . '%')
      ->orderBy('id', 'ASC');
    return Inertia::render('Escalafon/InformacionRoles/ListarEspecifico', compact('rol_informacion_documento_legajo', 'informacion_roles'));
  }
  
  public function informacionrolridlcreate(Persona $persona){
    $tipo_periodos = TipoPeriodo::select('id', 'descripcion')->get();
    return Inertia::render('Escalafon/Historiales/NuevoMostrarEspecifico', compact('tipo_periodos', 'informacion_role'));
  }
  
  public function informacionrolridlshow(Persona $persona, RolInformacionDocumentoLegajo $rol_informacion_documento_legajo){
    $tipo_periodos = TipoPeriodo::select('id', 'descripcion')->get();
    return Inertia::render('Escalafon/Historiales/NuevoMostrarEspecifico', compact('tipo_periodos', 'informacion_role', 'rol_informacion_documento_legajo'));
  }

  public function informacion_roles($dni) {
    $documento_identidad = DocumentoIdentidad::with('persona')->where('numero_documento', $dni)->first();
    if($documento_identidad!=null) {
      $informacion_roles = InformacionRol::with('rol_informacion_documento_legajo.categoria_trabajador', 'rol_informacion_documento_legajo.dependencia')
                                    ->whereHas('rol_informacion_documento_legajo', function($query) use($documento_identidad) {
                                        $query->where('persona_id', $documento_identidad->persona->id);
                                    })->get();
      $info_roles = array();
      foreach ($informacion_roles as $indice => $info_rol) {
        $info_roles[$indice]['value'] = $info_rol->id;
        $info_roles[$indice]['text'] = $info_rol->rol_informacion_documento_legajo->categoria_trabajador->nombre . " - " . 
                                        $info_rol->rol_informacion_documento_legajo->dependencia->nombre;            
      }
      return $info_roles;
    }
    return null;
  }
}
