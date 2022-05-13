<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;

class TrabajadorController extends Controller
{
    //
    public function index(Request $request)
    {
        // if(!$request->has('page')){
        //     return Inertia::render('Trabajador/ListarTrabajador');
        // }
        return Inertia::render('Trabajador/ListarTrabajador');
    }
}
