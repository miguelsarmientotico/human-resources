<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use App\Models\Papeleta;
use App\Models\Dependencia;
use App\Models\RolInformacionDocumentoLegajo;
use App\Models\DocumentoIdentidad;
use App\Models\InformacionRol;
use App\Models\User;
use App\Models\HoraLugarPapeleta;
use App\Jobs\EnviarNotificacionJob;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\PapeletasExport;

class PapeletaController extends Controller
{
    public function index(Request $request)
    {
        if (!$request->has('page')) {
            return Inertia::render('Control/Papeletas/Listar');
        }

        $query = Papeleta::where('user_id', \Auth::id())
            ->where('id', 'like', '%' . $request->filter . '%')
            ->orderBy('id', 'DESC');

        $sortby = $request->sortby;

        if ($sortby && !empty($sortby)) {
            $sortdirection = $request->sortdesc == "true" ? 'desc' : 'asc';
            $query = $query->orderBy($sortby, $sortdirection);
        }
        \Log::info($query->paginate($request->size));
        /* else {
            $query = $query->withTrashed();
          }  */

        return $query->paginate($request->size);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $papeleta = null;
        return Inertia::render('Control/Papeletas/NuevoMostrar', compact('papeleta'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {

        $request->validate([
            'tipo_papeleta_id' => 'required',
            'rol_informacion_documento_legajo_id' => 'required',
            'fecha' => 'required',
            'hora_salida' => 'required',
            'hora_retorno_propuesto' => 'required|after:hora_salida',
            'asunto' => 'required'
        ]);
        $papeleta = new Papeleta;
        $papeleta->tipo_papeleta_id = $request->tipo_papeleta_id;
        $papeleta->fecha = $request->fecha;
        $papeleta->hora_salida = $request->hora_salida;
        $papeleta->hora_retorno_propuesto = $request->hora_retorno_propuesto;
        $papeleta->estado = 'Pendiente';
        $papeleta->user_id = \Auth::id();
        $papeleta->rol_informacion_documento_legajo_id = $request->rol_informacion_documento_legajo_id;

        //$papeleta->dependencia_origen_id = $request->dependencia_origen_id;
        if ($request->tipo_papeleta_id == 2 || $request->tipo_papeleta_id == 3) {
            $papeleta->dependencia_destino_id = null;
            $papeleta->destino = $request->destino;
        } else {
            $papeleta->dependencia_destino_id = $request->dependencia_destino_id;
            $papeleta->destino = null;
        }
        $papeleta->asunto = $request->asunto;
        //$papeleta->observaciones = $request->observaciones;

        if ($papeleta->save()) {
            $papeleta->correlativo = $papeleta->id;
            $papeleta->save();
            $user = User::find($papeleta->user_id);
            $data = [
                'mensaje' => 'Buen dia, su papeleta de salida para el dia ' . $papeleta->fecha . ' fue creada con exito.',
                'email' => $user->email,
                'subjet' => 'Notificación RRHH'
            ];
            EnviarNotificacionJob::dispatch($data);
            $result = ['successMessage' => 'Papeleta de salida creado con éxito'];
        } else {
            $result = ['errorMessage' => 'No se pudo registrar la papeleta de salida'];
        }
        return redirect()->route('control.papeletas.index')->with($result);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Papeleta  $papeleta
     * @return \Illuminate\Http\Response
     */
    public function show($papeleta)
    {
        $papeleta = Papeleta::where('id', $papeleta)->first();
        $papeleta->hora_salida = substr($papeleta->hora_salida, 0, 5);
        $papeleta->hora_retorno_propuesto = substr($papeleta->hora_retorno_propuesto, 0, 5);
        $numero_documento = null;
        $rol_info_doc_legajos = array();
        if ($papeleta->rol_informacion_documento_legajo_id) {
            $rol_informacion_documento_legajo = RolInformacionDocumentoLegajo::with('persona', 'categoria_trabajador', 'dependencia')->where('id', $papeleta->rol_informacion_documento_legajo_id)->first();
            $rol_info_doc_legajos[0]['value'] = $papeleta->rol_informacion_documento_legajo_id;
            $rol_info_doc_legajos[0]['text'] = $rol_informacion_documento_legajo->categoria_trabajador->nombre . " - " .
                $rol_informacion_documento_legajo->dependencia->nombre;
            $numero_documento = DocumentoIdentidad::select('id', 'persona_id', 'numero_documento')->where('persona_id', $rol_informacion_documento_legajo->persona->id)->where('es_principal', true)->first()->numero_documento;
        }

        return Inertia::render('Control/Papeletas/NuevoMostrar', compact('papeleta', 'numero_documento', 'rol_info_doc_legajos'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Papeleta  $papeleta
     * @return \Illuminate\Http\Response
     */
    public function edit(Papeleta $papeleta)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Models\Papeleta  $papeleta
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Papeleta $papeleta)
    {
        $request->validate([
            'tipo_papeleta_id' => 'required',
            'rol_informacion_documento_legajo_id' => 'required',
            'fecha' => 'required',
            'hora_salida' => 'required',
            'hora_retorno_propuesto' => 'required|after:hora_salida',
            'asunto' => 'required'
        ]);
        $papeleta->tipo_papeleta_id = $request->tipo_papeleta_id;
        $papeleta->fecha = $request->fecha;
        $papeleta->hora_salida = $request->hora_salida;
        $papeleta->hora_retorno_propuesto = $request->hora_retorno_propuesto;
        $papeleta->estado = 'Pendiente';
        $papeleta->user_id = \Auth::id();
        $papeleta->rol_informacion_documento_legajo_id = $request->rol_informacion_documento_legajo_id;
        //$papeleta->dependencia_origen_id = $request->dependencia_origen_id;
        if ($request->tipo_papeleta_id == 2 || $request->tipo_papeleta_id == 3) {
            $papeleta->dependencia_destino_id = null;
            $papeleta->destino = $request->destino;
        } else {
            $papeleta->dependencia_destino_id = $request->dependencia_destino_id;
            $papeleta->destino = null;
        }
        $papeleta->asunto = $request->asunto;
        //$papeleta->observaciones = $request->observaciones;

        if ($papeleta->update()) {
            $user = User::find($papeleta->user_id);
            $data = [
                'mensaje' => 'Buen dia, su papeleta de salida para el dia ' . $papeleta->fecha . ' se actualizo con exito.',
                'email' => $user->email,
                'subjet' => 'Notificación RRHH'
            ];
            EnviarNotificacionJob::dispatch($data);
            $result = ['successMessage' => 'Actualizado con éxito'];
        } else {
            $result = ['errorMessage' => 'No se pudo actualizar'];
        }

        return redirect()->route('control.papeletas.index')->with($result);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Papeleta  $papeleta
     * @return \Illuminate\Http\Response
     */
    public function destroy(Papeleta $papeleta)
    {
        if ($papeleta->delete()) {
            $result = ['successMessage' => 'Verificación eliminada con éxito'];
        } else {
            $result = ['errorMessage' => 'No se pudo eliminar la Verificación'];
        }

        return redirect()->back()->with($result);
    }

    public function restore($id)
    {
        try {
            $papeleta = Papeleta::withTrashed()->findOrFail($id);
            $papeleta->restore();
            $result = ['successMessage' => 'Verificación restaurada con éxito'];
        } catch (\Exception $e) {
            $result = ['errorMessage' => 'No se pudo restaurar la Verificación'];
            \Log::warning('PapeletaController@restore, Detalle: "' . $e->getMessage() . '" on file ' . $e->getFile() . ':' . $e->getLine());
        }

        return redirect()->back()->with($result);
    }

    public function index_aceptar_pepeletas(Request $request)
    {
        if (!$request->has('page')) {
            return Inertia::render('Control/Papeletas/Listar');
        }

        $contrato = $this->contratoActual();

        if ($contrato) {
            $query = Papeleta::where('rol_informacion_documento_legajo_id', $contrato->id)
                ->where(function ($query) use ($request) {
                    $query->orWhere('fecha_inicio', 'like', '%' . $request->filter . '%')
                        ->orWhere('fecha_fin', 'like', '%' . $request->filter . '%');
                })
                ->orderBy('id', 'DESC');
        } else {
            $query = array();
        }

        $sortby = $request->sortby;

        if ($sortby && !empty($sortby)) {
            $sortdirection = $request->sortdesc == "true" ? 'desc' : 'asc';
            $query = $query->orderBy($sortby, $sortdirection);
        } else {
            // $query = $query->withTrashed();
        }

        return $query->paginate($request->size);
    }

    public function contratoActual($jefe = false)
    {
        $persona = Auth::user()->persona;
        if ($persona) {
            $contrato = RolInformacionDocumentoLegajo::with('dependencia.parent')->with('dependencia.sub_dependencias')
                ->where('persona_id', $persona->id)
                ->where('estado', 'A')
                ->when($jefe, function ($query) {
                    return $query->where('es_jefe', true);
                })
                ->first();
        } else {
            $contrato = null;
        }
        \Log::info("El contrato es".$contrato);
        return $contrato;
    }

    public function listarPapeletas(Request $request)
    {
        $contrato_jefe = $this->contratoActual(true);
        if ($contrato_jefe) {
            $sub_dependencias = Dependencia::where('parent_id', $contrato_jefe->dependencia_id)->pluck('id');
            $papeletas_dependencia = Papeleta::with('contrato.persona', 'dependencia_destino', 'tipo_papeleta')
                ->whereIn('estado', ['Pendiente', 'Aceptado'])
                ->whereHas('contrato', function ($query) use ($contrato_jefe) {
                    $query->where('dependencia_id', $contrato_jefe->dependencia_id)
                        ->when($contrato_jefe->dependencia->parent, function ($query) use ($contrato_jefe) {
                            return $query->where('id', '<>', $contrato_jefe->id);
                        });
                })
                ->get();
            
            $papeletas_sub_dependencia = Papeleta::with('contrato.persona', 'dependencia_destino', 'tipo_papeleta')
                ->whereIn('estado', ['Pendiente', 'Aceptado'])
                ->whereHas('contrato', function ($query) use ($sub_dependencias) {
                    $query->whereIn('dependencia_id', $sub_dependencias);
                        
                })
                ->get();
            // \Log::info($papeletas_sub_dependencia);
            //$previas = array_merge((array)$previas_dependencia, (array)$previas_sub_dependencia);
            $merged = $papeletas_dependencia->merge($papeletas_sub_dependencia);
            $merged = $papeletas_dependencia;
            $papeletas = $merged->all();
        } else {
            $papeletas = array();
        }
       
        //dd($papeletas);
        // \Log::info($papeletas);
        // $papeletas = Papeleta::with('contrato.persona', 'dependencia_destino')
        //             ->whereIn('estado', ['Pendiente', 'Aceptado'])
        //             ->get();

        return $papeletas;
    }

    //listado en dependencia destino
    public function listarPapeletasRetorno(Request $request)
    {
        $contrato_jefe = $this->contratoActual(true);

        if ($contrato_jefe) {
            $papeletas = Papeleta::with('contrato.persona', 'dependencia_destino', 'tipo_papeleta')
                ->where('dependencia_destino_id', $contrato_jefe->dependencia_id)
                ->where('estado', 'Aceptado')
                ->whereNotNull('jefe_id')
                ->get();
        } else {
            $papeletas = array();
        }

        return $papeletas;
    }

    public function listarPapeletasLlegada(Request $request)
    {
        $contrato_jefe = $this->contratoActual(true);

        if ($contrato_jefe) {
            $sub_dependencias = Dependencia::where('parent_id', $contrato_jefe->dependencia_id)->pluck('id');
            $papeletas_dependencia = Papeleta::with('contrato.persona', 'dependencia_destino', 'tipo_papeleta')
                ->whereIn('estado', ['Aceptado'])
                ->whereNotNull('jefe_retorno_id')
                ->whereHas('contrato', function ($query) use ($contrato_jefe) {
                    $query->where('dependencia_id', $contrato_jefe->dependencia_id)
                        ->when($contrato_jefe->dependencia->parent, function ($query) use ($contrato_jefe) {
                            return $query->where('id', '<>', $contrato_jefe->id);
                        });
                })
                ->get();

            $papeletas_sub_dependencia = Papeleta::with('contrato.persona', 'dependencia_destino', 'tipo_papeleta')
                ->whereIn('estado', ['Aceptado'])
                ->whereNotNull('jefe_retorno_id')
                ->whereHas('contrato', function ($query) use ($sub_dependencias) {
                    $query->whereIn('dependencia_id', $sub_dependencias)
                        ->where('es_jefe', true);
                })
                ->get();

            $merged = $papeletas_dependencia->merge($papeletas_sub_dependencia);
            $papeletas = $merged->all();
        } else {
            $papeletas = array();
        }

        return $papeletas;
    }

    public function actualizarPapeleta(Request $request, Papeleta $papeleta)
    {
        try {
            $papeleta->estado = $request->estado;
            // if($request->estado == 'Aceptado'){
            //     $vacaciones->user_id = Auth::id();
            // }else if($request->estado == 'Observado'){
            //     $vacaciones->observacion = $request->observacion;
            //     $vacaciones->user_id = Auth::id();
            // }
            $papeleta->jefe_id = Auth::id();
            if ($papeleta->dependencia_destino_id == null) {
                $papeleta->jefe_retorno_id = Auth::id();
            }
            $papeleta->update();

            if ($request->estado == 'Aceptado') {
                $result = ['successMessage' => 'Papeleta aceptada con Éxito', 'error' => false];
            } else if ($request->estado == 'Rechazado') {
                $result = ['successMessage' => 'Papeleta rechazada con Éxito', 'error' => false];
            }

            $user = User::find($papeleta->user_id);
            $data = [
                'mensaje' => 'Buen dia, su papeleta de salida del dia ' . $papeleta->fecha . ' se ha ' . $papeleta->estado . '.',
                'email' => $user->email,
                'subjet' => 'Notificación RRHH'
            ];
            EnviarNotificacionJob::dispatch($data);
        } catch (\Throwable $e) {
            Log::warning('PapeletaController@actualizarPapeleta, Detalle: "' . $e->getMessage() . '" on file ' . $e->getFile() . ':' . $e->getLine());
            $result = ['errorMessage' => 'No se pudo actualizar la Papeleta', 'error' => true];
        }

        return $result;
    }

    public function retornoPapeleta(Request $request, Papeleta $papeleta)
    {
        try {
            // $papeleta->hora_retorno = $request->hora_retorno;
            $papeleta->jefe_retorno_id = Auth::id();
            $papeleta->hora_destino = $request->hora_destino;
            $papeleta->update();

            $user = User::find($papeleta->user_id);
            $data = [
                'mensaje' => 'Buen dia, se ha registrado la llegada a su destino de su papeleta del dia ' . $papeleta->fecha . ' con exito.',
                'email' => $user->email,
                'subjet' => 'Notificación RRHH'
            ];
            EnviarNotificacionJob::dispatch($data);
            $result = ['successMessage' => 'Papeleta actualizada con Éxito', 'error' => false];
        } catch (\Throwable $e) {
            Log::warning('PapeletaController@retornoPapeleta, Detalle: "' . $e->getMessage() . '" on file ' . $e->getFile() . ':' . $e->getLine());
            $result = ['errorMessage' => 'No se pudo actualizar la Papeleta', 'error' => true];
        }

        return $result;
    }

    public function guardarUbicacion(Request $request, Papeleta $papeleta)
    {
        try {
            $papeleta->jefe_retorno_id = Auth::id();
            $papeleta->hora_destino = $request->hora_destino;
            $papeleta->latitud = $request->latitud;
            $papeleta->longitud = $request->longitud;
            $papeleta->update();

            $papeletaTemporal = new HoraLugarPapeleta();
            $papeletaTemporal->latitud = $request->latitud;
            $papeletaTemporal->longitud = $request->longitud;
            $papeletaTemporal->hora_destino = $request->hora_destino;
            $papeletaTemporal->papeleta_id = $papeleta->id;
            $papeletaTemporal->save();

            $user = User::find($papeleta->user_id);
            $data = [
                'mensaje' => 'Buen dia, se ha registrado su retorno el dia ' . $papeleta->fecha . ' a las ' . $papeleta->hora_retorno . ' con exito.',
                'email' => $user->email,
                'subjet' => 'Notificación RRHH'
            ];
            EnviarNotificacionJob::dispatch($data);
            $result = ['successMessage' => 'Papeleta actualizada con Éxito', 'error' => false];
        } catch (\Throwable $e) {
            Log::warning('PapeletaController@llegadaPapeleta, Detalle: "' . $e->getMessage() . '" on file ' . $e->getFile() . ':' . $e->getLine());
            $result = ['errorMessage' => 'No se pudo actualizar la Papeleta', 'error' => true];
        }

        return $result;
    }
    public function guardarUbicacionTemporal(Request $request, Papeleta $papeleta)
    {
        try {
            $papeletaTemporal = new HoraLugarPapeleta();
            $papeletaTemporal->latitud = $request->latitud;
            $papeletaTemporal->longitud = $request->longitud;
            $papeletaTemporal->hora_destino = $request->hora_destino;
            $papeletaTemporal->papeleta_id = $papeleta->id;
            $papeletaTemporal->save();

            $user = User::find($papeleta->user_id);
            $data = [
                'mensaje' => 'Buen dia, se ha registrado su parada ' . $papeleta->fecha . ' a las ' . $papeleta->hora_retorno . ' con exito.',
                'email' => $user->email,
                'subjet' => 'Notificación RRHH'
            ];
            EnviarNotificacionJob::dispatch($data);
            $result = ['successMessage' => 'Papeleta actualizada con Éxito', 'error' => false];
        } catch (\Throwable $e) {
            Log::warning('PapeletaController@llegadaPapeleta, Detalle: "' . $e->getMessage() . '" on file ' . $e->getFile() . ':' . $e->getLine());
            $result = ['errorMessage' => 'No se pudo actualizar la Papeleta', 'error' => true];
        }

        return $result;
    }


    public function llegadaPapeleta(Request $request, Papeleta $papeleta)
    {
        try {
            $papeleta->hora_retorno = $request->hora_retorno;
            $papeleta->jefe_llegada_id = Auth::id();
            $papeleta->update();

            $user = User::find($papeleta->user_id);
            $data = [
                'mensaje' => 'Buen dia, se ha registrado su retorno el dia ' . $papeleta->fecha . ' a las ' . $papeleta->hora_retorno . ' con exito.',
                'email' => $user->email,
                'subjet' => 'Notificación RRHH'
            ];
            EnviarNotificacionJob::dispatch($data);
            $result = ['successMessage' => 'Papeleta actualizada con Éxito', 'error' => false];
        } catch (\Throwable $e) {
            Log::warning('PapeletaController@llegadaPapeleta, Detalle: "' . $e->getMessage() . '" on file ' . $e->getFile() . ':' . $e->getLine());
            $result = ['errorMessage' => 'No se pudo actualizar la Papeleta', 'error' => true];
        }

        return $result;
    }

    public function reportes_papeletas(Request $request)
    {
        if (!$request->has('page')) {
            $dependencias = Dependencia::all();
            return Inertia::render('Control/Papeletas/Reportes', compact('dependencias'));
        }

        $query = Papeleta::with('user:id,name')
            //->where('tipo_papeleta_id', 2)
            ->whereHas('user', function ($query) use ($request) {
                $query->where('name', 'ilike', '%' . $request->filter . '%');
            })
            ->when($request->dependencia, function ($query) use ($request) {
                return $query->whereHas('contrato', function ($query) use ($request) {
                    $query->where('dependencia_id', $request->dependencia);
                });
            });

        if ($request->fecha_inicial) {
            $query = $query->whereDate('fecha', '>=', $request->fecha_inicial);
        }
        if ($request->fecha_final) {
            $query = $query->whereDate('fecha', '<=', $request->fecha_final);
        }


        $query = $query->orderBy('id', 'DESC');

        $sortby = $request->sortby;

        if ($sortby && !empty($sortby)) {
            $sortdirection = $request->sortdesc == "true" ? 'desc' : 'asc';
            $query = $query->orderBy($sortby, $sortdirection);
        }
        /* else {
            $query = $query->withTrashed();
          }  */

        return $query->paginate($request->size);
    }

    public function reportes_papeletas_excel(Request $request)
    {
        return Excel::download(new PapeletasExport($request), 'papeletas.xlsx');
    }

    public function reporte_directivo(Request $request)
    {
        if (!$request->has('page')) {
            $dependencias = Dependencia::all();
            return Inertia::render('Control/Papeletas/ReporteDirectivo', compact('dependencias'));
        }

        $query = Papeleta::with('user:id,name', 'tipo_papeleta')
            // ->where('tipo_papeleta_id', 2)//Particular
            ->whereHas('user', function ($query) use ($request) {
                $query->where('name', 'ilike', '%' . $request->filter . '%');
            })
            ->when($request->dependencia, function ($query) use ($request) {
                return $query->whereHas('contrato', function ($query) use ($request) {
                    $query->where('dependencia_id', $request->dependencia);
                });
            })
            ->orderBy('id', 'DESC');

        $sortby = $request->sortby;

        if ($sortby && !empty($sortby)) {
            $sortdirection = $request->sortdesc == "true" ? 'desc' : 'asc';
            $query = $query->orderBy($sortby, $sortdirection);
        }
        /* else {
            $query = $query->withTrashed();
          }  */

        return $query->paginate($request->size);
    }

    public function reporte_directivo_excel(Request $request)
    {
        return Excel::download(new PapeletasExport($request), 'papeletas.xlsx');
    }
}
