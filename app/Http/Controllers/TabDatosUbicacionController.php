<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Validacione;
use App\Models\TipoValidacione;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;

class TabDatosUbicacionController extends Controller
{
  public function createTabDatosUbicacion
(){
    return Inertia::render('Escalafon/Validaciones/NuevoMostrar', compact('validacione','validaciones'));
  }

  public function showTabDatosUbicacion
(){
    return Inertia::render('Escalafon/Validaciones/NuevoMostrar', compact('validacione','validaciones'));
  }

  public function updateTabDatosUbicacion
(){
  }

  public function deleteTabDatosUbicacion
(){
  }

}
