<?php

namespace App\Http\Controllers\Trabajador;

use App\Http\Controllers\ArchivoController;
use Exception;
use App\Http\Controllers\Controller;
use App\Http\Controllers\DocumentoLegajoController;
use App\Http\Controllers\ValidacionController;
use App\Models\InfoValidacion;
use App\Models\TempInfoVacuna;
use App\Models\TempPersona;
use App\Models\Validacion;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;

class TrabajadorValidacionController extends Controller
{
    public function enviarPrimeraAtencion(Validacion $id){
        //$validacionController = new ValidacionController();
        //$validacionController->cambiarEstado($id, 'PRIMERA ATENCION');
        return ;
    }
}