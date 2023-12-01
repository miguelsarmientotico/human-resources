<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Validacione;
use App\Models\InfoValidacion;
use App\Models\TipoValidacione;
use App\Models\TempInfoFamiliar;
use Inertia\Inertia;
use App\Models\TempInfoDireccion;
use App\Models\TempInfoNumero;
use App\Models\Familia;
use App\Models\InfoDireccion;
use App\Models\InfoNumeros;
use App\Models\Ubigeo;
use App\Models\Persona;
use App\Models\TempPersona;
use Illuminate\Support\Facades\Hash;

class TabDatosFamiliaresController extends Controller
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
    $persona = $validacion->persona;
    $temp_info_familiares = TempInfoFamiliar::with('tipo_familia')->join('temp_personas as p', 'p.id', 'temp_info_familiares.familiar_persona_id')
      ->select('temp_info_familiares.*', 'p.*')
      ->where('temp_info_familiares.titular_persona_id', $validacion->persona_id)
      ->where('temp_info_familiares.tipo_familiar_id', '!=', 9)
      //->with('tipo_familiar')
      ->orderBy('temp_info_familiares.id', 'ASC')
      ->get();

    $direccion_familiares = TempInfoDireccion::whereIn('persona_id', $temp_info_familiares->pluck('familiar_persona_id'))->get();

    foreach( $direccion_familiares as $i => $df ) {
      $numero_familiares = TempInfoNumero::where('persona_id', $df->persona_id)->first();

      $temp_info_familiares[$i]->ubigeo_id = $df->ubigeo_id;
      $temp_info_familiares[$i]->direccion = $df->direccion;
      $temp_info_familiares[$i]->referencia =$df->referencia;

      if($numero_familiares != null){
          $temp_info_familiares[$i]->numero_id = $numero_familiares->id;
          $temp_info_familiares[$i]->numero = $numero_familiares->numero;
          $temp_info_familiares[$i]->descripcion = $numero_familiares->descripcion;
          $temp_info_familiares[$i]->estado_numero = $numero_familiares->estado_numero;
      }


      if($df->ubigeo_info->parent_id != null){

        
          $distrito = Ubigeo::select('description')->where('id', $df->ubigeo_info->id)->first();
          $temp_info_familiares[$i]->distrito = $distrito->description;

          $provincia= Ubigeo::select('description')->where('id', $df->ubigeo_info->ubigeo_parent->id)->first();
          $temp_info_familiares[$i]->provincia = $provincia->description;
        
          $departamento= Ubigeo::select('description')->where('id', $df->ubigeo_info->ubigeo_parent->ubigeo_parent->id)->first();
          $temp_info_familiares[$i]->departamento = $departamento->description;
          // $temp_info_familiares[$i]->departamento = Ubigeo::select('description')->where('id', $df->ubigeo_info->ubigeo_parent->ubigeo_parent->id)->first()->pluck('description')->first();
          $temp_info_familiares[$i]->pais = $df->ubigeo_info->ubigeo_parent->ubigeo_parent->ubigeo_parent->description;
      } else {
          $temp_info_familiares[$i]->pais = $df->ubigeo_info->description;
      }
    }

    $info_familiares = Familia::with('tipo_familia')->join('personas as p', 'p.id', 'familiares.familiar_persona_id')
            ->select('familiares.*', 'p.*')
            ->where('familiares.titular_persona_id', $validacion->persona_id)
            ->where('familiares.tipo_familiar_id', '!=', 9)
            ->orderBy('familiares.id', 'ASC')
            ->get();

    $direccion_familiares = InfoDireccion::whereIn('persona_id', $info_familiares->pluck('familiar_persona_id'))->get();

    foreach( $direccion_familiares as $i => $df ) {
        $numero_familiares = InfoNumeros::where('persona_id', $df->persona_id)->first();
        // dd($direccion_familiares->toArray());
        $info_familiares[$i]->ubigeo_id = $df->ubigeo_id;
        $info_familiares[$i]->direccion = $df->direccion;
        $info_familiares[$i]->referencia =$df->referencia;

        if($numero_familiares != null){
            $info_familiares[$i]->numero_id = $numero_familiares->id;
            $info_familiares[$i]->numero = $numero_familiares->numero;
            $info_familiares[$i]->descripcion = $numero_familiares->descripcion;
            $info_familiares[$i]->estado = $numero_familiares->estado;
        }

        if($df->ubigeo_info->parent_id != null){

            $distrito = Ubigeo::select('description')->where('id', $df->ubigeo_info->id)->first();
            $info_familiares[$i]->distrito = $distrito->description;

            $provincia= Ubigeo::select('description')->where('id', $df->ubigeo_info->ubigeo_parent->id)->first();
            $info_familiares[$i]->provincia = $provincia->description;

            $departamento= Ubigeo::select('description')->where('id', $df->ubigeo_info->ubigeo_parent->ubigeo_parent->id)->first();
            $info_familiares[$i]->departamento = $departamento->description;


            $info_familiares[$i]->pais = $df->ubigeo_info->ubigeo_parent->ubigeo_parent->ubigeo_parent->description;
        } else {
            $info_familiares[$i]->pais = $df->ubigeo_info->description;
        }
    }


    // \Log::info( "info_validaciones:" . $info_validaciones);
    // \Log::info( "validacion:" . $validacion);
     \Log::info( "temp_info_familiares:" . $temp_info_familiares);
    // \Log::info( "info_familiares:" . $info_familiares);

    //temp datos familiares -> info validacion
    return Inertia::render('Escalafon/TabsValidaciones/TabDatosFamiliares/index', compact('validacion','info_validaciones', 'info_validacion', 'temp_info_familiares', 'info_familiares', 'persona'));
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

    $info_familiares = Familia::join('personas as p', 'p.id', 'familiares.familiar_persona_id')
      ->select('familiares.*', 'p.*')
      ->where('familiares.titular_persona_id', $id_persona->persona_id)
      ->orderBy('familiares.id', 'ASC')
      ->get();

    $direccion_familiares = InfoDireccion::whereIn('persona_id', $info_familiares->pluck('familiar_persona_id'))->get();

    foreach( $direccion_familiares as $i => $df ) {
        $numero_familiares = InfoNumeros::where('persona_id', $df->persona_id)->first();
        // dd($direccion_familiares->toArray());
        $info_familiares[$i]->ubigeo_id = $df->ubigeo_id;
        $info_familiares[$i]->direccion = $df->direccion;
        $info_familiares[$i]->referencia =$df->referencia;

        if($numero_familiares != null){
            $info_familiares[$i]->numero_id = $numero_familiares->id;
            $info_familiares[$i]->numero = $numero_familiares->numero;
            $info_familiares[$i]->descripcion = $numero_familiares->descripcion;
            $info_familiares[$i]->estado = $numero_familiares->estado;
        }

        if($df->ubigeo_info->parent_id != null){

            $distrito = Ubigeo::select('description')->where('id', $df->ubigeo_info->id)->first();
            $info_familiares[$i]->distrito = $distrito->description;

            $provincia= Ubigeo::select('description')->where('id', $df->ubigeo_info->ubigeo_parent->id)->first();
            $info_familiares[$i]->provincia = $provincia->description;

            $departamento= Ubigeo::select('description')->where('id', $df->ubigeo_info->ubigeo_parent->ubigeo_parent->id)->first();
            $info_familiares[$i]->departamento = $departamento->description;


            $info_familiares[$i]->pais = $df->ubigeo_info->ubigeo_parent->ubigeo_parent->ubigeo_parent->description;
        } else {
            $info_familiares[$i]->pais = $df->ubigeo_info->description;
        }
    }

    $temp_info_familiares = TempInfoFamiliar::join('temp_personas as p', 'p.id', 'temp_info_familiares.familiar_persona_id')
      ->select('temp_info_familiares.*', 'p.*')
      ->where('temp_info_familiares.info_validacion_id', $info_validacion->id)
      ->orderBy('temp_info_familiares.id', 'ASC')
      ->get();
    
    $direccion_familiares = TempInfoDireccion::whereIn('persona_id', $temp_info_familiares->pluck('familiar_persona_id'))->get();

    foreach( $direccion_familiares as $i => $df ) {
      $numero_familiares = TempInfoNumero::where('persona_id', $df->persona_id)->first();

      $temp_info_familiares[$i]->ubigeo_id = $df->ubigeo_id;
      $temp_info_familiares[$i]->direccion = $df->direccion;
      $temp_info_familiares[$i]->referencia =$df->referencia;

      if($numero_familiares != null){
          $temp_info_familiares[$i]->numero_id = $numero_familiares->id;
          $temp_info_familiares[$i]->numero = $numero_familiares->numero;
          $temp_info_familiares[$i]->descripcion = $numero_familiares->descripcion;
          $temp_info_familiares[$i]->estado_numero = $numero_familiares->estado_numero;
      }


      if($df->ubigeo_info->parent_id != null){

        
          $distrito = Ubigeo::select('description')->where('id', $df->ubigeo_info->id)->first();
          $temp_info_familiares[$i]->distrito = $distrito->description;

          $provincia= Ubigeo::select('description')->where('id', $df->ubigeo_info->ubigeo_parent->id)->first();
          $temp_info_familiares[$i]->provincia = $provincia->description;
        
          $departamento= Ubigeo::select('description')->where('id', $df->ubigeo_info->ubigeo_parent->ubigeo_parent->id)->first();
          $temp_info_familiares[$i]->departamento = $departamento->description;
          // $temp_info_familiares[$i]->departamento = Ubigeo::select('description')->where('id', $df->ubigeo_info->ubigeo_parent->ubigeo_parent->id)->first()->pluck('description')->first();
          $temp_info_familiares[$i]->pais = $df->ubigeo_info->ubigeo_parent->ubigeo_parent->ubigeo_parent->description;
      } else {
          $temp_info_familiares[$i]->pais = $df->ubigeo_info->description;
      }
    }
  
    // \Log::info("info_familiares: ".$info_familiares);
    // \Log::info("temp_info_familiares: ".$temp_info_familiares);

    $familiar=collect([]);
    // $familiar=collect([]);
    foreach($temp_info_familiares as $temp_familia){
      // dd($temp_info_familiares->toArray());
      if($info_familiares->contains('nombres',$temp_familia->nombres)
        && $info_familiares->contains('apellido_paterno',$temp_familia->apellido_paterno)
        && $info_familiares->contains('apellido_materno',$temp_familia->apellido_materno)
        && $info_familiares->contains('fecha_nacimiento',$temp_familia->fecha_nacimiento)
      ){
        $familiare = $info_familiares
        ->where('nombres', '==', $temp_familia->nombres)
        ->where('apellido_paterno', '==', $temp_familia->apellido_paterno)
        ->where('apellido_materno', '==', $temp_familia->apellido_materno)
        ->where('fecha_nacimiento', '==', $temp_familia->fecha_nacimiento)
        ->first();
        // dd($familiar->toArray());
        $familiar = Persona::find($familiare->id);
        $familiar->nombres = $temp_familia->nombres;
        $familiar->apellido_paterno =$temp_familia->apellido_paterno;
        $familiar->apellido_materno = $temp_familia->apellido_materno;
        $familiar->nacionalidad = $temp_familia->nacionalidad;
        $familiar->sexo = $temp_familia->sexo;
        $familiar->fecha_nacimiento = $temp_familia->fecha_nacimiento;
        $familiar->correo_principal = $temp_familia->correo_principal ;
        $familiar->estado_civil = $temp_familia->estado_civil;
        $familiar->grupo_sanguineo = $temp_familia->grupo_sanguineo;

        if($familiar->numero_id){
            $registro_numero = InfoNumeros::find($familiar->numero_id);
            $registro_numero->persona_id = $familiar->id;
            $registro_numero->numero =  $temp_familia->numero;
            $registro_numero->descripcion = $temp_familia->descripcion;
            $registro_numero->estado = $temp_familia->estado_numero;
            $registro_numero->update();  
        }

        $info_direccion_nacimiento = InfoDireccion::where('persona_id', $familiar->id)->first();
        
        $info_direccion_nacimiento->ubigeo_id = $temp_familia->ubigeo_id;
        $info_direccion_nacimiento->direccion = $temp_familia->direccion;
        $info_direccion_nacimiento->referencia = $temp_familia->referencia;
        $info_direccion_nacimiento->tipo = "N"; // A que se refiere ??
        $info_direccion_nacimiento->persona_id = $familiar->id;
        $info_direccion_nacimiento->update();

        $tipo_familiar = Familia::where('familiar_persona_id', $familiar->id)->first();
        $tipo_familiar->titular_persona_id =$temp_familia->titular_persona_id;
        $tipo_familiar->familiar_persona_id = $familiar->id;
        $tipo_familiar->tipo_familiar_id = $temp_familia->tipo_familiar_id;
        $tipo_familiar->trabajador_unsa = $temp_familia->trabajador_unsa;
        $tipo_familiar->update();
        \Log::info("Familia Actualizado");
       
      }else{
        $familiar = new Persona;
        $familiar->nombres = $temp_familia->nombres;
        $familiar->apellido_paterno =$temp_familia->apellido_paterno;
        $familiar->apellido_materno = $temp_familia->apellido_materno;
        $familiar->nacionalidad = $temp_familia->nacionalidad;
        $familiar->sexo = $temp_familia->sexo;
        $familiar->fecha_nacimiento = $temp_familia->fecha_nacimiento;
        $familiar->correo_principal = $temp_familia->correo_principal ;
        $familiar->estado_civil = $temp_familia->estado_civil;
        $familiar->grupo_sanguineo = $temp_familia->grupo_sanguineo;
        $familiar->save();

        // dd($familiar->toArray());
        $registro_numero = new InfoNumeros;
        $registro_numero->persona_id = $familiar->id;
        $registro_numero->numero =  $temp_familia->numero;
        $registro_numero->descripcion = $temp_familia->descripcion;
        $registro_numero->estado = $temp_familia->estado_numero;
        $registro_numero->save();

        // if($familiar->numero_id){
        //     $registro_numero = new InfoNumeros;
        //     $registro_numero->persona_id = $familiar->id;
        //     $registro_numero->numero =  $temp_familia->numero;
        //     $registro_numero->descripcion = $temp_familia->descripcion;
        //     $registro_numero->estado = $temp_familia->estado_numero;
        //     // $registro_numero->save();
        // }

        $info_direccion_nacimiento = new InfoDireccion;
        $info_direccion_nacimiento->ubigeo_id = $temp_familia->ubigeo_id;
        $info_direccion_nacimiento->direccion = $temp_familia->direccion;
        $info_direccion_nacimiento->referencia = $temp_familia->referencia;
        $info_direccion_nacimiento->tipo = "N";
        $info_direccion_nacimiento->persona_id = $familiar->id;
        $info_direccion_nacimiento->save();

        $tipo_familiar = new Familia;
        $tipo_familiar->titular_persona_id =$temp_familia->titular_persona_id;
        $tipo_familiar->familiar_persona_id = $familiar->id;
        $tipo_familiar->tipo_familiar_id = $temp_familia->tipo_familiar_id;
        $tipo_familiar->trabajador_unsa = $temp_familia->trabajador_unsa;
        // dd($familiar->id);
        $tipo_familiar->save();

        // \Log::info($familiar);
        // \Log::info($registro_numero);
        // \Log::info($info_direccion_nacimiento);
        // \Log::info($tipo_familiar);
        \Log::info("----------------------------------------------------------------");
        \Log::info("Familiar Creado");              
        // \Log::info("Creados". $estudio);
      }
    }
  }

}
