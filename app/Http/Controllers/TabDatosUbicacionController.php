<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Validacione;
use App\Models\InfoValidacion;
use App\Models\TempInfoDireccion;
use App\Models\TipoValidacione;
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

    // $ubicaciones= TempInfoDireccion::select('*')
    //   ->where('info_validacion_id', $info_validacion->id)
    //   ->with('ubigeo_info')
    //   ->orderBy('id', 'ASC')
    //   ->get();

    $ubicaciones = TempInfoDireccion::join('ubigeos as u', 'u.id', 'temp_info_direcciones.ubigeo_id')
      ->select('temp_info_direcciones.*', 'u.*')
      ->where('info_validacion_id', $info_validacion->id)
      ->get();
    foreach($ubicaciones as $u)
    {
            if($u->ubigeo_info->parent_id != null){
                $u->distrito = $u->ubigeo_info->id;
                $u->provincia = $u->ubigeo_info->ubigeo_parent->id;
                $u->departamento = $u->ubigeo_info->ubigeo_parent->ubigeo_parent->id;
                $u->pais = $u->ubigeo_info->ubigeo_parent->ubigeo_parent->ubigeo_parent->description;
            } else {
                $u->pais = $u->ubigeo_info->description;
            }
    }
    \Log::info("N".$temp_direccion_N);
    \Log::info("U".$temp_direccion_U);
    \Log::info("D".$temp_direccion_D);


    return Inertia::render('Escalafon/TabsValidaciones/TabDatosUbicacion/index', compact('validacion','info_validacion','info_validaciones','temp_direccion_N','temp_direccion_U','temp_direccion_D','ubicaciones'));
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
      ->where('tipo','N')
      ->orderBy('id', 'ASC')
      ->get();
  }

}
