<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\UsersValidacionesAtencione;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;

class UsersValidacionesAtencioneController extends Controller
{
  public function index(Request $request)
  {
    $dependencias = UsersValidacionesAtencione::select('id', 'nombre')->get();
    if(!$request->has('page')){
      return Inertia::render('Escalafon/Dependencias/Listar', compact('dependencias'));
    }

    $query = UsersValidacionesAtencione::where('nombre', 'like', '%' . $request->filter . '%')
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

  public function show(UsersValidacionesAtencione $dependencia){
    //dd($dependencia);
    $dependencias = UsersValidacionesAtencione::select('id', 'nombre')->get();
    return Inertia::render('Escalafon/Dependencias/NuevoMostrar', compact('dependencia','dependencias'));
  }

  public function create()
  {
    $dependencia = null;
    $dependencias = UsersValidacionesAtencione::select('id', 'nombre')->get();
    return Inertia::render('Escalafon/Dependencias/NuevoMostrar', compact('dependencia', 'dependencias'));
  }

  public function store(Request $request)
  {

    $input = $request->validate([
      'nombre' => 'required',
      'acronimo' => 'required',
      'short' => 'required',
    ]);

    $dependencia = new UsersValidacionesAtencione;
    $dependencia->nombre = $request->nombre;
    $dependencia->parent_id = $request->parent_id;
    $dependencia->acronimo = $request->acronimo;
    $dependencia->short = $request->short;

    if ($dependencia->save()) {
      $result = ['successMessage' => 'UsersValidacionesAtencione creada con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo crear el UsersValidacionesAtencione'];
    }

    return redirect()->route('escalafon.dependencias.index')->with($result);
  }

  public function update(Request $request, UsersValidacionesAtencione $dependencia)
  {
    $input = $request->validate([
      'nombre' => 'required',
      'acronimo' => 'required',
      'short' => 'required',
    ]);

    $dependencia->nombre = $request->nombre;
    $dependencia->parent_id = $request->parent_id;
    $dependencia->acronimo = $request->acronimo;
    $dependencia->short = $request->short;

    if ($dependencia->update()) {
      $result = ['successMessage' => 'Actualizado con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo actualizar'];
    }

    return redirect()->route('escalafon.dependencias.index')->with($result);
  }

  public function destroy(UsersValidacionesAtencione $dependencia){
    if ($dependencia->delete()) {
      $result = ['successMessage' => 'UsersValidacionesAtencione eliminada con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo eliminar el UsersValidacionesAtencione'];
    }

    return redirect()->back()->with($result);
  }

  public function restore($id) 
  {                   
    try {
      $dependencia = UsersValidacionesAtencione::withTrashed()->findOrFail($id);
      $dependencia->restore();
      $result = ['successMessage' => 'UsersValidacionesAtencione restaurada con éxito'];
    }
    catch(\Exception $e) {
      $result = ['errorMessage' => 'No se pudo restaurar el UsersValidacionesAtencione'];
      \Log::warning('UsersValidacionesAtencione@restore, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());           
    }        

    return redirect()->back()->with($result);
  }

  public function uservalidacionatendionstore(Request $request)
  {
    $input = $request->validate([
    ]);

    $dependencia = new UsersValidacionesAtencione;
    $dependencia->nombre = $request->nombre;
    $dependencia->parent_id = $request->parent_id;
    $dependencia->acronimo = $request->acronimo;
    $dependencia->short = $request->short;

    if ($dependencia->save()) {
      $result = ['successMessage' => 'UsersValidacionesAtencione creada con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo crear el UsersValidacionesAtencione'];
    }

    return redirect()->route('escalafon.dependencias.index')->with($result);
  }
}
