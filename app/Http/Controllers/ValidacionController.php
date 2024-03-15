<?php

namespace App\Http\Controllers;

use App\Models\EstadoValidacione;
use Illuminate\Http\Request;
use App\Models\Validacion;
use App\Models\TipoValidacione;
use Illuminate\Auth\Events\Validated;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\DB;
use Mockery\Undefined;

class ValidacionController extends Controller
{
    public function index_specific($estado_validacion)
    {
        return Inertia::render('Escalafon/Validaciones/Listar', compact('estado_validacion'));
    }
    public function paginateValidacion(Request $request)
    {
        $validaciones = $this->findByEstadoValidacion($request->estado_validacion, $request->form_validacion_tipo);
        return $validaciones->paginate($request->size);
    }

    public function findByEstadoValidacion($estado_validacion, $form_validacion_tipo)
    {
        $validaciones = null;
        if ($form_validacion_tipo === 'DATOS PERSONALES') {
            $validaciones = Validacion::with('persona')
                ->where('formulario_validacion_tipo_id', 1);
        } elseif ($form_validacion_tipo === 'CV') {
            $validaciones = Validacion::with('persona')
                ->where('formulario_validacion_tipo_id', 2);
        }
        if ($validaciones !== null) {
            $validaciones = $validaciones->where('tipo_estado', $estado_validacion);
            return $validaciones;
        } else {
            return [];
        }
    }

    public function findOneByEstadoValidacion(Validacion $validacion)
    {
        return $validacion->tipo_estado;
    }
    public function cambiarEstado(Validacion $validacion, Request $request)
    {
        $estado = $request->estado;
        $estadoValidacionController =  new EstadoValidacioneController();
        $estado_actual = $validacion->append('estado_validacion')->estado_validacion->tipo_estado;
        //dd($estado_actual);
        if ($estado_actual === 'NUEVO') {
            if ($estado === 'PRIMERA ATENCION') {
                $estadoValidacionController->cambiarEstado($validacion->id, $estado);
                return response()->json(['message' => 'actualizado como ' . $estado . ' con exito!'], 200);
            }
        } elseif ($estado_actual === 'PRIMERA ATENCION') {
            if ($estado === 'OBSERVADO' || $estado === 'FINALIZADO') {
                $estadoValidacionController->cambiarEstado($validacion->id, $estado);
                return response()->json(['message' => 'actualizado como ' . $estado . ' con exito!'], 200);
            }
        } elseif ($estado_actual === 'OBSERVADO') {
            if ($estado === 'CORREGIDO') {
                $estadoValidacionController->cambiarEstado($validacion->id, $estado);
                return response()->json(['message' => 'actualizado como ' . $estado . ' con exito!'], 200);
            }
        } elseif ($estado_actual === 'CORREGIDO') {
            if ($estado === 'OBSERVADO' || $estado === 'FINALIZADO') {
                $estadoValidacionController->cambiarEstado($validacion->id, $estado);
                return response()->json(['message' => 'actualizado como ' . $estado . ' con exito!'], 200);
            }
        } elseif ($estado_actual === 'FINALIZADO') {
            if ($estado === 'MODIFICADO') {
                $estadoValidacionController->cambiarEstado($validacion->id, $estado);
                return response()->json(['message' => 'actualizado como ' . $estado . ' con exito!'], 200);
            }
        } elseif ($estado_actual === 'MODIFICADO') {
            if ($estado === 'OBSERVADO' || $estado === 'FINALIZADO') {
                $estadoValidacionController->cambiarEstado($validacion->id, $estado);
                return response()->json(['message' => 'actualizado como ' . $estado . ' con exito!'], 200);
            }
        }
        return response()->json(['error' => 'No se pudo actualizar'], 404);
    }
}
