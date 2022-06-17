<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Validacione;
use App\Models\InfoValidacion;
use App\Models\TipoValidacione;
use App\Models\TempInfoFamiliar;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;

class TabDatosFamiliaresController extends Controller
{
  public function createTab
(){
    return Inertia::render('Escalafon/Validaciones/NuevoMostrar', compact('validacione','validaciones'));
  }

  public function showTab(InfoValidacion $info_validacion){

    $info_validaciones= InfoValidacion::select('*')
      ->where('validacion_id', $info_validacion->validacion_id)
      ->with('tipo_validacion')
      ->orderBy('id', 'ASC')
      ->get();
    $validacion= Validacione::select('*')
      ->where('id', $info_validacion->validacion_id)
      ->with('persona')
      ->first();
    $temp_info_familiares = TempInfoFamiliar::select('*')
      ->where('info_validacion_id', $info_validacion->id)
      ->get();

    //temp datos familiares -> info validacion
    return Inertia::render('Escalafon/TabsValidaciones/TabDatosFamiliares/index', compact('validacion','info_validaciones', 'info_validacion', 'temp_info_familiares'));
  }

  public function update(){
  }

  public function store(){
  }

  public function deleteTab(){
  }

  public function finalizar(InfoValidacion $info_validacion){
  }

}
