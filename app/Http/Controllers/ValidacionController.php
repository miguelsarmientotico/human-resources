<?php

namespace App\Http\Controllers;

use App\Jobs\EncolarObservacion;
use App\Jobs\EncolarValidacion;
use App\Models\EstadoValidacione;
use App\Models\InfoValidacion;
use App\Models\Persona;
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
use App\Mail\Observacion;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class ValidacionController extends Controller
{
    public function index_specific($estado_validacion)
    {
        return Inertia::render('Escalafon/Validaciones/Listar', compact('estado_validacion'));
    }
    public function paginateValidacion(Request $request)
    {
        $validaciones = Validacion::with(['persona' => function ($query) {
            $query;
        }]);
        if ($request->form_validacion_tipo === 'DATOS PERSONALES') {
            $validaciones = $validaciones
                ->where('formulario_validacion_tipo_id', 1);
        } elseif ($request->form_validacion_tipo === 'CV') {
            $validaciones = $validaciones
                ->where('formulario_validacion_tipo_id', 2);
        }
        $validaciones = $validaciones->where('tipo_estado', $request->estado_validacion);


        if ($request->filter) {
            try {
                $validaciones = $validaciones->whereHas('persona', function ($validaciones) use ($request) {
                    $validaciones->whereRaw("CONCAT(nombres,' ',apellido_paterno,' ',apellido_materno) LIKE ?", ['%' . strtoupper($request->filter) . '%']);
                });
                $validaciones = $validaciones->withTrashed();
            } catch (\Exception $e) {
                dd($e);
            }
        }

        $sortby = $request->sortby;
        if ($sortby && !empty($sortby)) {
            $sortdirection = $request->sortdesc == "true" ? 'desc' : 'asc';
            $validaciones = $validaciones->orderBy($sortby, $sortdirection);
        }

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

    public function findAllEstadosByInfoValidaciones(Validacion $validacion, $formulario_tipo)
    {
        $info_validaciones = InfoValidacion::where('validacion_id', $validacion->id)
            ->with('tipo_validacion', 'estado')
            ->get();
        $info_validacion_estados = $info_validaciones->mapWithKeys(function ($item) {
            return [
                $item->tipo_validacion->nombre => [
                    'id' => $item->id,
                    'observacion' => $item->observacion,
                    'estado' => !!$item->estado ? $item->estado->nombre : null,
                ]
            ];
        });
        return $info_validacion_estados;
    }

    public function findPersona(Validacion $validacion)
    {
        $persona = Persona::where('id', $validacion->persona_id)->first();
        $persona = [
            'nombres' => $persona->nombres,
            'apellido_paterno' => $persona->apellido_paterno,
            'apellido_materno' => $persona->apellido_materno,
            'sexo' => $persona->sexo,
            'fecha_nacimiento' => $persona->fecha_nacimiento,
            'correo_institucional' => $persona->correo_institucional,
            'correo_principal' => $persona->correo_principal,
        ];
        return $persona;
    }

    public function findHistorial(Validacion $validacion)
    {
        $historial = EstadoValidacione::where('validacion_id', $validacion->id)->with('user')->get();
        return $historial;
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
                return response()->json(['mensaje' => 'actualizado como ' . $estado . ' con exito!'], 200);
            }
        } elseif ($estado_actual === 'PRIMERA ATENCION') {
            if ($estado === 'OBSERVADO' || $estado === 'FINALIZADO') {
                $estadoValidacionController->cambiarEstado($validacion->id, $estado);
                return response()->json(['mensaje' => 'actualizado como ' . $estado . ' con exito!'], 200);
            }
        } elseif ($estado_actual === 'OBSERVADO') {
            if ($estado === 'CORREGIDO') {
                $estadoValidacionController->cambiarEstado($validacion->id, $estado);
                return response()->json(['mensaje' => 'actualizado como ' . $estado . ' con exito!'], 200);
            }
        } elseif ($estado_actual === 'CORREGIDO') {
            if ($estado === 'OBSERVADO' || $estado === 'FINALIZADO') {
                $estadoValidacionController->cambiarEstado($validacion->id, $estado);
                return response()->json(['mensaje' => 'actualizado como ' . $estado . ' con exito!'], 200);
            }
        } elseif ($estado_actual === 'FINALIZADO') {
            if ($estado === 'MODIFICADO') {
                $estadoValidacionController->cambiarEstado($validacion->id, $estado);
                return response()->json(['mensaje' => 'actualizado como ' . $estado . ' con exito!'], 200);
            }
        } elseif ($estado_actual === 'MODIFICADO') {
            if ($estado === 'OBSERVADO' || $estado === 'FINALIZADO') {
                $estadoValidacionController->cambiarEstado($validacion->id, $estado);
                return response()->json(['mensaje' => 'actualizado como ' . $estado . ' con exito!'], 200);
            }
        }
        return response()->json(['mensaje' => 'No se pudo actualizar de ' . $estado_actual . ' a ' . $estado], 400);
    }

    public function finalizar(Validacion $validacion, $formulario_tipo)
    {
        $validacion->load('persona');
        $tipo_validaciones = [];
        if ($formulario_tipo === 'datos_personales') {
            $tipo_validaciones = [1, 2, 3, 4, 5, 6, 7, 8, 10, 20];
        } elseif ($formulario_tipo === 'cv') {
            $tipo_validaciones = [11, 12, 13, 14, 15, 16, 17, 18, 19];
        }
        $info_validaciones = InfoValidacion::select('*')
            ->where('validacion_id', $validacion->id)
            ->whereIn('tipo_validacion_id', $tipo_validaciones)
            ->with('tipo_validacion')
            ->orderBy('id', 'ASC')
            ->get();
        //dd($info_validaciones);
        foreach ($info_validaciones as $info_validacion) {
            try {
                $name = $info_validacion->tipo_validacion->controlador;
                app()->call("App\Http\Controllers\TabsValidaciones\\$name@finalizar", ['info_validacion' => $info_validacion]);
            } catch (\Throwable $th) {
                Log::error($th);
                return response()->json(['mensaje' => 'Existe un error en el formulario' . $info_validacion->tipo_validacion->nombre], 400);
            }
        }

        $requestData = [
            'estado' => 'FINALIZADO',
        ];
        try {
            dispatch(new EncolarValidacion($validacion->persona->correo_institucional));
        } catch (\Throwable $th) {
            Log::error('error en envio de mail', $th);
            return response()->json(['mensaje' => 'Error en el envio de correos electronicos'], 400);
        }
        $request = new Request($requestData);
        return $this->cambiarEstado($validacion, $request);
    }

    public function observar(Validacion $validacion, $formulario_tipo)
    {
        $validacion->load('persona');
        $validacion->append(['observaciones']);
        $tipo_validaciones = [];
        if ($formulario_tipo === 'datos_personales') {
            $tipo_validaciones = [1, 2, 3, 4, 5, 6, 7, 8, 10, 20];
        } elseif ($formulario_tipo === 'cv') {
            $tipo_validaciones = [11, 12, 13, 14, 15, 16, 17, 18, 19];
        }
        $info_validaciones = InfoValidacion::select('*')
            ->where('validacion_id', $validacion->id)
            ->whereIn('tipo_validacion_id', $tipo_validaciones)
            ->where('estado_id', 1)
            ->with('tipo_validacion')
            ->orderBy('id', 'ASC')
            ->get();
        foreach ($info_validaciones as $info_validacion) {
            try {
                $name = $info_validacion->tipo_validacion->controlador;
                Log::info($name);
                app()->call("App\Http\Controllers\TabsValidaciones\\$name@finalizar", ['info_validacion' => $info_validacion]);
            } catch (\Throwable $th) {
                Log::error($th);
                return response()->json(['mensaje' => 'Existe un error en el formulario de ' . $info_validacion->tipo_validacion->nombre], 400);
            }
        }
        $requestData = [
            'estado' => 'OBSERVADO',
        ];
        try {
            dispatch(new EncolarObservacion($validacion->persona->correo_institucional, $validacion->observaciones));
        } catch (\Throwable $th) {
            Log::error('error en envio de mail', $th);
            return response()->json(['mensaje' => 'Error en el envio de correos electronicos'], 400);
        }
        $request = new Request($requestData);
        return $this->cambiarEstado($validacion, $request);
    }
}
