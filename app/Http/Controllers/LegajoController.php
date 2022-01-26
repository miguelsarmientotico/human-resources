<?php

namespace App\Http\Controllers;
use App\Models\Legajo;
use Illuminate\Http\Request;
use Inertia\Inertia;

class LegajoController extends Controller
{
    //
    public function show(Request $request){
        return Inertia::render('Escalafon/ListarLegajo');
    }
    
    public function create()
    {
        $legajo = null;
        return Inertia::render('Escalafon/NuevoLegajo');
    }
}
