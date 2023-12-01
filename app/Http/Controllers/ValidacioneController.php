<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Validacione;
use App\Models\TipoValidacione;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;

class ValidacioneController extends Controller
{

  public function index_specific($validacion_estado)
  {
    $query = Validacione::with("persona", "estado_validacion")
      ->select('*')
      ->where('estado_validacion_id', $validacion_estado);
    if($validacion_estado === 2){
      $query = $query->orderBy('updated_at', 'ASC');
    }
    else {
      $query = $query->orderBy('updated_at', 'DESC');
    }
    $validaciones = $query->get();
    return Inertia::render('Escalafon/Validaciones/Listar', compact('validaciones', 'validacion_estado'));
  }  

  public function index(Request $request)
  {
    //$validaciones = Validacione::with("persona","estado_validacion")->select('*')->get();
    //if(!$request->has('page')){
      //return Inertia::render('Escalafon/Validaciones/Listar', compact('validaciones'));
    //}

    $validaciones = Validacione::with("persona","estado_validacion")
      ->select('*')
      ->where('estado_validacion_id', $request->estado_validacion);
    if($request->estado_validacion === '1'){
      $validaciones = $validaciones->orderBy('updated_at', 'ASC');
    }
    else{
      $validaciones = $validaciones->orderBy('updated_at', 'DESC');
    }

    $query = $validaciones->select("*");

    if ($request->filter){
      try{
        $query = $query->whereHas('persona', function ($query) use($request) {
          $query->whereRaw("CONCAT(nombres,' ',apellido_paterno,' ',apellido_materno) LIKE ?", ['%'.strtoupper($request->filter).'%']);
          //$query->where('apellido_paterno','like','%'.$request->filter.'%')
//->orWhere('apellido_materno','like','%'.$request->filter.'%');
        });
        $query = $query->withTrashed();
      }
      catch(\Exception $e){
        dd($e);
      }
    }

    $sortby = $request->sortby;

    if ($sortby && !empty($sortby)) {                        
      $sortdirection = $request->sortdesc == "true" ? 'desc' : 'asc';
      $query = $query->orderBy($sortby, $sortdirection);
    }
    else {
      //$query = $query->withTrashed();
    }      
    //dd($query->get());

    return $query->paginate($request->size);
  }  

  public function show(Validacione $validacione){
    $validaciones = Validacione::select('*')->get();
    $historial_usuario = new HistorialUsuarioController;
    $historial = new Request;
    $historial_t = array(
      "nombre_tabla" => "validaciones",
      "statement" => "view",
      "element" => $validacione,
    );
    $historial_usuario->store(json_decode(json_encode($historial_t)));
    return Inertia::render('Escalafon/Validaciones/NuevoMostrar', compact('validacione','validaciones'));
  }

  public function create()
  {
    $validacione = null;
    $tipo_validaciones = TipoValidacione::select('*')->get();
    return Inertia::render('Escalafon/Validaciones/NuevoMostrar', compact('validacione', 'tipo_validaciones'));
  }

  public function store(Request $request)
  {
    $input = $request->validate([
    ]);
    $validacione = new Validacione;
    //$validacione->persona_id = $request->pesona_id;
    
    $validacione->persona_id = 1;
    $validacione->estado_validacion_id = 1;

    if ($validacione->save()) {
      $result = ['successMessage' => 'Validacione creada con éxito'];
    $historial_usuario = new HistorialUsuarioController;
    $historial = new Request;
    $historial_t = array(
      "nombre_tabla" => "validaciones",
      "statement" => "insert",
      "element" => $validacione,
    );
    $historial_usuario->store(json_decode(json_encode($historial_t)));
    } else {
      $result = ['errorMessage' => 'No se pudo crear el Validacione'];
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
    return redirect()->route('escalafon.validaciones.index')->with($result);
  }

  public function update(Request $request, Validacione $validacione)
  {
    $input = $request->validate([
      'nombre' => 'required',
      'acronimo' => 'required',
      'short' => 'required',
    ]);

    $validacione->nombre = $request->nombre;
    $validacione->parent_id = $request->parent_id;
    $validacione->acronimo = $request->acronimo;
    $validacione->short = $request->short;

    if ($validacione->update()) {
      $result = ['successMessage' => 'Actualizado con éxito'];
    $historial_usuario = new HistorialUsuarioController;
    $historial = new Request;
    $historial_t = array(
      "nombre_tabla" => "validaciones",
      "statement" => "update",
      "element" => $validacione,
    );
    $historial_usuario->store(json_decode(json_encode($historial_t)));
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
    return redirect()->route('escalafon.validaciones.index')->with($result);
  }

  public function destroy(Validacione $validacione){
    if ($validacione->delete()) {
      $result = ['successMessage' => 'Validacione eliminada con éxito'];
    $historial_usuario = new HistorialUsuarioController;
    $historial = new Request;
    $historial_t = array(
      "nombre_tabla" => "validaciones",
      "statement" => "destroy",
      "element" => $validacione,
    );
    $historial_usuario->store(json_decode(json_encode($historial_t)));
    } else {
      $result = ['errorMessage' => 'No se pudo eliminar el Validacione'];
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
      $validacione = Validacione::withTrashed()->findOrFail($id);
      $validacione->restore();
      $result = ['successMessage' => 'Validacione restaurada con éxito'];
    $historial_usuario = new HistorialUsuarioController;
    $historial = new Request;
    $historial_t = array(
      "nombre_tabla" => "validaciones",
      "statement" => "restore",
      "element" => $validacione,
    );
    $historial_usuario->store(json_decode(json_encode($historial_t)));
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
    }
    catch(\Exception $e) {
      $result = ['errorMessage' => 'No se pudo restaurar el Validacione'];
      \Log::warning('Validacione@restore, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());           
    }        

    return redirect()->back()->with($result);
  }

  public function ValidacionPersonaStore(Persona $persona)
  {
    $input = $request->validate([
    ]);
    $validacione = new Validacione;
    //$validacione->persona_id = $request->pesona_id;
    
    $validacione->persona_id = $persona->id;
    $validacione->estado_validacion_id = 1;

    if ($validacione->save()) {
      $result = ['successMessage' => 'Validacione creada con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo crear el Validacione'];
    }



    //return redirect()->route('escalafon.validaciones.index')->with($result);
  }

  public function InfoValidacionesView(Validacione $validacione)
  {
    $input = $request->validate([
    ]);
    $validacione = new Validacione;
    //$validacione->persona_id = $request->pesona_id;
    
    $validacione->persona_id = $persona->id;
    $validacione->estado_validacion_id = 1;

    if ($validacione->save()) {
      $result = ['successMessage' => 'Validacione creada con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo crear el Validacione'];
    }

    //return redirect()->route('escalafon.validaciones.index')->with($result);
  }

  public function getDirection(){

  }


  public function finalizar(Validacione $validacione){

    $info_validaciones= InfoValidacion::select('*')
      ->where('validacion_id', $info_validacion->validacion_id)
      ->with('tipo_validacion')
      ->orderBy('id', 'ASC')
      ->get();
  }
}
