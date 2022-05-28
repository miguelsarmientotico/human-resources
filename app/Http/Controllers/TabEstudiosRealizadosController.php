<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Validacione;
use App\Models\TipoValidacione;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;

class TabEstudiosRealizadosController extends Controller
{
  public function createTabEstudiosRealizados(){
    return Inertia::render('Escalafon/Validaciones/NuevoMostrar', compact('validacione','validaciones'));
  }

  public function showTabEstudiosRealizados(){
    return Inertia::render('Escalafon/Validaciones/NuevoMostrar', compact('validacione','validaciones'));
  }

  public function updateTabEstudiosRealizados(){
  }

  public function deleteTabEstudiosRealizados(){
  }

}
