<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BancoBcp;
use App\Models\Inscripcion;

class BancoBcpController extends Controller
{
    public function pagoListo($inscripcion_id) {
        $registro = BancoBcp::where('insc_id', $inscripcion_id)               
            ->where('flag', 1)
            ->select('flag')
            ->first();

        if($registro){
            $result = ['habilitado' => true];
        }
        $result = ['habilitado' => false];
    }
}
