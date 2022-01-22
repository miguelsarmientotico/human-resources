<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\Inscripcion;
use App\Models\Operador;
use App\Models\ProcesoFase;

class AdminController extends Controller
{
    // Retorna todas las inscripciones de un proceso para repartir entre los operadores
    public function repartirValidacionesOperadores()
    {
        $modalidades_activas = \DB::table('proceso_fases as pf')
            ->join('procesos as p', 'p.id', '=', 'pf.proceso_id')
            ->join('fases as f', 'f.id', '=', 'pf.fase_id')
            ->select('pf.id', 'pf.anho', 'pf.proceso_id', 'pf.fase_id', 'p.descripcion as proceso', 'f.descripcion as fase')
            ->where('pf.activo_insc', '=', true)
            ->get();

        $operadores = \DB::table('operadores')->join('users', 'users.id', '=', 'operadores.id')
            ->select('operadores.id', 'users.id as user_id', 'users.firstname', 'users.fathername')
            ->get();

        return Inertia::render('Admin/Repartir', [
            'modalidades_activas' => $modalidades_activas,
            'operadores' => $operadores
        ]);
    }
}
