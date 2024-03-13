<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Grado;
use App\Models\GradoAcademico;
use App\Models\GradoEstudios;
use App\Models\Estudio;
use App\Models\TempEstudio;
use App\Models\TempGradoEstudio;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;
use PhpParser\Node\Stmt\Break_;

class GradoController extends Controller
{
  public function buscarGrados(Request $request)
  {
   

      $tipo_grado = Grado::select('descripcion as value', 'descripcion as text')
      ->where("id","<",12) 
      ->where("id","!=",11)
      ->where("id","!=",10)
      ->where("id","!=",7)->get();
      \Log::info("El tipo de grado es ".$tipo_grado);
      return $tipo_grado;
  }
  public function buscarGradTipo(Request $request)
  {
      // $tipo_grad = Grado::select('id as value', 'descripcion as text')
      // ->where("id","<=",6)
      // ->get(); 
      // return $tipo_grad;

      $newData = $request->all();
      
      $form = json_decode($newData['estudioForm']);


      $grado_seleccionado = Estudio::select('grados.id  as value')
      ->join("grados","grados.id","estudios.grado_id")
      ->where("estudios.persona_id","=",$form->persona_id)  
      ->where("grados.id","!=",$form->grado_id)
      ->get();

      $tipo_grado = Grado::select('id as value', 'descripcion as text')
      ->where("id","<",12) 
      ->where("id","!=",11)
      ->where("id","!=",10)
      ->where("id","!=",8)
      ->where("id","!=",9)
      ->where("id","!=",7)->get();
      //  ->whereNotIn('id',$grado_seleccionado)->get();
      
      return $tipo_grado;
  }

  public function buscarGradTipoTemp(Request $request)
  {
    $newData = $request->all();
      
    // $form = json_decode($newData['estudioForm']);
    // $estudio_seleccionado_temp = TempEstudio::select('grado_id as value')
    // ->where('temp_info_estudios.temp_persona_id',"=",$form->persona_id)
    // ->where('grado_id',"!=",$form->grado_id)
    // ->get();
    $tipo_disc = Grado::select('id as value', 'descripcion as text')
    ->where("id","<",12) 
    ->where("id","!=",11)
    ->where("id","!=",10)
    ->where("id","!=",8)
    ->where("id","!=",9)
    ->where("id","!=",7)->get();
    // ->whereNotIn('id',$estudio_seleccionado_temp)->get();
    return $tipo_disc;
  }

  public function buscarRequisitoGrado(Request $request)
  {
    $newData = $request->all();
    $respuesta_requisito = [];
    $isResponse="false";
    $mensaje="";
    $form = json_decode($newData['estudioForm']);
    \Log::info("Persona ".$form->persona_id);
  
    switch($form->grado_id){
      case 7 :
        $isResponse = "true";
        break;
      case 8 : // (8)Titulo , requisito (7) Bachiller 
        $respuesta_requisito = TempGradoEstudio::select('grado_id as value')
        ->where('temp_info_grado_estudios.temp_persona_id',"=",$form->persona_id)
        ->where('temp_info_grado_estudios.grado_id',"=",7)
        ->get();
        $isResponse = ($respuesta_requisito->count() > 0 )? "true" : "false";
        $mensaje = " BACHILLER";
        break;
      case 9 : // (9)Segunda esp. , requisito (8) titulo 
        $respuesta_requisito = TempGradoEstudio::select('grado_id as value')
        ->where('temp_info_grado_estudios.temp_persona_id',"=",$form->persona_id)
        ->where('temp_info_grado_estudios.grado_id',"=",8)
        ->get();
        $isResponse = ($respuesta_requisito->count() > 0 )? "true" : "false";
        $mensaje = " TITULO";
        break;
      default:
        $isResponse="true";
        break;
    }
        $result = ['mensaje' => $mensaje,'isResponse'=>$isResponse];

        return response()->json(['mensaje' => $mensaje,'isResponse'=>$isResponse]);
    
    
   
    // $estudio_seleccionado_temp = TempEstudio::select('grado_id as value')
    // ->where('temp_info_estudios.temp_persona_id',"=",$form->persona_id)
    // ->where('grado_id',"!=",$form->grado_id)
    // ->get();
    // $tipo_disc = Grado::select('id as value', 'descripcion as text')
    // ->where("id","<",12) 
    // ->where("id","!=",11)
    // ->where("id","!=",10)
    // ->where("id","!=",8)
    // ->where("id","!=",9)
    // ->where("id","!=",7)->get();
    // // ->whereNotIn('id',$estudio_seleccionado_temp)->get();
    // return $tipo_disc;
  }

  public function buscarGradAcademicoTipo(Request $request)
  {
     \Log::info("entreee");
    // $newData = $request->all();
      
    // $form = json_decode($newData['estudioForm']);


    // $grado_seleccionado = GradoEstudios::select('grados.id  as value')
    // ->join("grados","grados.id","grado_estudios.grado_id")
    // ->where("grado_estudios.persona_id","=",$form->persona_id)  
    // ->where("grados.id","!=",$form->grado_id)
    // ->get();
    // \Log::info("Mi grados es ".$grado_seleccionado);
    $tipo_grado = Grado::select('id as value', 'descripcion as text')
    ->where("id",">=",7)->get();
    // ->whereNotIn('id',$grado_seleccionado)->get();
    
    return $tipo_grado;
  }
  public function buscarGradAcademicoTipoTemp(Request $request)
  {
    // $newData = $request->all();
    // \Log::info("entreee");
    // $form = json_decode($newData['estudioForm']);
    // $estudio_seleccionado_temp = TempGradoEstudio::select('grado_id as value')
    // ->where('temp_info_grado_estudios.temp_persona_id',"=",$form->persona_id)
    // ->where('grado_id',"!=",$form->grado_id)
    // ->get();
    $tipo_disc = GradoAcademico::select('id as value', 'descripcion as text')
    ->where("id",">=",7)
    ->get();

    // ->whereNotIn('id',$estudio_seleccionado_temp)->get();
    return $tipo_disc;
  }
    //
  public function index(Request $request)
  {
    if(!$request->has('page')){
      return Inertia::render('Escalafon/Grados/Listar');
    }

    $query = Grado::where('descripcion', 'like', '%' . $request->filter . '%')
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

  public function show(Grado $grado){
    $historial_usuario = new HistorialUsuarioController;
    $historial = new Request;
    $historial_t = array(
      "nombre_tabla" => "grados",
      "statement" => "view",
      "element" => $grado,
    );
    $historial_usuario->store(json_decode(json_encode($historial_t)));
    return Inertia::render('Escalafon/Grados/NuevoMostrar', compact('grado'));
  }

  public function create()
  {
    $grado = null;
    return Inertia::render('Escalafon/Grados/NuevoMostrar', compact('grado'));
  }

  public function store(Request $request)
  {
    $input = $request->validate([
      'descripcion' => 'required',
    ]);

    $grado = new Grado;
    $grado->descripcion = $request->descripcion;

    if ($grado->save()) {
      $result = ['successMessage' => 'Grado creado con éxito'];
    $historial_usuario = new HistorialUsuarioController;
    $historial = new Request;
    $historial_t = array(
      "nombre_tabla" => "grados",
      "statement" => "insert",
      "element" => $grado,
    );
    $historial_usuario->store(json_decode(json_encode($historial_t)));
    } else {
      $result = ['errorMessage' => 'No se pudo crear el Grado'];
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
    return redirect()->route('escalafon.grados.index')->with($result);
  }

  public function update(Request $request, Grado $grado)
  {
    $input = $request->validate([
      'descripcion' => 'required',
    ]);

    $grado->descripcion = $request->descripcion;

    if ($grado->update()) {
      $result = ['successMessage' => 'Actualizado con éxito'];
    $historial_usuario = new HistorialUsuarioController;
    $historial = new Request;
    $historial_t = array(
      "nombre_tabla" => "grados",
      "statement" => "update",
      "element" => $grado,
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
    return redirect()->route('escalafon.grados.index')->with($result);
  }

  public function destroy(Grado $grado){
    if ($grado->delete()) {
      $result = ['successMessage' => 'Grado eliminado con éxito'];
    $historial_usuario = new HistorialUsuarioController;
    $historial = new Request;
    $historial_t = array(
      "nombre_tabla" => "grados",
      "statement" => "destroy",
      "element" => $grado,
    );
    $historial_usuario->store(json_decode(json_encode($historial_t)));
    } else {
      $result = ['errorMessage' => 'No se pudo eliminar el Grado'];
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
      $grado = Grado::withTrashed()->findOrFail($id);
      $grado->restore();
      $result = ['successMessage' => 'Grado restaurado con éxito'];
    $historial_usuario = new HistorialUsuarioController;
    $historial = new Request;
    $historial_t = array(
      "nombre_tabla" => "grados",
      "statement" => "restore",
      "element" => $grado,
    );
    $historial_usuario->store(json_decode(json_encode($historial_t)));
    }
    catch(\Exception $e) {
      $result = ['errorMessage' => 'No se pudo restaurar el Grado'];
      \Log::warning('GradoController@restore, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());           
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
