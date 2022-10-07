<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TempPersona;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;

class TempPersonaController extends Controller
{
  public function index(Request $request)
  {
    $temp_personas = TempPersona::select('id', 'nombre')->get();
    if(!$request->has('page')){
      return Inertia::render('Escalafon/TempPersonas/Listar', compact('temp_personas'));
    }

    $query = TempPersona::where('nombre', 'like', '%' . $request->filter . '%')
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

  public function show(TempPersona $temp_perona){
    //dd($dependencia);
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
    $temp_peronas = TempPersona::select('id', 'nombre')->get();
    return Inertia::render('Escalafon/TempPersonas/NuevoMostrar', compact('temp_persona','temp_personas'));
  }

  public function create()
  {
    $temp_persona = null;
    $temp_personas = TempPersona::select('id', 'nombre')->get();
    return Inertia::render('Escalafon/TempPersonas/NuevoMostrar', compact('temp_persona', 'temp_personas'));
  }

  public function store(Request $request)
  {

    $input = $request->validate([
      'nombre' => 'required',
      'acronimo' => 'required',
      'short' => 'required',
    ]);

    $temp_persona = new TempPersona;
    $temp_persona->nombre = $request->nombre;
    $temp_persona->parent_id = $request->parent_id;
    $temp_persona->acronimo = $request->acronimo;
    $temp_persona->short = $request->short;

    if ($temp_persona->save()) {
      $result = ['successMessage' => 'Dependencia creada con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo crear el Dependencia'];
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
    return redirect()->route('escalafon.temp_personas.index')->with($result);
  }

  public function update(Request $request, TempPersona $temp_persona)
  {
    $input = $request->validate([
      'nombres' => 'required',
      'apellido_paterno' => 'required',
      'apellido_materno' => 'required',
      'nacionalidad' => 'required',
      'fecha_nacimiento' => 'required',
      'correo_institucional' => 'required',
      'correo_principal' => 'required',
      'grupo_sanguineo' => 'required',
      'path' => 'required',
      'sexo' => 'required',
      'estado_civil' => 'required',
    ]);

    $temp_persona->nombres = $request->nombres;
    $temp_persona->apellido_paterno = $request->apellido_paterno;
    $temp_persona->apellido_materno = $request->apellido_materno;
    $temp_persona->nacionalidad = $request->nacionalidad;
    $temp_persona->fecha_nacimiento = $request->fecha_nacimiento;
    $temp_persona->correo_institucional = $request->correo_institucional;
    $temp_persona->correo_principal = $request->correo_principal;
    $temp_persona->grupo_sanguineo = $request->grupo_sanguineo;
    $temp_persona->sexo = $request->sexo;
    $temp_persona->estado_civil = $request->estado_civil;

    if ($temp_persona->update()) {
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
    return redirect()->back()->with($result);
  }

  public function destroy(TempPersona $temp_persona){
    if ($temp_persona->delete()) {
      $result = ['successMessage' => 'Dependencia eliminada con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo eliminar el Dependencia'];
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
      $temp_persona = TempPersona::withTrashed()->findOrFail($id);
      $temp_persona->restore();
      $result = ['successMessage' => 'Dependencia restaurada con éxito'];
    }
    catch(\Exception $e) {
      $result = ['errorMessage' => 'No se pudo restaurar el Dependencia'];           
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
