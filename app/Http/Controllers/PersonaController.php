<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Persona;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;

class PersonaController extends Controller
{
    //
  public function index(Request $request)
  {
    if(!$request->has('page')){
      return Inertia::render('Escalafon/Personas/Listar');
    }

    $query = Persona::where('apellido_paterno', 'like', '%' . $request->filter . '%')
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

  public function show(Persona $persona){
    return Inertia::render('Escalafon/Personas/NuevoMostrar', compact('persona'));
  }

  public function create()
  {
    $persona = null;
    return Inertia::render('Escalafon/Personas/NuevoMostrar', compact('persona'));
  }

  public function store(Request $request)
  {
    $input = $request->validate([
      'documento_identidad_id' => 'required',
      'nombres' => 'required',
      'apellido_paterno' => 'required',
      'apellido_materno' => 'required',
      'info_direccion_id' => 'required',
      'nacionalidad' => 'required',
      'sexo' => 'required',
      'edad' => 'required',
      'correo_insitucional' => 'required',
      'correo_principal' => 'required',
      'telefono' => 'required',
      'celular' => 'required',
      'estado_civil' => 'required',
      'grupo_sanguineo' => 'required',
      'fecha_nacimiento' => 'required',
    ]);

    $persona = new Persona;
    $persona->documento_identidad_id = $request->documento_identidad_id;
    $persona->nombres = $request->nombres;
    $persona->apellido_paterno = $request->apellido_paterno;
    $persona->apellido_materno = $request->apellido_materno;
    $persona->info_direccion_id = $request->info_direccion_id;
    $persona->nacionalidad = $request->nacionalidad;
    $persona->sexo = $request->sexo;
    $persona->edad = $request->edad;
    $persona->correo_insitucional = $request->correo_insitucional;
    $persona->correo_principal = $request->correo_principal;
    $persona->telefono = $request->telefono;
    $persona->celular = $request->celular;
    $persona->estado_civil = $request->estado_civil;
    $persona->grupo_sanguineo = $request->grupo_sanguineo;
    $persona->fecha_nacimiento = $request->fecha_nacimiento;

    if ($persona->save()) {
      $result = ['successMessage' => 'Usuario creada con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo crear el usuario'];
    }

    return redirect()->route('escalafon.personas.index')->with($result);
  }

  public function update(Request $request, Persona $persona)
  {
    $input = $request->validate([
      'documento_identidad_id' => 'required',
      'nombres' => 'required',
      'apellido_paterno' => 'required',
      'apellido_materno' => 'required',
      'info_direccion_id' => 'required',
      'nacionalidad' => 'required',
      'sexo' => 'required',
      'edad' => 'required',
      'correo_insitucional' => 'required',
      'correo_principal' => 'required',
      'telefono' => 'required',
      'celular' => 'required',
      'estado_civil' => 'required',
      'grupo_sanguineo' => 'required',
      'fecha_nacimiento' => 'required',
    ]);

    $persona->documento_identidad_id = $request->documento_identidad_id;
    $persona->nombres = $request->nombres;
    $persona->apellido_paterno = $request->apellido_paterno;
    $persona->apellido_materno = $request->apellido_materno;
    $persona->info_direccion_id = $request->info_direccion_id;
    $persona->nacionalidad = $request->nacionalidad;
    $persona->sexo = $request->sexo;
    $persona->edad = $request->edad;
    $persona->correo_insitucional = $request->correo_insitucional;
    $persona->correo_principal = $request->correo_principal;
    $persona->telefono = $request->telefono;
    $persona->celular = $request->celular;
    $persona->estado_civil = $request->estado_civil;
    $persona->grupo_sanguineo = $request->grupo_sanguineo;
    $persona->fecha_nacimiento = $request->fecha_nacimiento;

    if ($persona->update()) {
      $result = ['successMessage' => 'Actualizado con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo actualizar'];
    }

    return redirect()->route('escalafon.personas.index')->with($result);
  }

  public function destroy(Persona $persona){
    if ($persona->delete()) {
      $result = ['successMessage' => 'Area eliminada con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo eliminar el Area'];
    }

    return redirect()->back()->with($result);
  }

  public function restore($id) 
  {                   
    try {
      $persona = Persona::withTrashed()->findOrFail($id);
      $persona->restore();
      $result = ['successMessage' => 'Area restaurada con éxito'];
    }
    catch(\Exception $e) {
      $result = ['errorMessage' => 'No se pudo restaurar el area'];
      \Log::warning('PersonaController@restore, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());           
    }        

    return redirect()->back()->with($result);
  }
}
