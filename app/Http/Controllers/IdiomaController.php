<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TempPersona;
use App\Models\TempInfoIdioma;
use App\Models\Idioma;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;

class IdiomaController extends Controller
{

  
  public function buscarIdioTipo()
  {
      $tipo_idio = Idioma::select('id as value', 'descripcion as text')->get(); 
      return $tipo_idio;
  }
  public function buscarGeneralIdioTipo(Idioma $idioma)
  {
    \Log::info("esto es nuevo ".$idioma);
     $tipo_idio = Idioma::select('id as value', 'descripcion as text')
    ->where('id',$idioma->id)
    ->first();
   
      return $tipo_idio;
  }

  public function buscarIdiomaTipoTemp(TempPersona $persona)
  {
      $temp_tipo_idioma= TempInfoIdioma::select('idioma_id as value')
      ->where('temp_persona_id',$persona->id)->get();
      $tipo_idioma = Idioma::select('id as value', 'descripcion as text')
      ->whereNotIn('id', $temp_tipo_idioma)->get();
      return $tipo_idioma;
  }
    //
  public function index(Request $request)
  {
    if(!$request->has('page')){
      return Inertia::render('Escalafon/Idiomas/Listar');
    }

    $query = Idioma::where('descripcion', 'like', '%' . $request->filter . '%')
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

  public function show(Idioma $idioma){
    $historial_usuario = new HistorialUsuarioController;
    $historial = new Request;
    $historial_t = array(
      "nombre_tabla" => "idiomas",
      "statement" => "view",
      "element" => $idioma,
    );
    $historial_usuario->store(json_decode(json_encode($historial_t)));
    return Inertia::render('Escalafon/Idiomas/NuevoMostrar', compact('idioma'));
  }

  public function create()
  {
    $idioma = null;
    return Inertia::render('Escalafon/Idiomas/NuevoMostrar', compact('idioma'));
  }

  public function store(Request $request)
  {
    $input = $request->validate([
      'descripcion' => 'required',
    ]);

    $idioma = new Idioma;
    $idioma->descripcion = $request->descripcion;

    if ($idioma->save()) {
      $result = ['successMessage' => 'Idioma creado con éxito'];
    $historial_usuario = new HistorialUsuarioController;
    $historial = new Request;
    $historial_t = array(
      "nombre_tabla" => "idiomas",
      "statement" => "insert",
      "element" => $idioma,
    );
    $historial_usuario->store(json_decode(json_encode($historial_t)));
    } else {
      $result = ['errorMessage' => 'No se pudo crear el Idioma'];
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
    return redirect()->route('escalafon.idiomas.index')->with($result);
  }

  public function update(Request $request, Idioma $idioma)
  {
    $input = $request->validate([
      'descripcion' => 'required',
    ]);

    $idioma->descripcion = $request->descripcion;

    if ($idioma->update()) {
      $result = ['successMessage' => 'Actualizado con éxito'];
    $historial_usuario = new HistorialUsuarioController;
    $historial = new Request;
    $historial_t = array(
      "nombre_tabla" => "idiomas",
      "statement" => "update",
      "element" => $idioma,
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
    return redirect()->route('escalafon.idiomas.index')->with($result);
  }

  public function destroy(Idioma $idioma){
    if ($idioma->delete()) {
      $result = ['successMessage' => 'Idioma eliminado con éxito'];
    $historial_usuario = new HistorialUsuarioController;
    $historial = new Request;
    $historial_t = array(
      "nombre_tabla" => "idiomas",
      "statement" => "destroy",
      "element" => $idioma,
    );
    $historial_usuario->store(json_decode(json_encode($historial_t)));
    } else {
      $result = ['errorMessage' => 'No se pudo eliminar el Idioma'];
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
      $idioma = Idioma::withTrashed()->findOrFail($id);
      $idioma->restore();
      $result = ['successMessage' => 'Idioma restaurado con éxito'];
    $historial_usuario = new HistorialUsuarioController;
    $historial = new Request;
    $historial_t = array(
      "nombre_tabla" => "idiomas",
      "statement" => "restore",
      "element" => $idioma,
    );
    $historial_usuario->store(json_decode(json_encode($historial_t)));
    }
    catch(\Exception $e) {
      $result = ['errorMessage' => 'No se pudo restaurar el Idioma'];
      \Log::warning('IdiomaController@restore, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());           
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
