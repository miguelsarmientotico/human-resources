<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TipoInstitucion;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;

class TipoInstitucionController extends Controller
{
    //
  public function index(Request $request)
  {
    if(!$request->has('page')){
      return Inertia::render('Admin/General/TipoInstitucion/Listar');
    }

    $query = TipoInstitucion::where('descripcion', 'like', '%' . $request->filter . '%')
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

  public function show(TipoInstitucion $tipo_institucion){
    return Inertia::render('Admin/UsuariosSistema/Listar', compact('tipo_institucion'));
  }

  public function create()
  {
    $tipo_institucion = null;
    return Inertia::render('Admin/UsuariosSistema/NuevoMostrar', compact('tipo_institucion'));
  }

  public function store(Request $request)
  {
    $input = $request->validate([
      'descripcion' => 'required',
    ]);

    $tipo_institucion = new TipoInstitucion;
    $tipo_institucion->descripcion = $request->descripcion;

    if ($tipo_institucion->save()) {
      $result = ['successMessage' => 'Usuario creada con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo crear el usuario'];
    }

    return redirect()->route('general.tipo_instituciones.index')->with($result);
  }

  public function update(Request $request, TipoInstitucion $tipo_institucion)
  {
    $input = $request->validate([
      'descripcion' => 'required',
    ]);

    $tipo_institucion->descripcion = $request->descripcion;

    if ($tipo_institucion->update()) {
      $result = ['successMessage' => 'Actualizado con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo actualizar'];
    }

    return redirect()->route('general.tipo_instituciones.index')->with($result);
  }

  public function destroy(TipoInstitucion $tipo_institucion){
    if ($tipo_institucion->delete()) {
      $result = ['successMessage' => 'Area eliminada con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo eliminar el Area'];
    }

    return redirect()->back()->with($result);
  }

  public function restore($id) 
  {                   
    try {
      $tipo_institucion = TipoInstitucion::withTrashed()->findOrFail($id);
      $tipo_institucion->restore();
      $result = ['successMessage' => 'Area restaurada con éxito'];
    }
    catch(\Exception $e) {
      $result = ['errorMessage' => 'No se pudo restaurar el area'];
      \Log::warning('TipoInstitucionController@restore, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());           
    }        

    return redirect()->back()->with($result);
  }
}
