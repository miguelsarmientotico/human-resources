<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Validacion;
use App\Models\InfoValidacion;
use App\Models\TipoValidacione;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;

class TabsController extends Controller
{
  public function show_tabs(Validacion $validacion){
    $info_validaciones= InfoValidacion::select('*')
      ->where('validacion_id', $validacion->id)
      ->with('tipo_validacion')
      ->orderBy('id', 'ASC')
      ->get();
    return Inertia::render('Escalafon/TabsValidaciones/index', compact('info_validaciones'));
  }

  public function finalizar(Validacion $validacion){
    $info_validaciones= InfoValidacion::select('*')
      ->where('validacion_id', $validacion->id)
      ->with('tipo_validacion')
      ->orderBy('id', 'ASC')
      ->get();
  }
}
