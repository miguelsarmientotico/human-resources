<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PersonalRegistro;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;

class PersonalRegistroController extends Controller
{
    //
  public function index(Request $request)
  {
    if(!$request->has('page')){
      return Inertia::render('Escalafon/PersonalRegistros/Listar');
    }

    $query = PersonalRegistro::where('persona_id', 'like', '%' . $request->filter . '%')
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

  public function show(PersonalRegistro $personal_registro){
    return Inertia::render('Escalafon/PersonalRegistros/NuevoMostrar', compact('personal_registro'));
  }

  public function create()
  {
    $personal_registro = null;
    return Inertia::render('Escalafon/PersonalRegistros/NuevoMostrar', compact('personal_registro'));
  }

  public function store(Request $request)
  {
    $input = $request->validate([
      'persona_id' => 'required',
      'info_idioma_id' => 'required',
      'info_discapacidades_id' => 'required',
      'info_licencia_id' => 'required',
      'info_reconocimiento_id' => 'required',
    ]);

    $personal_registro = new PersonalRegistro;
    $personal_registro->persona_id = $request->persona_id;
    $personal_registro->info_idioma_id = $request->info_idioma_id;
    $personal_registro->info_discapacidades_id = $request->info_discapacidades_id;
    $personal_registro->info_licencia_id = $request->info_licencia_id;
    $personal_registro->info_reconocimiento_id = $request->info_reconocimiento_id;

    if ($personal_registro->save()) {
      $result = ['successMessage' => 'Usuario creada con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo crear el usuario'];
    }

    return redirect()->route('escalafon.personal_registros.index')->with($result);
  }

  public function update(Request $request, PersonalRegistro $personal_registro)
  {
    $input = $request->validate([
      'persona_id' => 'required',
      'info_idioma_id' => 'required',
      'info_discapacidades_id' => 'required',
      'info_licencia_id' => 'required',
      'info_reconocimiento_id' => 'required',
    ]);

    $personal_registro->persona_id = $request->persona_id;
    $personal_registro->info_idioma_id = $request->info_idioma_id;
    $personal_registro->info_discapacidades_id = $request->info_discapacidades_id;
    $personal_registro->info_licencia_id = $request->info_licencia_id;
    $personal_registro->info_reconocimiento_id = $request->info_reconocimiento_id;

    if ($personal_registro->update()) {
      $result = ['successMessage' => 'Actualizado con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo actualizar'];
    }

    return redirect()->route('escalafon.personal_registros.index')->with($result);
  }

  public function destroy(PersonalRegistro $personal_registro){
    if ($personal_registro->delete()) {
      $result = ['successMessage' => 'Area eliminada con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo eliminar el Area'];
    }

    return redirect()->back()->with($result);
  }

  public function restore($id) 
  {                   
    try {
      $personal_registro = PersonalRegistro::withTrashed()->findOrFail($id);
      $personal_registro->restore();
      $result = ['successMessage' => 'Area restaurada con éxito'];
    }
    catch(\Exception $e) {
      $result = ['errorMessage' => 'No se pudo restaurar el area'];
      \Log::warning('PersonalRegistroController@restore, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());           
    }        

    return redirect()->back()->with($result);
  }
}
