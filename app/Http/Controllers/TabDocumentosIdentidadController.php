<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Validacione;
use App\Models\InfoValidacion;
use App\Models\TipoValidacione;
use App\Models\TempDocumentoIdentidad;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;

class TabDocumentosIdentidadController extends Controller
{
  public function createTab
(){
  }

  public function showTab(InfoValidacion $info_validacion){
    $info_validaciones= InfoValidacion::select('*')
      ->where('validacion_id', $info_validacion->validacion_id)
      ->with('tipo_validacion')
      ->orderBy('id', 'ASC')
      ->get();

    $temp_documento_identidades = TempDocumentoIdentidad::select('*')
      ->where('info_validacion_id', $info_validacion->id)
      ->orderBy('id', 'ASC')
      ->get();

    return Inertia::render('Escalafon/TabsValidaciones/TabDocumentosIdentidad/index', compact(
      'info_validacion', 
      'info_validaciones', 
      'temp_documento_identidades'
    ));
  }

  public function update(){
  }

  public function store(){
  }

  public function deleteTab(){
  }

}
