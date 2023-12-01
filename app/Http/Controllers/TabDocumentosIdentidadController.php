<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Validacione;
use App\Models\InfoValidacion;
use App\Models\Persona;
use App\Models\TipoValidacione;
use App\Models\TempDocumentoIdentidad;
use App\Models\DocumentoIdentidad;
use App\Models\TempPersona;
use App\Models\TipoDocumento;
use App\Models\TipoDocumentoLegajo;
use App\Models\DocumentoLegajo;
use App\Models\Archivo;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;
use PHPUnit\Framework\Constraint\Count;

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
    $persona = $validacion->persona;
    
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

    return Inertia::render('Escalafon/TabsValidaciones/TabDocumentosIdentidad/index', compact('validacion','info_validacion','info_validaciones','info_tempDocumentoIdentidad','documento_identidades','tipo_documento_identidades', 'persona'));
  }

  public function update(InfoValidacion $info_validacion, Request $request){




    $newData = $request->all();
    $form = json_decode($newData['vacunaForm']);

  }
  public function actualizarDocumento(InfoValidacion $info_validacion, Request $request )
  {

  }
  public function store(){
  }

  public function deleteTab(){
  }

  public function finalizar(InfoValidacion $info_validacion){

    try{
      $info_validacion->observacion = null;
      $info_validacion->update();
    }
    catch(\Exception $e){
    }
   
    $info_validaciones= InfoValidacion::select('*')
      ->where('validacion_id', $info_validacion->validacion_id)
      ->with('tipo_validacion')
      ->orderBy('id', 'ASC')
      ->get();

    $id_persona = Validacione::select('*')
      ->where('id', $info_validaciones[0]->validacion_id)
      ->orderBy('id', 'ASC')
      ->first();
    // \Log::info("persona ".$id_persona);
    $documentoIdentidad = DocumentoIdentidad::select('*')
      ->where('persona_id', $id_persona->persona_id)
      ->orderBy('id', 'ASC')
      ->get();

    $info_tempDocumentoIdentidad= TempDocumentoIdentidad::select('*')
      ->where('info_validacion_id', $info_validacion->id)
      ->with('documento_legajo.archivo','tipo_documento')
      ->orderBy('id', 'ASC')
      ->get();
    //$id_documento = $info_tempDocumentoIdentidad->pluck('tipo_documento')->pluck('id')->all();

    \Log::info("Temp Documento Identidad ".$info_tempDocumentoIdentidad);
    $docIdentidad=collect([]);
    foreach($info_tempDocumentoIdentidad as $temp_identidad){

      if($documentoIdentidad->contains('tipo_documento_id',$temp_identidad->tipo_documento->id)){

        $docIdentidad = $documentoIdentidad->firstWhere('tipo_documento_id', '==', $temp_identidad->tipo_documento->id);
        $docIdentidad->documento_legajo_id = $temp_identidad->documento_legajo_id;
        $docIdentidad->numero_documento = $temp_identidad->numero_documento;
        $docIdentidad->persona_id = $temp_identidad->persona_id;
        $docIdentidad->fecha_vencimiento = $temp_identidad->fecha_vencimiento;
        $docIdentidad->es_principal = $temp_identidad->es_principal;
        $docIdentidad->servicio_militar = $temp_identidad->servicio_militar;
        $docIdentidad->arma_militar = $temp_identidad->arma_militar;
        $docIdentidad->clase_militar = $temp_identidad->clase_militar;
        $docIdentidad->grado_militar = $temp_identidad->grado_militar;
        $docIdentidad->categoria_licencia = $temp_identidad->categoria_licencia;
        $docIdentidad->update();
        \Log::info("Actualizado");

      }else{
        $documento_identidad = new DocumentoIdentidad;
        $documento_identidad->tipo_documento_id = $temp_identidad->tipo_documento_id;
        $documento_identidad->documento_legajo_id = $temp_identidad->documento_legajo_id;
        $documento_identidad->numero_documento = $temp_identidad->numero_documento;
        $documento_identidad->persona_id = $temp_identidad->persona_id;
        $documento_identidad->fecha_vencimiento = $temp_identidad->fecha_vencimiento;
        $documento_identidad->es_principal = $temp_identidad->es_principal;
        $documento_identidad->servicio_militar = $temp_identidad->servicio_militar;
        $documento_identidad->arma_militar = $temp_identidad->arma_militar;
        $documento_identidad->clase_militar = $temp_identidad->clase_militar;
        $documento_identidad->grado_militar = $temp_identidad->grado_militar;
        $documento_identidad->categoria_licencia = $temp_identidad->categoria_licencia;
        $documento_identidad->save();
        \Log::info("Guardado");
      }
    }
  }
}
