<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreVacacioneRequest;
use App\Http\Requests\UpdateVacacioneRequest;
use App\Models\RolInformacionDocumentoLegajo;
use App\Models\PreviaVacaciones;
use App\Models\Vacaciones;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use \Datetime;

class VacacionesController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $contrato = $this->contratoActual();

        if($contrato){
            $query = Vacaciones::where('rol_informacion_documento_legajo_id', $contrato->id)
                    ->where(function ($query) use($request) {
                        $query->orWhere('fecha_inicio', 'like', '%' . $request->filter . '%')            
                            ->orWhere('fecha_fin', 'like', '%' . $request->filter . '%')
                            ->orWhere('id', 'like', '%' . $request->filter . '%');
                    })
                    ->orderBy('id', 'desc');
        }else{
            $query = array();
        }              

        $sortby = $request->sortby;

        if ($sortby && !empty($sortby)) {                        
            $sortdirection = $request->sortdesc == "true" ? 'desc' : 'asc';
            $query = $query->orderBy($sortby, $sortdirection);
        }
        else {
        // $query = $query->withTrashed();
        }      

        return $query->paginate($request->size);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\StoreVacacioneRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreVacacioneRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Vacacione  $vacacione
     * @return \Illuminate\Http\Response
     */
    public function show(Vacaciones $vacacione)
    {
        return Inertia::render('Control/Vacaciones/ListarSolicitudes', compact('vacacione'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Vacacione  $vacacione
     * @return \Illuminate\Http\Response
     */
    public function edit(Vacaciones $vacacione)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateVacacioneRequest  $request
     * @param  \App\Models\Vacacione  $vacacione
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Vacaciones $vacacione)
    {
        try {
            $vacacione->estado = "Pendiente";
            $vacacione->update();

            $result = ['successMessage' => 'Vacaciones enviadas a revisión con éxito'];
        } catch (\Exception $e) {
            $result = ['errorMessage' => 'No se pudo actualizar las Vacaciones'];
            Log::error('VacacionesController@update, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());   
        
        }
        return redirect()->route('control.vacaciones.show', $vacacione->id)->with($result);
        // return redirect()->route('control.previa_vacaciones.iniciar')->with($result);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Vacacione  $vacacione
     * @return \Illuminate\Http\Response
     */
    public function destroy(Vacaciones $vacacione)
    {
        //
    }

    public function contratoActual($jefe = false){
        $persona = Auth::user()->persona;
        if($persona){
            $contrato = RolInformacionDocumentoLegajo::with('dependencia.parent')->with('dependencia.sub_dependencias')
                                ->where('persona_id', $persona->id)
                                ->where('estado', 'A')
                                ->when($jefe, function ($query){
                                    return $query->where('es_jefe', true);
                                })
                                ->first();
        }else{
            $contrato = null;
        }
        
        return $contrato;
    }

    public function listar_solicitudes(Vacaciones $vacacion, Request $request)
    {
        $query = PreviaVacaciones::where('vacaciones_id', $vacacion->id)
            ->where(function ($query) use($request) {
                $query->orWhere('fecha_inicio', 'like', '%' . $request->filter . '%')            
                    ->orWhere('fecha_fin', 'like', '%' . $request->filter . '%');
            })
            ->orderBy('id', 'desc');   

        $sortby = $request->sortby;

        if ($sortby && !empty($sortby)) {                        
            $sortdirection = $request->sortdesc == "true" ? 'desc' : 'asc';
            $query = $query->orderBy($sortby, $sortdirection);
        }
        else {
        // $query = $query->withTrashed();
        }      

        return $query->paginate($request->size);
    }

    public function crearSolicitud(Vacaciones $vacacion)
    {
    $solicitud = new PreviaVacaciones();
    $solicitud->fecha_inicio = null;
    $solicitud->fecha_fin = null;

    return Inertia::render('Control/Vacaciones/NuevoMostrar', compact('solicitud', 'vacacion'));
    }
    
    public function guardarSolicitud(Vacaciones $vacacion, Request $request)
    {
        try {
            DB::beginTransaction();
            $solicitud = new PreviaVacaciones();
            $solicitud->fecha_inicio = $request->fecha_inicio;
            $solicitud->fecha_fin = $request->fecha_fin;
            $solicitud->user_id = Auth::id();
            $solicitud->vacaciones_id = $vacacion->id;
            $solicitud->num_sabados = $request->sabados;
            $solicitud->num_domingos = $request->domingos;
            $solicitud->save();

            $vacacion->dias_acumulados -= $request->cantidad_dias;
            $vacacion->num_sabados += $request->sabados;
            $vacacion->num_domingos += $request->domingos;
            $vacacion->update(); 
            DB::commit();
            $result = ['successMessage' => 'Solicitud creada con éxito'];
        } catch (\Exception $e) {
            DB::rollBack();
            $result = ['errorMessage' => 'No se pudo crear la Solicitud'];
            Log::error('VacacionesController@guardarSolicitud, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());   
        }
        return redirect()->route('control.vacaciones.show', $vacacion->id)->with($result);
    }

    public function mostrarSolicitud(PreviaVacaciones $solicitud)
    {
        $vacacion = $solicitud->vacaciones;

        return Inertia::render('Control/Vacaciones/NuevoMostrar', compact('solicitud', 'vacacion'));
    }

    public function actualizarSolicitud(PreviaVacaciones $solicitud, Request $request)
    {
        try {
            DB::beginTransaction();
            $solicitud->fecha_inicio = $request->fecha_inicio;
            $solicitud->fecha_fin = $request->fecha_fin;
            $solicitud->user_id = Auth::id();
            $solicitud->num_sabados = $request->sabados;
            $solicitud->num_domingos = $request->domingos;
            $solicitud->update();

            $vacacion = $solicitud->vacaciones;
            $vacacion->dias_acumulados -= $request->cantidad_dias;
            $vacacion->num_sabados += $request->diferencia_sabados;
            $vacacion->num_domingos += $request->diferencia_domingos;
            $vacacion->update(); 
            DB::commit();
            $result = ['successMessage' => 'Solicitud creada con éxito'];
        } catch (\Exception $e) {
            DB::rollBack();
            $result = ['errorMessage' => 'No se pudo crear la Solicitud'];
            Log::error('VacacionesController@actualizarSolicitud, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());   
        }
        return redirect()->route('control.vacaciones.show', $vacacion->id)->with($result);
    }
}
