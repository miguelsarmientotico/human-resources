<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;

class CorrecionController extends Controller
{
    public function index()
    {
        return Inertia::render('Admin/Correciones/CorrecionFotos', [
            //'postulante' => $postulante,
            //'inscripciones' => $inscripciones
        ]);
    }
}
