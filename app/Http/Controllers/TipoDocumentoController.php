<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TipoDocumento;
use App\Models\TempDocumentoIdentidad;
use App\Models\TempPersona;
use App\Models\DocumentoIdentidad;
use App\Models\Persona;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;

class TipoDocumentoController extends Controller
{
  public function buscarDocuTipo(Request $request)
  {
      $newData = $request->all();
   
      $form = json_decode($newData['documentoForm']);
      // \Log::info("seleccion documento ".$form->tipo_documento_id);
      // \Log::info("id  persona ".$form->persona_id);

      // select tipo_documentos.id ,tipo_documentos.descripcion from documento_identidades 
      // inner join tipo_documentos on  tipo_documentos.id = documento_identidades.tipo_documento_id
      // where persona_id = 8159 and tipo_documentos.id !=1

      $documento_seleccionado = DocumentoIdentidad::select('tipo_documentos.id as value')
      ->join("tipo_documentos","tipo_documentos.id","documento_identidades.tipo_documento_id")
      ->where("persona_id","=",$form->persona_id)
      ->where("tipo_documentos.id","!=",$form->tipo_documento_id)
      ->get();
      \Log::info("documentos seleccionados ".$documento_seleccionado);

      $tipo_docs = TipoDocumento::select('id as value', 'descripcion as text')
      ->whereNotIn('id',$documento_seleccionado)->get();
      return $tipo_docs;
  }
  public function buscaGeneralDocuTipo(TipoDocumento $documento)
  {
      // if($documento->id!=null){
        $tipo_docs = TipoDocumento::select('id as value', 'descripcion as text')
      ->where('id',$documento->id)
      ->first();
      //}
      
      // \Log::info("oli ".$tipo_docs);

      return $tipo_docs;
  }
  public function buscarDocuTipoTemp(TempPersona $persona)
  {
    \Log::info("persona".$persona);
      $temp_tipo_docs = TempDocumentoIdentidad::select('tipo_documento_id as value')
      ->where('temp_persona_id',$persona->id)->get();
      \Log::info("temp tipo documento".$temp_tipo_docs);
      $tipo_docs = TipoDocumento::select('id as value', 'descripcion as text')
      ->whereNotIn('id',$temp_tipo_docs)->get();
      \Log::info("documento".$tipo_docs);

      return $tipo_docs;
  }

  public function index(Request $request)
  {
    if(!$request->has('page')){
      return Inertia::render('Escalafon/TipoDocumentos/Listar');
    }

    $query = TipoDocumento::where('descripcion', 'like', '%' . $request->filter . '%')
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

  public function show(TipoDocumento $tipo_documento){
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
    return Inertia::render('Escalafon/TipoDocumentos/NuevoMostrar', compact('tipo_documento'));
  }

  public function create()
  {
    $tipo_documento = null;
    return Inertia::render('Escalafon/TipoDocumentos/NuevoMostrar', compact('tipo_documento'));
  }

  public function store(Request $request)
  {
    $input = $request->validate([
      'descripcion' => 'required',
    ]);

    $tipo_documento = new TipoDocumento;
    $tipo_documento->descripcion = $request->descripcion;

    if ($tipo_documento->save()) {
      $result = ['successMessage' => 'Tipo de Documento creado con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo crear el Tipo de Documento'];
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
    return redirect()->route('escalafon.tipo_documentos.index')->with($result);
  }

  public function update(Request $request, TipoDocumento $tipo_documento)
  {
    $input = $request->validate([
      'descripcion' => 'required',
    ]);

    $tipo_documento->descripcion = $request->descripcion;

    if ($tipo_documento->update()) {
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
    return redirect()->route('escalafon.tipo_documentos.index')->with($result);
  }

  public function destroy(TipoDocumento $tipo_documento){
    if ($tipo_documento->delete()) {
      $result = ['successMessage' => 'Tipo de Documento eliminado con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo eliminar el Tipo de Documento'];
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
      $tipo_documento = TipoDocumento::withTrashed()->findOrFail($id);
      $tipo_documento->restore();
      $result = ['successMessage' => 'Tipo de Documento restaurado con éxito'];
    }
    catch(\Exception $e) {
      $result = ['errorMessage' => 'No se pudo restaurar el Tipo de Documento'];
      \Log::warning('TipoDocumentoController@restore, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());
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
