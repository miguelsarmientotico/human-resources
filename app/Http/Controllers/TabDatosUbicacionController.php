<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Validacione;
use App\Models\InfoValidacion;
use App\Models\TempInfoDireccion;
use App\Models\TipoValidacione;
use App\Models\Ubigeo;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;

class TabDatosUbicacionController extends Controller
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

    $temp_direccion_N= TempInfoDireccion::select('*')
      ->where('info_validacion_id', $info_validacion->id)
      ->where('tipo','N')
      ->orderBy('id', 'ASC')
      ->first();
    $temp_direccion_U= TempInfoDireccion::select('*')
      ->where('info_validacion_id', $info_validacion->id)
      ->where('tipo','U')
      ->orderBy('id', 'ASC')
      ->first();
    $temp_direccion_D= TempInfoDireccion::select('*')
      ->where('info_validacion_id', $info_validacion->id)
      ->where('tipo','D')
      ->orderBy('id', 'ASC')
      ->first();

    $ubigeos = Ubigeo::select('id', 'pais', 'dpto', 'prov', 'dist', 'description', 'flag_upda', 'ubigeo', 'parent_id' )->get();

    return Inertia::render('Escalafon/TabsValidaciones/TabDatosUbicacion/index', compact('validacion','info_validacion','info_validaciones','temp_direccion_N','temp_direccion_U','temp_direccion_D','ubigeos'));
  }

  public function update(){
  }

  public function store(){
  }

  public function deleteTab(){
  }

  public function finalizar(InfoValidacion $info_validacion){
    $temp_info_direccion= TempInfoDireccion::select('*')
      ->where('info_validacion_id', $info_validacion->id)
      ->orderBy('id', 'ASC')
      ->get();
  }

}
