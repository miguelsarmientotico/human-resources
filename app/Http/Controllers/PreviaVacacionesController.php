<?php

namespace App\Http\Controllers;

use App\Models\PreviaVacaciones;
use App\Models\UsersValidacionesAtencion;
use App\Models\RolInformacionDocumentoLegajo;
use App\Models\DocumentoIdentidad;
use App\Models\Validacione;
use App\Models\Persona;
use App\Models\Dependencia;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;
use \Datetime;

class PreviaVacacionesController extends Controller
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
            $query = PreviaVacaciones::where('rol_informacion_documento_legajo_id', $contrato->id)
                    ->where(function ($query) use($request) {
                        $query->orWhere('fecha_inicio', 'like', '%' . $request->filter . '%')            
                        ->orWhere('fecha_fin', 'like', '%' . $request->filter . '%');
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
    $previa_vacacione = new PreviaVacaciones();
    $previa_vacacione->fecha_inicio = null;
    $previa_vacacione->fecha_fin = null;

    return Inertia::render('Control/MisPrevias/NuevoMostrar', compact('previa_vacacione'));
    }               

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $previa = new PreviaVacaciones();
        $previa->fecha_inicio = $request->fecha_inicio;
        $previa->fecha_fin = $request->fecha_fin;
        $previa->estado = "Pendiente";
        $previa->user_id = Auth::id();
        $previa->rol_informacion_documento_legajo_id = $this->contratoActual()->id;

        if ($previa->save()) {
            $result = ['successMessage' => 'Previa creada con éxito'];
        } else {
            $result = ['errorMessage' => 'No se pudo crear la Previa'];
        }

        return redirect()->route('control.previa_vacaciones.iniciar')->with($result);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\PreviaVacaciones  $previaVacaciones
     * @return \Illuminate\Http\Response
     */
    public function show(PreviaVacaciones $previa_vacacione)
    {   
        return Inertia::render('Control/MisPrevias/NuevoMostrar', compact('previa_vacacione'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\PreviaVacaciones  $previaVacaciones
     * @return \Illuminate\Http\Response
     */
    public function edit(PreviaVacaciones $previa)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\PreviaVacaciones  $previaVacaciones
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, PreviaVacaciones $previa_vacacione)
    { 
        try {
            $previa_vacacione->fecha_inicio = $request->fecha_inicio;
            $previa_vacacione->fecha_fin = $request->fecha_fin;
            $previa_vacacione->estado = "Pendiente";
            $previa_vacacione->update();

            $result = ['successMessage' => 'Previa actualizada con éxito'];
        } catch (\Exception $e) {
            $result = ['errorMessage' => 'No se pudo actualizar la Previa'];
            Log::error('PreviaVacacionesController@update, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());   
        }
        return redirect()->route('control.previa_vacaciones.iniciar')->with($result);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\PreviaVacaciones  $previaVacaciones
     * @return \Illuminate\Http\Response
     */
    public function destroy(PreviaVacaciones $previa)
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

    public function listarPrevias(Request $request)
    {
        $query = PreviaVacaciones::with(['contrato.persona.documento_identidades.tipo_documento'=> function($query){
                            $query->where('descripcion', 'DNI');
                            }])
                ->where('user_id', Auth::id())
                ->where(function ($query) use($request) {
                    $query->orWhere('fecha_inicio', 'like', '%' . $request->filter . '%')       
                    ->orWhere('fecha_fin', 'like', '%' . $request->filter . '%');
                })
                ->orderBy('id', 'ASC');
        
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
    
    public function crearRegistro()
    {
    $previa = new PreviaVacaciones();
    $previa->fecha_inicio = null;
    $previa->fecha_fin = null;
    $previa->dni = null;

    return Inertia::render('Control/RegistroPrevias/NuevoMostrar', compact('previa'));
    }               

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function guardarRegistro(Request $request)
    {   
        try {
            $previa = new PreviaVacaciones();
            $previa->fecha_inicio = $request->fecha_inicio;
            $previa->fecha_fin = $request->fecha_fin;
            $previa->estado = "Pendiente";
            $previa->user_id = Auth::id();
            $documento_identidad = DocumentoIdentidad::with('persona')->where('numero_documento', $request->dni)->first();
            if($documento_identidad != null) {
                $contrato = RolInformacionDocumentoLegajo::where('persona_id', $documento_identidad->persona->id)
                        ->where('estado', 'A')
                        ->first();
                $previa->rol_informacion_documento_legajo_id = $contrato->id;
                $previa->save();

                $result = ['successMessage' => 'Previa creada con éxito'];
            }else{
                $result = ['errorMessage' => 'No se encontró al trabajador'];
            }
        } catch (\Exception $e) {
            $result = ['errorMessage' => 'No se pudo crear la Previa'];
            Log::error('PreviaVacacionesController@guardarRegistro, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());   
        }

        return redirect()->route('control.registro_previas.iniciar')->with($result);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\PreviaVacaciones  $previaVacaciones
     * @return \Illuminate\Http\Response
     */
    public function mostrarRegistro(PreviaVacaciones $previa)
    {
        $previa = PreviaVacaciones::with(['contrato.persona.documento_identidades.tipo_documento'=> function($query){
                    $query->where('descripcion', 'DNI');
                    }])
                    ->find($previa->id);
        return Inertia::render('Control/RegistroPrevias/NuevoMostrar', compact('previa'));
    }

    public function actualizarRegistro(Request $request, PreviaVacaciones $previa)
    { 
        $previa->fecha_inicio = $request->fecha_inicio;
        $previa->fecha_fin = $request->fecha_fin;
        $previa->estado = 'Pendiente';
        $documento_identidad = DocumentoIdentidad::with('persona')->where('numero_documento', $request->dni)->first();
        if($documento_identidad != null) {
            $contrato = RolInformacionDocumentoLegajo::where('persona_id', $documento_identidad->persona->id)
                    ->where('estado', 'A')
                    ->first();
            $previa->rol_informacion_documento_legajo_id = $contrato->id;

            if ($previa->update()) {
                $result = ['successMessage' => 'Previa actualizada con éxito'];
            } else {
                $result = ['errorMessage' => 'No se pudo actualizar la Previa'];
            }
        }else{
            $result = ['errorMessage' => 'No se encontró al trabajador'];
        }
      
        return redirect()->route('control.registro_previas.iniciar')->with($result);
    }

    public function listarPreviasDependencia(Request $request)
    {
        $contrato_jefe = $this->contratoActual(true);
        
        if($contrato_jefe){
            $sub_dependencias = Dependencia::where('parent_id', $contrato_jefe->dependencia_id)->pluck('id');
            $previas_dependencia = PreviaVacaciones::with('vacaciones.previas')->with(['vacaciones.contrato.persona.documento_identidades.tipo_documento'=> function($query){
                $query->where('descripcion', 'DNI');
                }])
                ->select('fecha_inicio as start', 'fecha_fin as end', 'id', 'vacaciones_id')
                ->whereHas('vacaciones.contrato', function($query) use($contrato_jefe) {
                    $query->where('dependencia_id', $contrato_jefe->dependencia_id)
                        ->when($contrato_jefe->dependencia->parent, function ($query) use($contrato_jefe){
                            return $query->where('id', '<>', $contrato_jefe->id);
                        });
                })
                ->whereHas('vacaciones', function($query){
                    $query->whereIn('estado', ['Pendiente', 'Aceptado']);
                        // ->where('num_sabados', '>=', 4)
                        // ->where('num_domingos', '>=', 4)
                        // ->where('dias_acumulados', 0);
                })
                ->get();

            $previas_sub_dependencia = PreviaVacaciones::with('vacaciones.previas')->with(['vacaciones.contrato.persona.documento_identidades.tipo_documento'=> function($query){
                $query->where('descripcion', 'DNI');
                }])
                ->select('fecha_inicio as start', 'fecha_fin as end', 'id', 'vacaciones_id')
                ->whereHas('vacaciones.contrato', function($query) use($sub_dependencias) {
                    $query->whereIn('dependencia_id', $sub_dependencias)
                        ->where('es_jefe', true);
                })
                ->whereHas('vacaciones', function($query){
                    $query->whereIn('estado', ['Pendiente', 'Aceptado']);
                    // ->where('num_sabados', '>=', 4)
                    // ->where('num_domingos', '>=', 4);
                    // ->where('dias_acumulados', 0);
                })
                ->get();

            //$previas = array_merge((array)$previas_dependencia, (array)$previas_sub_dependencia);
            $merged = $previas_dependencia->merge($previas_sub_dependencia);
            $previas = $merged->all();
        }else{
            $previas = array();
        }

        return $previas;
    }

    public function aceptarPrevia(Request $request, PreviaVacaciones $previa)
    {
        try {
            $vacaciones = $previa->vacaciones;
            $vacaciones->estado = $request->estado;
            if($request->estado == 'Aceptado'){
                $vacaciones->user_id = Auth::id();
            }else if($request->estado == 'Observado'){
                $vacaciones->observacion = $request->observacion;
                $vacaciones->user_id = Auth::id();
            }
            $vacaciones->update();

            if($request->estado == 'Aceptado'){
                $result = ['successMessage' => 'Vacaciones aceptadas con Éxito','error' => false];
            }else if($request->estado == 'Observado'){
                $result = ['successMessage' => 'Vacaciones observadas con Éxito','error'=>false];
            }
        } catch (\Throwable $e) {
            Log::warning('PreviaVacacionesController@aceptarPrevia, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());
            $result = ['errorMessage' => 'No se pudo actualizar la previa','error' => true];
        }
        
        return $result;
    }
    // public function mesesAdenda(PreviaVacaciones $previa, Request $request)
    // {
    //     try {            
    //         $datetime1=new DateTime($request->fecha_inicio);
    //         $datetime2=new DateTime($request->fecha_inicio);
            
    //         # obtenemos la diferencia entre las dos fechas
    //         $interval=$datetime2->diff($datetime1);
            
    //         # obtenemos la diferencia en meses
    //         // $intervalMeses=$interval->format("%m");
    //         Log::info($interval->days);
    //         # obtenemos la diferencia en años y la multiplicamos por 12 para tener los meses
    //         // $intervalAnos = $interval->format("%y")*12;
 
    //         // echo "hay una diferencia de ".($intervalMeses + $intervalAnos)." meses";

    //         $contrato = RolInformacionDocumentoLegajo::first();
    //         $contrato->meses_trabajados += $interval->days;
    //         $contrato->update();
    //         $result = ['successMessage' => 'Previa observada con Éxito','error'=>false];
            
    //     } catch (\Throwable $e) {
    //         Log::warning('PreviaVacacionesController@observarPrevia, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());
    //         $result = ['errorMessage' => 'No se pudo observar la previa','error' => true];
    //     }
        
    //     return $result;
    // }
}
