<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Validacione;
use App\Models\InfoValidacion;
use App\Models\TipoValidacione;
use App\Models\TempInfoIdioma;
use App\Models\TempInfoDiscapacidad;
use App\Models\Idioma;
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

    return Inertia::render('Escalafon/TabsValidaciones/TabIdiomasDiscapacidades/index', compact('info_validacion','info_validaciones', 'validacion', 'temp_info_idiomas', 'idiomas', 'temp_info_discapacidades', 'tipo_discapacidades'));
  }

  public function update(InfoValidacion $info_validacion, Request $request){
    $temp_persona = TempPersona::select('*')
      ->where('info_validacion_id', $info_validacion->id)
      ->first();

    $temp_info_numeros = TempInfoNumero::select('*')
      ->where('info_validacion_id', $info_validacion->id)
      ->orderBy('id','ASC')
      ->get();
    $temp_persona->nombres = $request->nombres;
    $temp_persona->apellido_paterno = $request->apellido_paterno;
    $temp_persona->apellido_materno = $request->apellido_materno;
    $temp_persona->nacionalidad = $request->nacionalidad;
    $temp_persona->fecha_nacimiento = $request->fecha_nacimiento;
    $temp_persona->correo_institucional = $request->correo_institucional;
    $temp_persona->correo_principal = $request->correo_principal;
    $temp_persona->grupo_sanguineo = $request->grupo_sanguineo;
    $temp_persona->sexo = $request->sexo;
    $temp_persona->estado_civil = $request->estado_civil;
    if ($temp_persona->update()) {
      $result = ['successMessage' => 'Actualizado con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo actualizar'];
    }

    return redirect()->back()->with($result);
  }

  public function store(){
  }

  public function deleteTab(){
  }

  public function finalizar(InfoValidacion $info_validacion){
    $temp_info_idiomas = TempInfoIdioma::select('*')
      ->where('info_validacion_id', $info_validacion->id)
      ->with('documento_legajo.archivo')
      ->orderBy('id','ASC')
      ->get();

    $temp_info_discapacidades = TempInfoDiscapacidad::select('*')
      ->where('info_validacion_id', $info_validacion->id)
      ->orderBy('id','ASC')
      ->get();

  }

}
