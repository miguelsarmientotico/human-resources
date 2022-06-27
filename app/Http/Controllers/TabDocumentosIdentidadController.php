<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Validacione;
use App\Models\InfoValidacion;
use App\Models\TipoValidacione;
use App\Models\TempDocumentoIdentidad;
use App\Models\DocumentoIdentidad;
use App\Models\TipoDocumento;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;

class TabDocumentosIdentidadController extends Controller
{
  public function createTab(){

  }

  public function showTab(InfoValidacion $info_validacion){

    //2013
    $info_validaciones= InfoValidacion::select('*')
      ->where('validacion_id', $info_validacion->validacion_id)
      ->with('tipo_validacion')
      ->orderBy('id', 'ASC')
      ->get();

    $validacion= Validacione::select('*')
      ->where('id', $info_validacion->validacion_id)
      ->with('persona')
      ->first();
    
    $info_tempDocumentoIdentidad= TempDocumentoIdentidad::select('*')
      ->where('info_validacion_id', $info_validacion->id)
      ->with('documento_legajo.archivo','tipo_documento')
      ->orderBy('id', 'ASC')
      ->get();

    $id_persona = Validacione::select('*')
      ->where('id', $info_validaciones[0]->validacion_id)
      ->orderBy('id', 'ASC')
      ->first();
    $documentoIdentidad = DocumentoIdentidad::select('*')
      ->where('persona_id',  $id_persona->persona_id)
      ->orderBy('id', 'ASC')
      ->get();
    $tipo_documento_identidades = TipoDocumento:: select('*') 
      ->orderBy('id', 'ASC')
      ->get();

    return Inertia::render('Escalafon/TabsValidaciones/TabDocumentosIdentidad/index', compact('validacion','info_validacion','info_validaciones','info_tempDocumentoIdentidad','documentoIdentidad','tipo_documento_identidades'));
  }

  public function update(InfoValidacion $info_validacion, Request $request){




    $newData = $request->all();
    $form = json_decode($newData['vacunaForm']);

  }
  public function actualizarDocumento(InfoValidacion $info_validacion, Request $request )
  {

    // foreach ($request as $key => $detalle) {
    //   \Log::info("aaa".$detalle);
    // }
    // $newData = $request->all();
    // $form = json_decode($newData['documento']);
    // \Log::info("2_".$form);
  }
  public function store(){
  }

  public function deleteTab(){
  }

  public function finalizar(InfoValidacion $info_validacion){

    $info_validaciones= InfoValidacion::select('*')
      ->where('validacion_id', $info_validacion->validacion_id)
      ->with('tipo_validacion')
      ->orderBy('id', 'ASC')
      ->get();

    $id_persona = Validacione::select('*')
      ->where('id', $info_validaciones[0]->validacion_id)
      ->orderBy('id', 'ASC')
      ->first();

    $documentoIdentidad = DocumentoIdentidad::select('*')
      ->where('persona_id', $id_persona->persona_id)
      ->orderBy('id', 'ASC')
      ->get();

    $info_tempDocumentoIdentidad= TempDocumentoIdentidad::select('*')
      ->where('info_validacion_id', $info_validacion->id)
      ->with('documento_legajo.archivo','tipo_documento')
      ->orderBy('id', 'ASC')
      ->get();

    // \Log::info("info_validacion: ".$info_validacion);
    // \Log::info("id_persona: ".$id_persona);
    // \Log::info("documentoIdentidad: ".$documentoIdentidad);
    // \Log::info("info_tempDocumentoIdentidad: ".$info_tempDocumentoIdentidad);

  }
}
