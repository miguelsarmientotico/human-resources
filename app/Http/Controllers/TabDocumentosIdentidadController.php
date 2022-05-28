<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Validacione;
use App\Models\TipoValidacione;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;

class TabDocumentosIdentidadController extends Controller
{
  public function createTabDocumentosIdentidad
(){
    return Inertia::render('Escalafon/Validaciones/NuevoMostrar', compact('validacione','validaciones'));
  }

  public function showTabDocumentosIdentidad
(){
    return Inertia::render('Escalafon/Validaciones/NuevoMostrar', compact('validacione','validaciones'));
  }

  public function updateTabDocumentosIdentidad
(){
  }

  public function deleteTabDocumentosIdentidad
(){
  }

}
