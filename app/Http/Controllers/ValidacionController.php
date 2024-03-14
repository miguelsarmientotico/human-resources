<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Validacion;
use App\Models\TipoValidacione;
use Illuminate\Auth\Events\Validated;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
use Mockery\Undefined;

class ValidacionController extends Controller
{
    public function index_specific($estado_validacion)
    {
        return Inertia::render('Escalafon/Validaciones/Listar', compact('estado_validacion'));
    }
    public function paginateValidacion(Request $request)
    {
        $validaciones = $this->findByEstadoValidacion($request->estado_validacion);
        $pagina = Paginator::resolveCurrentPage('page');
        $resultadosPaginados = new LengthAwarePaginator(
            $validaciones->forPage($pagina, $request->size),
            $validaciones->count(),
            $request->size,
            $pagina,
            ['path' => Paginator::resolveCurrentPath()]
        );
        return $resultadosPaginados;
    }

    public function findByEstadoValidacion($estado_validacion)
    {
        $validaciones = Validacion::with('persona')->get()
            ->append('estado_validacion_tipo')
            ->filter(function ($item) use ($estado_validacion) {
                return $item->estado_validacion_tipo === $estado_validacion;
            });
        return $validaciones;
    }

    public function findOneByEstadoValidacion(Validacion $validacion)
    {
        $validacion = Validacion::where('id', $validacion->id)->first()->append('estado_validacion_tipo');
        //$validacion->load('persona')->get()
        //->append('estado_validacion_tipo');
        return $validacion->estado_validacion_tipo;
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
