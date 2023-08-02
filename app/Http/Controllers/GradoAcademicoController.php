<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Grado;
use App\Models\GradoAcademico;
use App\Models\GradoEstudios;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;

class GradoAcademicoController extends Controller
{
  public function buscarGradTipo()
  {
      $tipo_grad = Grado::select('id as value', 'descripcion as text')->get(); 
      return $tipo_grad;
  }
  public function buscarGradAcademicoTipo()
  {
      $tipo_grad = GradoAcademico::select('id as value', 'descripcion as text')->get(); 
      \Log::info("grado  academico".$tipo_grad);
      return $tipo_grad;
  }
    //
  public function index(Request $request)
  {
    if(!$request->has('page')){
      return Inertia::render('Escalafon/TipoGradosAcademicos/Listar');
    }

    $query = GradoAcademico::where('descripcion', 'like', '%' . $request->filter . '%')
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

  public function show(GradoAcademico $grado){
    // $historial_usuario = new HistorialUsuarioController;
    // $historial = new Request;
    // $historial_t = array(
    //   "nombre_tabla" => "grados",
    //   "statement" => "view",
    //   "element" => $grado,
    // );
    // $historial_usuario->store(json_decode(json_encode($historial_t)));
    return Inertia::render('Escalafon/TipoGradosAcademicos/NuevoMostrar', compact('grado'));
  }

  public function create()
  {
    $grado = null;
    return Inertia::render('Escalafon/TipoGradosAcademicos/NuevoMostrar', compact('grado'));
  }

  public function store(Request $request)
  {
    $input = $request->validate([
      'descripcion' => 'required',
    ]);

    $grado = new GradoAcademico;
    $grado->descripcion = $request->descripcion;

    if ($grado->save()) {
      $result = ['successMessage' => 'Grado Academico creado con éxito'];
    // $historial_usuario = new HistorialUsuarioController;
    // $historial = new Request;
    // $historial_t = array(
    //   "nombre_tabla" => "grados",
    //   "statement" => "insert",
    //   "element" => $grado,
    // );
    //$historial_usuario->store(json_decode(json_encode($historial_t)));
    } else {
      $result = ['errorMessage' => 'No se pudo crear el Grado Academico'];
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
    return redirect()->route('escalafon.grados_academicos.index')->with($result);
  }

  public function update(Request $request, GradoAcademico $grado)
  {
    $input = $request->validate([
      'descripcion' => 'required',
    ]);

    $grado->descripcion = $request->descripcion;

    if ($grado->update()) {
      $result = ['successMessage' => 'Actualizado con éxito'];
    // $historial_usuario = new HistorialUsuarioController;
    // $historial = new Request;
    // $historial_t = array(
    //   "nombre_tabla" => "grados",
    //   "statement" => "update",
    //   "element" => $grado,
    // );
    //$historial_usuario->store(json_decode(json_encode($historial_t)));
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
    return redirect()->route('escalafon.grados_academicos.index')->with($result);
  }

  public function destroy(GradoAcademico $grado){
    if ($grado->delete()) {
      $result = ['successMessage' => 'Grado Academico eliminado con éxito'];
    // $historial_usuario = new HistorialUsuarioController;
    // $historial = new Request;
    // $historial_t = array(
    //   "nombre_tabla" => "grados",
    //   "statement" => "destroy",
    //   "element" => $grado,
    // );
    $historial_usuario->store(json_decode(json_encode($historial_t)));
    } else {
      $result = ['errorMessage' => 'No se pudo eliminar el Grado Academico'];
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
      $grado = GradoAcademico::withTrashed()->findOrFail($id);
      $grado->restore();
      $result = ['successMessage' => 'Grado restaurado con éxito'];
    // $historial_usuario = new HistorialUsuarioController;
    // $historial = new Request;
    // $historial_t = array(
    //   "nombre_tabla" => "grados",
    //   "statement" => "restore",
    //   "element" => $grado,
    // );
    // $historial_usuario->store(json_decode(json_encode($historial_t)));
    }
    catch(\Exception $e) {
      $result = ['errorMessage' => 'No se pudo restaurar el Grado Academico'];
      \Log::warning('GradoAcademicoController@restore, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());           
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
