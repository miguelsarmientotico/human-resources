<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RolInformacionDocumentoLegajo;
use App\Models\Persona;
use App\Models\CargoLaboral;
use App\Models\TipoCategoria;
use App\Models\TipoReconocimiento;
use App\Models\Historial;
use App\Models\Reconocimiento;
use App\Models\RolUsuario;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;

class RolInformacionDocumentoLegajoController extends Controller
{
    //
  public function index(Request $request)
  {
    if(!$request->has('page')){
      return Inertia::render('Escalafon/RolInformacionDocumentoLegajos/Personas/Listar');
    }

    $query = Persona::where('apellido_paterno', 'like', '%' . $request->filter . '%')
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
    return Inertia::render('Escalafon/RolInformacionDocumentoLegajos/Personas/NuevoMostrar', compact('rol_informacion_documento_legajo'));
  }

  public function create()
  {

    $rol_usuarios = RolUsuario::select('id', 'nombre')->get();
    $cargo_laborales = CargoLaboral::select('id', 'nombre')->get();
    $tipo_categorias = TipoCategoria::select('id', 'descripcion')->get();
    $reconocimientos = Reconocimiento::select('id', 'tipo_reconocimiento_id', 'tiempo_efectivo')->get();
    $historiales = Historial::select('id', 'tipo_periodo_id')->get();
    $rol_informacion_documento_legajo = null;
    return Inertia::render('Escalafon/RolInformacionDocumentoLegajos/Personas/NuevoMostrar', 
      compact(
        'rol_informacion_documento_legajo',
        'cargo_laborales',
        'tipo_categorias',
        'historiales',
        'reconocimientos',
        'rol_usuarios'
      ));
  }

  public function store(Request $request)
  {
    dd($request);
    $input = $request->validate([
      'persona_id' => 'required',
      'documento_legajo_id' => 'required',
      'rol_id' => 'required',
      'informacion_rol_id' => 'required',
    ]);

    $rol_informacion_documento_legajo = new RolInformacionDocumentoLegajo;
    $rol_informacion_documento_legajo->persona_id = $request->persona_id;
    $rol_informacion_documento_legajo->documento_legajo_id = $request->documento_legajo_id;
    $rol_informacion_documento_legajo->rol_id = $request->rol_id;
    $rol_informacion_documento_legajo->informacion_rol_id = $request->informacion_rol_id;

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
      'persona_id' => 'required',
      'documento_legajo_id' => 'required',
      'rol_id' => 'required',
      'informacion_rol_id' => 'required',
    ]);

    $rol_informacion_documento_legajo->persona_id = $request->persona_id;
    $rol_informacion_documento_legajo->documento_legajo_id = $request->documento_legajo_id;
    $rol_informacion_documento_legajo->rol_id = $request->rol_id;
    $rol_informacion_documento_legajo->informacion_rol_id = $request->informacion_rol_id;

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
}
