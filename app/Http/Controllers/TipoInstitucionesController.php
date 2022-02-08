<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TipoInstituciones;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;

class TipoInstitucionesController extends Controller
{
    //
  public function index(Request $request)
  {
    if(!$request->has('page')){
      return Inertia::render('Admin/General/TipoInstitucion/Listar');
    }

    $query = TipoInstituciones::where('descripcion', 'like', '%' . $request->filter . '%')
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

  public function show(TipoInstituciones $tipoinstitucion){
    return Inertia::render('Admin/UsuariosSistema/Listar', compact('tipoinstitucion'));
  }

  public function create()
  {
    $tipoinstitucion = null;
    return Inertia::render('Admin/UsuariosSistema/NuevoMostrar', compact('tipoinstitucion'));
  }

  public function store(Request $request)
  {
    $input = $request->validate([
      'descripcion' => 'required',
    ]);

    $tipoinstitucion = new TipoInstituciones;
    $tipoinstitucion->descripcion = $request->descripcion;

    if ($tipoinstitucion->save()) {
      $result = ['successMessage' => 'Usuario creada con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo crear el usuario'];
    }

    return redirect()->route('general.tipoinstituciones.index')->with($result);
  }

  public function update(Request $request, TipoInstituciones $tipoinstitucion)
  {
    $input = $request->validate([
      'descripcion' => 'required',
    ]);

    $tipoinstitucion->descripcion = $request->descripcion;

    if ($tipoinstitucion->update()) {
      $result = ['successMessage' => 'Actualizado con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo actualizar'];
    }

    return redirect()->route('general.tipoinstituciones.index')->with($result);
  }

  public function destroy(TipoInstituciones $tipoinstitucion){
    if ($tipoinstitucion->delete()) {
      $result = ['successMessage' => 'Area eliminada con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo eliminar el Area'];
    }

    return redirect()->back()->with($result);
  }

  public function restore($id) 
  {                   
    try {
      $tipoinstitucion = TipoInstituciones::withTrashed()->findOrFail($id);
      $tipoinstitucion->restore();
      $result = ['successMessage' => 'Area restaurada con éxito'];
    }
    catch(\Exception $e) {
      $result = ['errorMessage' => 'No se pudo restaurar el area'];
      \Log::warning('TipoInstitucionesController@restore, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());           
    }        

    return redirect()->back()->with($result);
  }
}
