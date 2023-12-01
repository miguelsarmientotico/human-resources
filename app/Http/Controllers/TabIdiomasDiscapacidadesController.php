<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Validacione;
use App\Models\InfoValidacion;
use App\Models\TipoValidacione;
use App\Models\TempInfoIdioma;
use App\Models\TempInfoDiscapacidad;
use App\Models\Idioma;
use App\Models\InfoIdioma;
use App\Models\InfoDiscapacidad;
use App\Models\Persona;
use App\Models\TipoDiscapacidad;
use App\Models\TipoDocumento;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;

class TabIdiomasDiscapacidadesController extends Controller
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
    $persona = $validacion->persona;

    $info_idiomas = InfoIdioma::select('*')
      ->where('persona_id', $validacion->persona->id)
      ->with('idioma')
      ->orderBy('id','ASC')
      ->get();
    $info_discapacidades = InfoDiscapacidad::select('*')
      ->where('persona_id', $validacion->persona->id)
      ->with('tipo_discapacidad')
      ->orderBy('id','ASC')
      ->get();

    $temp_info_idiomas = TempInfoIdioma::select('*')
      ->where('info_validacion_id', $info_validacion->id)
      ->with('documento_legajo.archivo', 'idioma')
      ->orderBy('id','ASC')
      ->get();
    
    $idiomas = Idioma::select('*')
      ->orderBy('id', 'ASC')
      ->get();

    $temp_info_discapacidades = TempInfoDiscapacidad::select('*')
      ->where('info_validacion_id', $info_validacion->id)
      ->with('documento_legajo.archivo', 'tipo_discapacidad')
      ->orderBy('id','ASC')
      ->get();

    $tipo_discapacidades = TipoDiscapacidad::select('*')
      ->orderBy('id', 'ASC')
      ->get();

    return Inertia::render('Escalafon/TabsValidaciones/TabIdiomasDiscapacidades/index', compact('info_validacion','info_validaciones', 'validacion', 'temp_info_idiomas', 'idiomas', 'temp_info_discapacidades', 'tipo_discapacidades', 'info_idiomas', 'info_discapacidades', 'persona'));
  }

  public function update(InfoValidacion $info_validacion, Request $request){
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
    $validacion = Validacione::select('*')
      ->where('id', $info_validacion->validacion_id)
      ->with('persona')
      ->first();

    $temp_info_idiomas = TempInfoIdioma::select('*')
      ->where('info_validacion_id', $info_validacion->id)
      ->orderBy('id','ASC')
      ->get();
    $temp_info_discapacidades = TempInfoDiscapacidad::select('*')
      ->where('info_validacion_id', $info_validacion->id)
      ->orderBy('id','ASC')
      ->get();

    $info_idiomas = InfoIdioma::select('*')
      ->where('persona_id', $validacion->persona->id)
      ->orderBy('id','ASC')
      ->get();
    $info_discapacidades = InfoDiscapacidad::select('*')
      ->where('persona_id', $validacion->persona->id)
      ->orderBy('id','ASC')
      ->get();
    $index = 0 ;
    foreach($info_idiomas as $info_idioma){
      //if(array_key_exists($index, $temp_info_idiomas)){
      if(isset($temp_info_idiomas[$index])){
        $info_idioma->persona_id = $validacion->persona->id;
        $info_idioma->nivel_conversacion = $temp_info_idiomas[$index]->nivel_conversacion;
        $info_idioma->nivel_escritura = $temp_info_idiomas[$index]->nivel_escritura;
        $info_idioma->documento_legajo_id = $temp_info_idiomas[$index]->documento_legajo_id;
        $info_idioma->es_principal = $temp_info_idiomas[$index]->es_principal;
        $info_idioma->idioma_id = $temp_info_idiomas[$index]->idioma_id;
        if ($info_idioma->update()) {
          $result = ['successMessage' => 'Dependencia eliminada con éxito'];
        } else {
          $result = ['errorMessage' => 'No se pudo eliminar el Dependencia'];
        }
      }
      else{
        if ($info_idioma->delete()) {
          $result = ['successMessage' => 'Dependencia eliminada con éxito'];
        } else {
          $result = ['errorMessage' => 'No se pudo eliminar el Dependencia'];
        }
      }
      $index++;
    }

    $info_idioma = new InfoIdioma;
    //while(array_key_exists($index, $temp_info_idiomas)){
    while(isset($temp_info_idiomas[$index])){
      $info_idioma->persona_id = $validacion->persona->id;
      $info_idioma->nivel_conversacion = $temp_info_idiomas[$index]->nivel_conversacion;
      $info_idioma->nivel_escritura = $temp_info_idiomas[$index]->nivel_escritura;
      $info_idioma->documento_legajo_id = $temp_info_idiomas[$index]->documento_legajo_id;;
      $info_idioma->es_principal = $temp_info_idiomas[$index]->es_principal;
      $info_idioma->idioma_id = $temp_info_idiomas[$index]->idioma_id;
      if ($info_idioma->save()) {
        $result = ['successMessage' => 'TempDatoPersonale creada con éxito'];
      } else {
        $result = ['errorMessage' => 'No se pudo crear el TempDatoPersonale'];
      }
      $index++;
    }

    $index = 0 ;
    foreach($info_discapacidades as $info_discapacidad){
      //if(array_key_exists($index, $temp_info_discapacidades)){
      if(isset($temp_info_discapacidades[$index])){
        $info_discapacidad->persona_id = $validacion->persona->id;
        $info_discapacidad->tipo_discapacidad_id = $temp_info_discapacidades[$index]->tipo_discapacidad_id;
        $info_discapacidad->documento_legajo_id = $temp_info_discapacidades[$index]->documento_legajo_id;
        if ($info_discapacidad->update()) {
          $result = ['successMessage' => 'Dependencia eliminada con éxito'];
        } else {
          $result = ['errorMessage' => 'No se pudo eliminar el Dependencia'];
        }
      }
      else{
        if ($info_discapacidad->delete()) {
          $result = ['successMessage' => 'Dependencia eliminada con éxito'];
        } else {
          $result = ['errorMessage' => 'No se pudo eliminar el Dependencia'];
        }
      }
      $index++;
    }

    $info_discapacidad = new InfoDiscapacidad();
    //while(array_key_exists($index, $temp_info_discapacidades)){
    while(isset($temp_info_discapacidades[$index])){
      $info_discapacidad->persona_id = $validacion->persona->id;
      $info_discapacidad->tipo_discapacidad_id = $temp_info_discapacidades[$index]->tipo_discapacidad_id;
      $info_discapacidad->documento_legajo_id = $temp_info_discapacidades[$index]->documento_legajo_id;
      if ($info_discapacidad->save()) {
        $result = ['successMessage' => 'TempDatoPersonale creada con éxito'];
      } else {
        $result = ['errorMessage' => 'No se pudo crear el TempDatoPersonale'];
      }
      $index++;
    }
  }

}
