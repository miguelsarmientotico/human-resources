<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TipoPapeleta;

class TipoPapeletaController extends Controller
{
    public function get_tipos_papeleta() {
        $tipos_papeleta = TipoPapeleta::get();
        $tipos = array();
        foreach ($tipos_papeleta as $indice => $tipo) {
            $tipos[$indice]['value'] = $tipo->id;
            $tipos[$indice]['text'] = $tipo->nombre;
        }      
        return $tipos;        
    }
}
