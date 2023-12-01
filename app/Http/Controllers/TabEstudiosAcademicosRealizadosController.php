<?php

namespace App\Http\Controllers;

use App\Models\Estudio;
use Illuminate\Http\Request;
use App\Models\Validacione;
use App\Models\InfoValidacion;
use App\Models\TipoValidacione;
use App\Models\TempEstudio;
use App\Models\Grado;
use App\Models\GradoEstudios;
use App\Models\TempGradoEstudio;
use App\Models\Institucion;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;

class TabEstudiosAcademicosRealizadosController extends Controller
{
  public function createTab(){
    return Inertia::render('Escalafon/Validaciones/NuevoMostrar', compact('validacione','validaciones'));
  }

  public function showTab(InfoValidacion $info_validacion){

    //$info_validacion = InfoValidacion::select('*')
      //->where('validacion_id', $info_validacion->validacion_id)
      //->where('tipo_validacion_id', 8)
      //->with('tipo_validacion')
      //->orderBy('id', 'ASC')
      //->first();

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

    $estudios = GradoEstudios::select('*') 
      ->where('persona_id', $validacion->persona->id)
      ->with('grado','institucion', 'documento_legajo.archivo')
      ->get();

    $temp_estudios = TempGradoEstudio::select('*') 
      ->where('info_validacion_id', $info_validacion->id)
      ->with('grado','institucion', 'documento_legajo.archivo')
      ->get();

    $grados = GradoEstudios::select('*')
      ->orderBy('id', 'ASC')
      ->get();

    $instituciones = Institucion::select('*')
      ->orderBy('id', 'ASC')
      ->get();

    return Inertia::render('Escalafon/TabsValidaciones/TabDatosEstudiosAcademicos/index', compact('info_validaciones', 'info_validacion', 'validacion', 'temp_estudios', 'grados', 'instituciones', 'estudios', 'persona'));
  }

  public function update(){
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

    $estudios = GradoEstudios::select('*')
      ->where('persona_id', $id_persona->persona_id)
      ->orderBy('id', 'ASC')
      ->get();

    $temp_estudios = TempGradoEstudio::select('*')
      ->where('info_validacion_id', $info_validacion->id)
      ->with('documento_legajo.archivo','grado')
      ->with('documento_legajo.archivo','institucion')
      ->orderBy('id', 'ASC')
      ->get();

    // \Log::info("estudios: ".$estudios);
    // \Log::info("temp_estudios: ".$temp_estudios);

    $estudio=collect([]);
    foreach($temp_estudios as $temp_estudio){
      //try{
        //dd($estudios->contains('grado_id',$temp_estudio->grado->id));
      //}
      //catch(\Exception $e){
        //dd('error '.$e->getMessage());
      //}

      if($estudios->contains('grado_id',$temp_estudio->grado_id)
        && $estudios->contains('fecha_obtencion',$temp_estudio->fecha_obtencion)
        && $estudios->contains('institucion_id',$temp_estudio->institucion_id)
      ){
        $estudio = $estudios
        ->where('grado_id', '==', $temp_estudio->grado_id)
        ->where('fecha_obtencion', '==', $temp_estudio->fecha_obtencion)
        ->where('institucion_id', '==', $temp_estudio->institucion_id)->first();
   
        $estudio->persona_id = $temp_estudio->persona_id;
        $estudio->escuela_grado = $temp_estudio->escuela_grado;
        $estudio->institucion_id = $temp_estudio->institucion_id;
        $estudio->fecha_obtencion = $temp_estudio->fecha_obtencion;
        $estudio->validado_sunedu = $temp_estudio->validado_sunedu;
        $estudio->documento_legajo_id = $temp_estudio->documento_legajo_id;
        \Log::info("Estudios Actualizados ". $estudio);
        $estudio->update();

      }else{
        $estudio = new GradoEstudios;
        $estudio->grado_id = $temp_estudio->grado_id;
        $estudio->persona_id = $temp_estudio->persona_id;
        $estudio->escuela_grado = $temp_estudio->escuela_grado;
        $estudio->institucion_id = $temp_estudio->institucion_id;
        $estudio->fecha_obtencion = $temp_estudio->fecha_obtencion;
        $estudio->validado_sunedu = $temp_estudio->validado_sunedu;
        $estudio->documento_legajo_id = $temp_estudio->documento_legajo_id;
        $estudio->save();
        \Log::info("Creados". $estudio);
      }
    }

  }

}
