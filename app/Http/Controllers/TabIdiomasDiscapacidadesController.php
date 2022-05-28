<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Validacione;
use App\Models\TipoValidacione;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;

class TabIdiomasDiscapacidadesController extends Controller
{
  public function createTabIdiomasDiscapacidades
(){
    return Inertia::render('Escalafon/Validaciones/NuevoMostrar', compact('validacione','validaciones'));
  }

  public function showTabIdiomasDiscapacidades
(){
    return Inertia::render('Escalafon/Validaciones/NuevoMostrar', compact('validacione','validaciones'));
  }

  public function updateTabIdiomasDiscapacidades
(){
  }

  public function deleteTabIdiomasDiscapacidades
(){
  }

}
