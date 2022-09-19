<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\InfoValidacione;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;

class InfoValidacioneController extends Controller
{
  public function index(Request $request)
  {
    $info_validaciones = InfoValidacione::select('*')->get();
    if(!$request->has('page')){
      return Inertia::render('Escalafon/InfoValidaciones/Listar', compact('info_validaciones'));
    }

    $query = InfoValidacione::where('id', 'like', '%' . $request->filter . '%')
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

  public function show(InfoValidacione $info_validacione){
    //dd($validacione);
    $info_validaciones = InfoValidacione::select('*')->get();
    return Inertia::render('Escalafon/InfoValidaciones/NuevoMostrar', compact('info_validacione','info_validaciones'));
  }

  public function create()
  {
    $info_validacione = null;
    $info_validaciones = InfoValidacione::select('*')->get();
    return Inertia::render('Escalafon/InfoValidaciones/NuevoMostrar', compact('info_validacione', 'info_validaciones'));
  }

  public function store(Request $request)
  {
    //dd($request);
    $input = $request->validate([
    ]);

    $info_validacione = new InfoValidacione;
    //$validacione->persona_id = $request->pesona_id;
    $info_validacione->persona_id = 1;
    $info_validacione->estado_validacion_id = 1;

    if ($info_validacione->save()) {
      $result = ['successMessage' => 'InfoValidacione creada con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo crear el InfoValidacione'];
    }

    return redirect()->route('escalafon.info_validaciones.index')->with($result);
  }

  public function update(Request $request, InfoValidacione $info_validacione)
  {
    $input = $request->validate([
      'nombre' => 'required',
      'acronimo' => 'required',
      'short' => 'required',
    ]);

    $info_validacione->nombre = $request->nombre;
    $info_validacione->parent_id = $request->parent_id;
    $info_validacione->acronimo = $request->acronimo;
    $info_validacione->short = $request->short;

    if ($info_validacione->update()) {
      $result = ['successMessage' => 'Actualizado con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo actualizar'];
    }

    return redirect()->route('escalafon.info_validaciones.index')->with($result);
  }

  public function destroy(InfoValidacione $info_validacione){
    if ($info_validacione->delete()) {
      $result = ['successMessage' => 'InfoValidacione eliminada con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo eliminar el InfoValidacione'];
    }

    return redirect()->back()->with($result);
  }

  public function restore($id) 
  {                   
    try {
      $info_validacione = InfoValidacione::withTrashed()->findOrFail($id);
      $info_validacione->restore();
      $result = ['successMessage' => 'InfoValidacione restaurada con éxito'];
    }
    catch(\Exception $e) {
      $result = ['errorMessage' => 'No se pudo restaurar el InfoValidacione'];
      \Log::warning('InfoValidacione@restore, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());           
    }        

    return redirect()->back()->with($result);
  }
}
