<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TempDatoPersonale;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;

class TempDatoPersonaleController extends Controller
{
  public function index(Request $request)
  {
    $temp_dato_personales = TempDatoPersonale::select('id', 'nombre')->get();
    if(!$request->has('page')){
      return Inertia::render('Escalafon/TempDatoPersonales/Listar', compact('temp_dato_personales'));
    }

    $query = TempDatoPersonale::where('nombre', 'like', '%' . $request->filter . '%')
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

  public function show(TempDatoPersonale $temp_dato_personale){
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
    $temp_dato_personales = TempDatoPersonale::select('id', 'nombre')->get();
    return Inertia::render('Escalafon/TempDatoPersonales/NuevoMostrar', compact('temp_dato_personale','temp_dato_personales'));
  }

  public function create()
  {
    $temp_dato_personale = null;
    $temp_dato_personales = TempDatoPersonale::select('*')->get();
    return Inertia::render('Escalafon/TempDatoPersonales/NuevoMostrar', compact('temp_dato_personale', 'temp_dato_personales'));
  }

  public function store(Request $request)
  {

    $input = $request->validate([
      'nombre' => 'required',
      'acronimo' => 'required',
      'short' => 'required',
    ]);

    $temp_dato_personale = new TempDatoPersonale;
    $temp_dato_personale->nombre = $request->nombre;
    $temp_dato_personale->parent_id = $request->parent_id;
    $temp_dato_personale->acronimo = $request->acronimo;
    $temp_dato_personale->short = $request->short;

    if ($temp_dato_personale->save()) {
      $result = ['successMessage' => 'TempDatoPersonale creada con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo crear el TempDatoPersonale'];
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
    return redirect()->route('escalafon.temp_dato_personales.index')->with($result);
  }

  public function update(Request $request, TempDatoPersonale $temp_dato_personale)
  {
    $input = $request->validate([
      'nombre' => 'required',
      'acronimo' => 'required',
      'short' => 'required',
    ]);

    $temp_dato_personale->nombre = $request->nombre;
    $temp_dato_personale->parent_id = $request->parent_id;
    $temp_dato_personale->acronimo = $request->acronimo;
    $temp_dato_personale->short = $request->short;

    if ($temp_dato_personale->update()) {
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
    return redirect()->route('escalafon.temp_dato_personales.index')->with($result);
  }

  public function destroy(TempDatoPersonale $temp_dato_personale){
    if ($temp_dato_personale->delete()) {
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
      $temp_dato_personale = TempDatoPersonale::withTrashed()->findOrFail($id);
      $temp_dato_personale->restore();
      $result = ['successMessage' => 'Dependencia restaurada con éxito'];
    }
    catch(\Exception $e) {
      $result = ['errorMessage' => 'No se pudo restaurar el TempDatoPersonale'];
         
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
  public function especific($id)
  {
    switch ($id) {
  case 1:
    return Inertia::render('Escalafon/TempDatoPersonales/NuevoMostrar');
    break;
  case 2:
    return Inertia::render('Escalafon/TempDatoPersonales/NuevoMostrar 2');
    break;
  case 3:
    return Inertia::render('Escalafon/TempDatoPersonales/NuevoMostrar 3');
    break;
  case 4:
    return Inertia::render('Escalafon/TempDatoPersonales/NuevoMostrar 4');
    break;
  case 5:
    return Inertia::render('Escalafon/TempDatoPersonales/NuevoMostrar 5');
    break;
  case 6:
    return Inertia::render('Escalafon/TempDatoPersonales/NuevoMostrar 6');
    break;
  case 7:
    return Inertia::render('Escalafon/TempDatoPersonales/NuevoMostrar 7');
    break;
  case 8:
    return Inertia::render('Escalafon/TempDatoPersonales/NuevoMostrar 8');
    break;
  case 9:
    return Inertia::render('Escalafon/TempDatoPersonales/NuevoMostrar 9');
    break;
  default:
    return Inertia::render('Escalafon/TempDatoPersonales/NuevoMostrar');
}
  }
}
