<?php

namespace App\Http\Controllers\Admin;

use App\Models\InfoVacuna;
use App\Models\TempInfoVacuna;
use App\Models\TempInfoCv;
use Illuminate\Http\Request;
use App\Models\Validacione;
use App\Models\InfoValidacion;
use App\Models\TipoVacuna;
use App\Models\TipoValidacione;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;

class TabInfoCvController extends Controller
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

    $temp_info_cvs = TempInfoCv::where('info_validacion_id', $info_validacion->id)
      ->with('temp_cv_exp_docencias', 'temp_cv_exp_cargos', 'temp_cv_exp_externas', 'temp_cv_exp_reconocimientos', 'temp_cv_exp_publicaciones', 'temp_cv_exp_evento_profesionales', 'temp_cv_exp_evento_sociales', 'temp_cv_exp_actividad_servicios', 'temp_cv_exp_reg_profesionales', 'temp_cv_exp_membresias')
      ->first();

    return Inertia::render('Escalafon/TabsValidaciones/TabCurriculums/index', compact('info_validacion','info_validaciones', 'validacion', 'temp_info_cvs'));
  }

  public function update(){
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

    $temp_info_vacunas = TempInfoVacuna::select('*')
      ->where('info_validacion_id', $info_validacion->id)
      ->get();
    $info_vacunas = InfoVacuna::select('*')
    ->where('persona_id', $validacion->persona->id)
    ->get();

    $index = 0 ;
    foreach($info_vacunas as $info_vacuna){
      if(isset($temp_info_vacunas[$index])){
        $info_vacuna->persona_id = $validacion->persona->id;
        $info_vacuna->tipo_vacuna_id = $temp_info_vacunas[$index]->tipo_vacuna_id;
        $info_vacuna->fecha_vacuna = $temp_info_vacunas[$index]->fecha_vacuna;
        $info_vacuna->numero_dosis = $temp_info_vacunas[$index]->numero_dosis;
        $info_vacuna->fabricante_lote = $temp_info_vacunas[$index]->fabricante_lote;
        $info_vacuna->lugar_direccion = $temp_info_vacunas[$index]->lugar_direccion;
        $info_vacuna->documento_legajo_id = $temp_info_vacunas[$index]->documento_legajo_id;
        if ($info_vacuna->update()) {
          $result = ['successMessage' => 'Dependencia eliminada con éxito'];
        } else {
          $result = ['errorMessage' => 'No se pudo eliminar el Dependencia'];
        }
      }
      else{
        if ($info_vacuna->delete()) {
          $result = ['successMessage' => 'Dependencia eliminada con éxito'];
        } else {
          $result = ['errorMessage' => 'No se pudo eliminar el Dependencia'];
        }
      }
      $index++;
    }

    $info_vacuna = new InfoVacuna();
    while(isset($temp_info_vacunas[$index])){
      $info_vacuna->persona_id = $validacion->persona->id;
      $info_vacuna->tipo_vacuna_id = $temp_info_vacunas[$index]->tipo_vacuna_id;
      $info_vacuna->fecha_vacuna = $temp_info_vacunas[$index]->fecha_vacuna;
      $info_vacuna->numero_dosis = $temp_info_vacunas[$index]->numero_dosis;
      $info_vacuna->fabricante_lote = $temp_info_vacunas[$index]->fabricante_lote;
      $info_vacuna->lugar_direccion = $temp_info_vacunas[$index]->lugar_direccion;
      $info_vacuna->documento_legajo_id = $temp_info_vacunas[$index]->documento_legajo_id;
      if ($info_vacuna->save()) {
        $result = ['successMessage' => 'TempDatoPersonale creada con éxito'];
      } else {
        $result = ['errorMessage' => 'No se pudo crear el TempDatoPersonale'];
      }
      $index++;
    }
  }

}
