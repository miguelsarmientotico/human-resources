<?php

namespace App\Http\Controllers;
use App\Models\TipoVacuna;


use Illuminate\Http\Request;

class TipoVacunaController extends Controller
{
    //
    public function buscarVacuTipo()
    {
        $tipo_vacs = TipoVacuna::select('id as value', 'descripcion as text')->get();
        return $tipo_vacs;
    }
}
