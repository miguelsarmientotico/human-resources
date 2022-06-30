<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Validacione;
use App\Models\InfoValidacion;
use App\Models\Persona;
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
    $documento_identidades = DocumentoIdentidad::select('*')
      ->where('persona_id',  $id_persona->persona_id)
      ->with('documento_legajo.archivo','tipo_documento')
      ->orderBy('id', 'ASC')
      ->get();
    $tipo_documento_identidades = TipoDocumento:: select('*') 
      ->orderBy('id', 'ASC')
      ->get();

    return Inertia::render('Escalafon/TabsValidaciones/TabDocumentosIdentidad/index', compact('validacion','info_validacion','info_validaciones','info_tempDocumentoIdentidad','documento_identidades','tipo_documento_identidades'));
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
    $validacion = Validacione::select('*')
      ->where('id', $info_validacion->validacion_id)
      ->with('persona')
      ->first();
    $persona = Persona::select('*')
      ->where('id', $validacion->persona_id)
      ->first();
    $documento_identidades = DocumentoIdentidad::select('*')->where('persona_id', $persona->id)
    ->get();

    $temp_documento_identidades = TempDocumentoIdentidad::select('*')
      ->where('info_validacion_id', $info_validacion->id)
      ->orderBy('id', 'ASC')
      ->get();
    
foreach($documento_identidades as $documento_identidad){
  if ($documento_identidad->delete()) {
    $result = ['successMessage' => 'Dependencia eliminada con éxito'];
  } else {
    $result = ['errorMessage' => 'No se pudo eliminar el Dependencia'];
  }
}

$documento_identidad = new DocumentoIdentidad;
foreach($temp_documento_identidades as $temp_documento_identidad){
  $documento_identidad->tipo_documento_id = $temp_documento_identidad->tipo_documento_id;
  $documento_identidad->numero_documento = $temp_documento_identidad->numero_documento;
  $documento_identidad->fecha_vencimiento = $temp_documento_identidad->fecha_vencimiento;
  if ($documento_identidad->save()) {
    $result = ['successMessage' => 'TempDatoPersonale creada con éxito'];
  } else {
    $result = ['errorMessage' => 'No se pudo crear el TempDatoPersonale'];
  }

}
  }
}
