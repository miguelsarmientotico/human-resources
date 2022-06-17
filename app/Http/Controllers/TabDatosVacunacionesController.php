<?php

namespace App\Http\Controllers;

use App\Models\InfoVacuna;
use App\Models\TempInfoVacuna;
use Illuminate\Http\Request;
use App\Models\Validacione;
use App\Models\InfoValidacion;
use App\Models\TipoValidacione;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;

class TabDatosVacunacionesController extends Controller
{
  public function createTab(){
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

    $info_tempInfoVacunacion = TempInfoVacuna::select('*')
      ->where('info_validacion_id', $info_validacion->id)
      ->orderBy('id', 'ASC')
      ->get();

    $id_persona = Validacione::select('*')
      ->where('id', $info_validaciones[6]->validacion_id)
      ->orderBy('id', 'ASC')
      ->first();

    $infoVacuna = InfoVacuna::select('*')
      ->where('persona_id',  $id_persona->persona_id)
      ->orderBy('id', 'ASC')
      ->get();

    return Inertia::render('Escalafon/TabsValidaciones/TabDatosVacunaciones/index', compact('info_validacion','info_validaciones','info_tempInfoVacunacion','infoVacuna'));
  }

  public function update(){
  }

  public function store(){
  }

  public function deleteTab(){
  }

  public function finalizar(InfoValidacion $info_validacion){
    $temp_info_vacunacion = TempInfoVacuna::select('*')
      ->where('info_validacion_id', $info_validacion->id)
      ->orderBy('id', 'ASC')
      ->get();

  }

}
