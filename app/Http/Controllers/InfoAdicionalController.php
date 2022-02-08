<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\InfoAdicional;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;

class InfoAdicionalController extends Controller
{
    //
  public function index(Request $request)
  {
    if(!$request->has('page')){
      return Inertia::render('Admin/UsuariosSistema/Listar');
    }

    $query = InfoAdicional::where('fecha_nacimiento', 'like', '%' . $request->filter . '%')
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

  public function show(InfoAdicional $info_adicional){
    return Inertia::render('Admin/UsuariosSistema/Listar', compact('info_adicional'));
  }

  public function create()
  {
    $info_adicional = null;
    return Inertia::render('Admin/UsuariosSistema/NuevoMostrar', compact('info_adicional'));
  }

  public function store(Request $request)
  {
    $input = $request->validate([
      'ubigeo_id' => 'required',
      'pais_nacimiento' => 'required',
      'fecha_nacimiento' => 'required',
      'pais_domicilio' => 'required',
      'direccion_domicilio' => 'required',
      'referencia_domicilio' => 'required',
      'referencia_ubicacion' => 'required',
    ]);

    $info_adicional = new InfoAdicional;
    $info_adicional->ubigeo_id = $request->ubigeo_id;
    $info_adicional->pais_nacimiento = $request->pais_nacimiento;
    $info_adicional->fecha_nacimiento = $request->fecha_nacimiento;
    $info_adicional->pais_domicilio = $request->pais_domicilio;
    $info_adicional->direccion_domicilio = $request->direccion_domicilio;
    $info_adicional->referencia_domicilio = $request->referencia_domicilio;
    $info_adicional->referencia_ubicacion = $request->referencia_ubicacion;

    if ($info_adicional->save()) {
      $result = ['successMessage' => 'Usuario creada con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo crear el usuario'];
    }

    return redirect()->route('admin.info_adicional.index')->with($result);
  }

  public function update(Request $request, InfoAdicional $info_adicional)
  {
    $input = $request->validate([
      'ubigeo_id' => 'required',
      'pais_nacimiento' => 'required',
      'fecha_nacimiento' => 'required',
      'pais_domicilio' => 'required',
      'direccion_domicilio' => 'required',
      'referencia_domicilio' => 'required',
      'referencia_ubicacion' => 'required',
    ]);

    $info_adicional->ubigeo_id = $request->ubigeo_id;
    $info_adicional->pais_nacimiento = $request->pais_nacimiento;
    $info_adicional->fecha_nacimiento = $request->fecha_nacimiento;
    $info_adicional->pais_domicilio = $request->pais_domicilio;
    $info_adicional->direccion_domicilio = $request->direccion_domicilio;
    $info_adicional->referencia_domicilio = $request->referencia_domicilio;
    $info_adicional->referencia_ubicacion = $request->referencia_ubicacion;

    if ($info_adicional->update()) {
      $result = ['successMessage' => 'Actualizado con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo actualizar'];
    }

    return redirect()->route('admin.info_adicional.index')->with($result);
  }

  public function destroy(InfoAdicional $info_adicional){
    if ($info_adicional->delete()) {
      $result = ['successMessage' => 'Area eliminada con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo eliminar el Area'];
    }

    return redirect()->back()->with($result);
  }

  public function restore($id) 
  {                   
    try {
      $info_adicional = InfoAdicional::withTrashed()->findOrFail($id);
      $info_adicional->restore();
      $result = ['successMessage' => 'Area restaurada con éxito'];
    }
    catch(\Exception $e) {
      $result = ['errorMessage' => 'No se pudo restaurar el area'];
      \Log::warning('InfoAdicionalController@restore, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());           
    }        

    return redirect()->back()->with($result);
  }
}
