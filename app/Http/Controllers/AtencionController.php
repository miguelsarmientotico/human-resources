<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Atencion;
use App\Models\Inscripcion;
use App\Models\User;
use App\Models\Postulante;
use App\Models\Document;
use App\Models\Recibo;
use App\Models\PostulanteAntiguo;
use App\Models\RegistroInscripcion;
use App\Models\AlumnoEscuela;
use App\Models\TipoExtraordinario;
use App\Models\Escuela;
use App\Models\ProcesoFase;
use App\Models\Exoneracion;
use App\Models\BancoBcp;
use Inertia\Inertia;
use Illuminate\Support\Facades\Validator;
use App\Notifications\PreinscripcionAceptada;
use App\Notifications\PreinscripcionObservada;
use App\Notifications\PreinscripcionRechazada;
use Illuminate\Database\Eloquent\Builder;

class AtencionController extends Controller
{
    public function index(Request $request)
    {
        $is_supervisor = auth()->user()->hasRole(['Supervisor']);

        if($is_supervisor){
            $modalidades_activas = ProcesoFase::where('activo',true)->where('activo_reg',true)
                                    ->orderBy('id','asc')->get();
        }else{

            $proceso_fase_ids = auth()->user()->operador->distribucion_atenciones->pluck('proceso_fase_id');

            $modalidades_activas = ProcesoFase::whereIn('id',$proceso_fase_ids)->where('activo',true)->where('activo_reg',true)
                                    ->orderBy('id','asc')->get();
        }
        
                                
         
        return Inertia::render('Operador/Validaciones/Bandejas', [
            'modalidades_activas' => $modalidades_activas,
        ]);
    }

    public function getOperadorAsignaciones(Request $request)
    {
        $validated = $request->validate([
            'proceso_fase_id' => 'required|integer'
        ]);
        $filter=$request->filter;
        $operador = auth()->user()->operador;
        
        // $query = \DB::table('atenciones as a')
        // ->join('inscripciones as i', 'i.id', '=', 'a.inscripcion_id')
        // ->join('postulantes as p', 'p.id', '=', 'i.postulante_id')
        // ->join('users as u', 'u.id', '=', 'p.user_id')
        // ->join('actescu as e', 'e.nues', '=', 'i.nues')
        // ->select('a.id', 'a.inscripcion_id', \DB::raw("CONCAT(u.firstname, ' ', u.fathername, ' ', u.mothername) AS postulante"), 'codigo_web',  'e.nesc as programa_estudio', 'i.created_at as fecha_inscripcion', 'a.fecha_asignado', 'a.estado', 'a.indicador', 'a.envio', 'a.razon')
        // ->where('i.proceso_fase_id', $request->proceso_fase_id)
        // ->where('a.operador_id', $operador->id)
        // ->whereIn('a.estado', ['1', '4'])
        // ->where('a.condicion', true)
        // ->where('inscripcion_id', 'like', '%' . $request->filter . '%');

        $callback_filter=function ($query) use($filter){
                    // $query->where('firstname', 'like', '%' . $filter . '%')
                    //     ->orwhere('fathername', 'like', '%' . $filter . '%')
                    //     ->orwhere('mothername', 'like', '%' . $filter . '%');
                    $query->where(\DB::raw("UPPER(CONCAT(firstname, ' ', fathername, ' ', mothername))"), 'like', '%' . strtoupper($filter) . '%');
                };

        $escuelas = Escuela::where('nesc', 'like', '%' . strtoupper($filter) . '%')->select('nues')->pluck('nues');

        $query = Atencion::with('inscripcion.postulante.user','inscripcion.escuela','operador')//where('proceso_fase_id', $request->proceso_fase_id)
                            ->whereHas('inscripcion', function ($query) use($request){
                                $query->where('proceso_fase_id',$request->proceso_fase_id);
                            })
                            // ->whereHas('inscripcion.postulante.user', function ($query) use($request){
                            //     $query->where('firstname', 'like', '%' . $request->filter . '%');
                            // })
                            ->where(function ($query) use($filter, $callback_filter, $escuelas){
                                 $query//->with(['inscripcion.postulante.user'=> $callback_filter])
                                        ->whereHas('inscripcion.postulante.user', $callback_filter)
                                        ->orWhereHas('inscripcion', function ($query) use($filter, $escuelas){
                                            $query->where('codigo_web', 'like', '%' . $filter . '%')->orWhere('created_at', 'like', '%' . $filter . '%')
                                            ->orWhereIn('nues', $escuelas);
                                        });
                                        //->where('inscripcion_id', 'like', '%' . $filter . '%');
                            })
                            ->where('operador_id', $operador->id)
                            ->whereIn('estado', ['1', '4'])
                            ->where('condicion', true);
                            //->where('inscripcion_id', 'like', '%' . $request->filter . '%');
                            // ->select();
        
        $sortby = $request->sortby;

        if ($sortby && !empty($sortby)) {                        
            $sortdirection = $request->sortdesc == "true" ? 'desc' : 'asc';
            $query = $query->orderBy($sortby, $sortdirection);
        }

        return $query->paginate($request->size);
    }

    public function getAsignacionesObservadas(Request $request){
        $validated = $request->validate([
            'proceso_fase_id' => 'required|integer'
        ]);
        $filter=$request->filter;
        $operador = auth()->user()->operador;
        // $query = \DB::table('atenciones as a')
        //     ->join('inscripciones as i', 'i.id', '=', 'a.inscripcion_id')
        //     ->join('postulantes as p', 'p.id', '=', 'i.postulante_id')
        //     ->join('users as u', 'u.id', '=', 'p.user_id')
        //     ->join('actescu as e', 'e.nues', '=', 'i.nues')
        //     ->select('a.id', 'a.inscripcion_id', \DB::raw("CONCAT(u.firstname, ' ', u.fathername, ' ', u.mothername) AS postulante"), 'codigo_web',  'e.nesc as programa_estudio', 'i.created_at as fecha_inscripcion', 'a.fecha_asignado', 'a.fecha_atendido', 'a.indicador', 'a.envio', 'a.razon')
        //     ->where('i.proceso_fase_id', $request->proceso_fase_id)
        //     ->where('a.operador_id', $operador->id)
        //     ->where('a.estado', '2')
        //     ->where('a.condicion', true)
        //     ->where('a.razon', 'like', '%' . $request->filter . '%');
        
        $callback_filter=function ($query) use($filter){
            $query->where(\DB::raw("UPPER(CONCAT(firstname, ' ', fathername, ' ', mothername))"), 'like', '%' . strtoupper($filter) . '%');
        };

        $escuelas = Escuela::where('nesc', 'like', '%' . strtoupper($filter) . '%')->select('nues')->pluck('nues');


        $query = Atencion::with('inscripcion.postulante.user','inscripcion.escuela','operador')//where('proceso_fase_id', $request->proceso_fase_id)
                            ->whereHas('inscripcion', function ($query) use($request){
                                $query->where('proceso_fase_id',$request->proceso_fase_id);
                            })
                            ->where('operador_id', $operador->id)
                            ->where('estado', '2')
                            ->where('condicion', true)
                            ->where(function ($query) use($filter, $callback_filter, $escuelas){
                                $query//->with(['inscripcion.postulante.user'=> $callback_filter])
                                        ->where('razon', 'like', '%' . $filter . '%')
                                        ->orwhereHas('inscripcion.postulante.user', $callback_filter)
                                        ->orWhereHas('inscripcion', function ($query) use($filter, $escuelas){
                                            $query->where('codigo_web', 'like', '%' . $filter . '%')->orWhere('created_at', 'like', '%' . $filter . '%')
                                            ->orWhereIn('nues', $escuelas);
                                        });
                                       //->where('inscripcion_id', 'like', '%' . $filter . '%');
                           }); 

        $sortby = $request->sortby;

        if ($sortby && !empty($sortby)) {                        
            $sortdirection = $request->sortdesc == "true" ? 'desc' : 'asc';
            $query = $query->orderBy($sortby, $sortdirection);
        }

        return $query->paginate($request->size);
    }

    // Acepta una preinscripcion
    public function confirmPreInscription(Request $request, Atencion $atencion)
    {
        $is_supervisor = auth()->user()->hasRole(['Supervisor']);

        $operador = auth()->user()->operador;

        $validation_result=$this-> process_validation($atencion->inscripcion);
        if($validation_result['error']){
            return redirect()->back()->with($validation_result);
        }

        
        if(($atencion->operador_id != $operador->id && !$is_supervisor) || 
            $atencion->condicion != true || 
            ($atencion->estado != '1' && $atencion->estado != '4')){

            $result = ['errorMessage' => 'No tiene permitida esta operacion.'];
            return redirect()->back()->with($result);
        }

        /*$exoneracion = Exoneracion::select('ed_ndoc', 'ed_monto', 'ed_tipo')
            ->whereIn('ed_tipo', ['I', 'T'])
            ->where('ed_ndoc', $atencion->inscripcion->postulante->user->ndoc)
            ->first();

        $recibo = Recibo::where('inscripcion_id', $atencion->inscripcion->id)
            ->whereNull('nro_resolucion')
            ->first();*/

        try {
            $inscripcion = $atencion->inscripcion;/*
            
            if ($exoneracion && $recibo) {
                $registro = BancoBcp::where('insc_id', $inscripcion->id)
                    ->select('flag', 'mont_calc', 'oper', 'nro_reso')
                    ->first(); 
                $monto = $recibo->monto_total - $exoneracion->ed_monto;
                $monto_total = ceil($monto * 10) / 10;

                if($monto_total > 0){
                    $monto_insertado = number_format($monto_total, 2, '.', '');
                    $recibo->monto_total = $monto_insertado;
                    $atencion->estado = '3';
                    $inscripcion->estado = '5';

                    if ($registro) {
                        if($registro->flag == '1') {
                            $registro->oper = 'M';
                            $registro->flag = '0';
                        }
                        $registro->nro_reso = "0693-2021-SG-UNSA";
                        $registro->mont_calc = $monto_insertado; //aqui inserta la deuda
                        $registro->save();
                    }                    
                }
                else {
                    $monto_insertado = number_format(0, 2, '.', '');
                    $recibo->monto_total = $monto_insertado;
                    $recibo->monto_pagado = $monto_insertado;
                    $atencion->estado = '8';    // ACEPTADO Y EXONERADO
                    
                    $inscripcion->estado = '3';
                    $last_nro_exp = Inscripcion::max('nro_expediente');
                    $inscripcion->nro_expediente = $last_nro_exp + 1;
                    $inscripcion->finished_at = now();

                    if ($registro) {
                        if($registro->flag == '1') {
                            $registro->flag = '0';
                        }
                        $registro->oper = 'E';
                        $registro->save();
                    }
                }

                $recibo->nro_resolucion = "0693-2021-SG-UNSA";
                $recibo->save();
            } else {*/
                $atencion->estado = '3';
                $inscripcion->estado = '5';
            //}

            $atencion->fecha_atendido = now();
            //$this->generarRecibo($inscripcion);
            
            $atencion->save();
            $inscripcion->save();
            $user_postulante = $inscripcion->postulante->user;
            $user_postulante->notify(new PreinscripcionAceptada($inscripcion->proceso_fase->nombre));

            $result = ['successMessage' => 'Preinscripcion aceptada con éxito'];
        }catch(\Exception $e){
            $result = ['errorMessage' => 'No se pudo confirmar la preinscripcion.'];
            \Log::warning('DocumentacionProcesoController@restore, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine()); 
        }

        return redirect()->route('operador.validaciones')->with($result);
    }

    protected function generarRecibo(Inscripcion $inscripcion)
    {
        try {
            \DB::beginTransaction(); 
            $concepto_montos = \DB::table('concepto_montos')
                ->select('id', 'concepto_id', 'monto')
                ->where('proceso_id', $inscripcion->proceso_fase->proceso_id)
                ->where('tipo_postulante', $inscripcion->tipo_extraordinario_id)
                ->where('tipo_colegio', $inscripcion->postulante->colegio->tipo)
                ->whereIn('concepto_id', [1,2]) // Inscripcion y Pension 1
                ->where('estado', true)
                ->get();

            $monto_total = $concepto_montos->sum('monto');
            
            $recibo = \App\Models\Recibo::create([
                'inscripcion_id' => $inscripcion->id,
                'monto_calculado' => $monto_total,
                'created_at' => now()
            ]);

            $recibo_conceptos = [];
            $concepto = array();
            $concepto['recibo_id'] = $recibo->id;
            $concepto['created_at'] = now();
            foreach($concepto_montos as $m)
            {                               
                $concepto['concepto_monto_id'] = $m->id;
                $concepto['monto_actual'] = $m->monto;
                $recibo_conceptos[] = $concepto;
            }

            \App\Models\ReciboConcepto::insert($recibo_conceptos);
            \DB::commit();
        } catch (\Exception $e) {
            \DB::rollBack();
            \Log::warning('GenerarRecibo, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());
            throw new \Exception("No se pudo generar el recibo para la inscripcion con ID {$inscripcion->id}");
        }
    }

    // Observa una preinscripcion, cambia el estado de la atencion pero no de la inscripcion?
    public function observePreInscription(Request $request, Atencion $atencion)
    {
        Validator::make($request->all(), [
            'indicador' => 'required|in:D,O', // F,A
            'razon' => 'required|string|max:500',
            'doc_observados' => 'required|min:1',
            'doc_observados.*' => 'integer'

        ]/*, [], [
            'operador_id' => 'id de operador',
        ]*/)->validate();

        $is_supervisor = auth()->user()->hasRole(['Supervisor']);
        $operador = auth()->user()->operador;
        
        if(($atencion->operador_id != $operador->id && !$is_supervisor) || 
            $atencion->condicion != true || 
            ($atencion->estado != '1' && $atencion->estado != '4')){

            $result = ['errorMessage' => 'No tiene permitida esta operacion.'];
            return redirect()->back()->with($result);
        }

        $atencion->estado = '2';    // RECHAZADO CON OBSERVACION
        $atencion->razon = $request->razon;
        $atencion->indicador = $request->indicador;
        $atencion->fecha_atendido = now();
        $atencion->doc_observados = $request->doc_observados;
        
        if ($atencion->save()) {
            $result = ['successMessage' => 'Preinscripcion rechazada y observada con éxito'];
        } else {
            $result = ['errorMessage' => 'Ocurrio un problema no se ejecutar la operacion'];
        }
        $inscripcion = $atencion->inscripcion;
        $user_postulante = $inscripcion->postulante->user;
        $user_postulante->notify(new PreinscripcionObservada($inscripcion->proceso_fase->nombre));

        return redirect()->route('operador.validaciones')->with($result);
    }

    // Rechaza una preinscripcion totalmente
    public function rejectPreInscription(Request $request, Atencion $atencion)
    {
        $request->validate([
            'motivo' => 'required|string|max:500',
        ]);

        $is_supervisor = auth()->user()->hasRole(['Supervisor']);
        $operador = auth()->user()->operador;
        
        if(($atencion->operador_id != $operador->id  || 
            $atencion->condicion != true ||
            ($atencion->estado != '1' && $atencion->estado != '4')) && !$is_supervisor){

            $result = ['errorMessage' => 'No tiene permitida esta operacion.'];
            return redirect()->back()->with($result);
        }

        $atencion->estado = 'R';    // RECHAZADO TOTALMENTE
        $atencion->razon = $request->motivo;
        //$atencion->indicador = $request->indicador;
        $atencion->fecha_atendido = now();

        $inscripcion = $atencion->inscripcion;
        $inscripcion->estado = 'R';

        if($atencion->save() && $inscripcion->save()){
            $result = ['successMessage' => 'Preinscripcion rechazada con éxito'];
        } else {
            $result = ['errorMessage' => 'Ocurrio un problema no se ejecutar la operacion'];
        }

        $user_postulante = $inscripcion->postulante->user;
        $user_postulante->notify(new PreinscripcionRechazada($inscripcion->proceso_fase->nombre));

        return redirect()->route('operador.validaciones')->with($result);
    }

    public function revisarInscripcion(Atencion $atencion)
    {
        $inscripcion = $atencion->inscripcion;
        $inscripcion->escuela;
        $inscripcion->especialidad;
        $inscripcion->instrumento;
        $inscripcion->proceso_fase;
        $postulante = $inscripcion->postulante;

        $postulante->colegio_distrito=$postulante->colegio->ubigeo->description;//distrito
        $postulante->colegio_provincia=$postulante->colegio->ubigeo->ubigeo_parent->description;//provincia
        $postulante->colegio_departamento=$postulante->colegio->ubigeo->ubigeo_parent->ubigeo_parent->description;//provincia
        

        $lastInscriptions = Inscripcion::whereNotIn('estado',['1'])
                ->where('id','<>',$inscripcion->id)->get()->count();

        if($lastInscriptions>0) $postulante->postulante_antiguo=true;
        else $postulante->postulante_antiguo=false;
                    
        
        $datos = User::with('postulante.colegio','docuTipo','postulante.universidad',
                        'postulante.ubigeo_nacimiento')
                        ->where('id', $postulante->user_id)->first();

        $operadores = User::role(['Supervisor'])->with('operador')->select('id', \DB::raw("CONCAT(firstname, ' ', fathername,' ', mothername) AS nombre"))->get();           

        $dni = $datos->ndoc;

        $escuelas_pre = Escuela::with('especialidad')->select('nues', 'nesc')->where('nive', 'Z')->where('nues', '<>', '439')->orderBy('nesc')->get();
       
        $alumno_unsa = AlumnoEscuela::with('alumno:cui,dic', 'escuela:nues,nesc')
                    ->whereHas('alumno', function ($query) use($dni) {
                        $query->where('dic', 'D' . $dni)
                            ->orWhere('dic', 'E' . $dni);
                    })    
                    ->whereHas('escuela', function ($query) {
                        $query->where('nive', 'Z');                 
                    })     
                    ->whereIn('cond', ['A', 'N', 'I', 'S'])            
                    ->get();

        $modalidad = $inscripcion->proceso_fase;

        $recibos = Recibo::where('inscripcion_id',$inscripcion->id)->get();    

        $documentacion = Document::with('tipo_doc')
                        ->select('documents.*', \DB::raw('false as active'))
                        ->where('inscripcion_id', $inscripcion->id)
                        ->orderBy('id', 'ASC')
                        ->get();


        $tipo_extraordinario = TipoExtraordinario::find($inscripcion->tipo_extraordinario_id);

        if($tipo_extraordinario == null)
        {
            $tipo_extraordinario = null;
        }

        //DELETE THIS LINE AFTER CEPRUNSA fase 2 2022
        $ceprunsa2022 = Inscripcion::where('proceso_fase_id',91)->where('postulante_id',$inscripcion->postulante_id)->first();

        return Inertia::render('Operador/Validaciones/Revisar', [
            'atencion' => $atencion,
            'postulante' => $postulante,
            'documentacion' => $documentacion,
            'datos' => $datos,
            'operadores' => $operadores,
            'inscripcion' => $inscripcion,
           // 'ceprequintos' => $ceprequintos,
            'alumno_unsa' => $alumno_unsa,
            'modalidad' => $modalidad,
            'escuelas_pre' => $escuelas_pre,
            'recibos' => $recibos,
            'tipo_extraordinario' => $tipo_extraordinario,
            'ceprunsa2022' => $ceprunsa2022,
        ]);
    }

    public function derivarAtencion(Request $request, Atencion $atencion)
    {
        Validator::make($request->all(), [
            'op_destino_id' => 'required|integer',
            'razon' => 'required|string|max:500',
        ], [], [
            'op_destino_id' => 'id de operador destino',
        ])->validate();

        $user = auth()->user();
        // Verifica si el usuario atendiendo es el duenio de la atencion o la atencion no acaba de ingresar y es valida
        // if($user->id != $atencion->operador_id || $atencion->estado != '1' || $atencion->condicion != true){
        if($user->id != $atencion->operador_id  || $atencion->condicion != true){
            $result = ['errorMessage' => 'Ocurrio un problema no se ejecutar la operacion'];
            return redirect()->back()->with($result);
        }
        
        $parameters = [];
        $parameters['inscripcion_id'] = $atencion->inscripcion_id;
        $parameters['operador_id'] = $request->op_destino_id;
        $parameters['fecha_ingresado'] = $atencion->fecha_asignado; // fecha de inicio de atenciones
        $parameters['fecha_asignado'] = now();
        $parameters['estado'] = '4';    // DERIVADO
        $parameters['envio'] = '0';    // DERIVADO
        $parameters['razon'] = $request->razon;
        $parameters['condicion'] = true;

        $nueva_atencion = Atencion::create($parameters);

        if ($nueva_atencion) {
            $result = ['successMessage' => 'Derivacion realizada con éxito'];
            $atencion->condicion = false;
            $atencion->fecha_atendido = now();
            $atencion->save();
        } else {
            $result = ['errorMessage' => 'No se pudo realizar la derivacion'];
        }

        return redirect()->route('operador.validaciones')->with($result);
    }

    public function update_inscripcion(Request $request, Atencion $atencion)
    {
        // firstname: this.datos.firstname,
        //\Log::info($request);
        // fathername: this.datos.fathername,
        // mothername: this.datos.mothername,
        // fnac: this.datos.postulante.fnac,
        // ubigeo: this.ubigeo,
        // ano_egre: this.datos.postulante.ano_egre,
        try {
            \DB::beginTransaction(); 
            $postulante = $atencion->inscripcion->postulante;            
            $inscripcion = $atencion->inscripcion;

            $user=User::find($postulante->user_id);
            $user->firstname=$request->firstname;
            $user->fathername=$request->fathername;
            $user->mothername=$request->mothername;
            $user->ndoc=$request->ndoc;
            $user->update();

            $postulante=Postulante::find($postulante->id);
            $postulante->fnac=$request->fnac;
            $postulante->ubig_naci_id=$request->ubigeo;
            $postulante->ano_egre=$request->ano_egre;
            $postulante->sexo = $request->sexo;
            $postulante->update();

            //\Log::info($request);
            //\Log::info($request->instrumento_id['id']);

            /*$inscripcion = Inscripcion::find($inscripcion->id);
            $inscripcion->nues = $request->escuela;
            if($request->escuela == 489 || $request->escuela == 461 || $request->escuela == 478 || $request->escuela == 471){
                if($request->especialidad ){
                    $inscripcion->numesp = $request->especialidad;                    
                }else{
                    $inscripcion->numesp = null;                    
                }
                
                if($request->escuela == 471){
                    $inscripcion->instrumento_id = $request->instrumento;
                }else{
                    $inscripcion->instrumento_id = null;
                }                 
            }else{
                $inscripcion->numesp = null;
                $inscripcion->instrumento_id = null;
            }                     
            $inscripcion->update();     */       
            $result = ['successMessage' => 'Actualizacion realizada con éxito','error'=>false];            
            \DB::commit();
        } catch (\Exception $e) {
            \DB::rollBack();
            \Log::warning('update_inscripcion@atencioncontroller, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());
            $result = ['errorMessage' => 'No se pudo realizar la actualizacion','error'=>true];
            //throw $th;
        }
        return $result;
    }

    public function process_validation(Inscripcion $inscripcion){
        $result=['error' => false];
        $proceso_id = $inscripcion->proceso_fase->proceso_id;
        
        switch ($proceso_id){
            case config('admision.proceso.extraordinario'):
                $tipo_extraordinario_id = $inscripcion->tipo_extraordinario_id;

                switch ($tipo_extraordinario_id) {
                    case config('admision.tipo_extraordinario.Primeros_Puestos'):
                        $colegio = $inscripcion->postulante->colegio;
                        if($colegio->nivel_colegio != 2) {// si el colegio no es coar
                            $colegio_id = $inscripcion->postulante->colegio_id;
                            $incriptionsNumber = Inscripcion::where('proceso_fase_id',$inscripcion->proceso_fase_id)
                                                ->where('tipo_extraordinario_id',$tipo_extraordinario_id)
                                                ->whereIn('estado',[config('admision.estado_inscripcion.pre_inscrito_aceptado'),config('admision.estado_inscripcion.inscrito')])
                                                ->whereHas('postulante',function ($query) use($colegio_id){
                                                    $query->where('colegio_id',$colegio_id);
                                                })->get()->count();
                            if($incriptionsNumber>1){
                                $result = ['errorMessage' => 'Existen dos preincripciones aceptadas  para Primeros Puestos con este colegio: '.$colegio->nombre,'error'=>true];
                            }
                        }
                        break;
                    
                    default:
                        # code...
                        break;
                }
                break;
            default:
                break;
        }
        //$result = ['errorMessage' => 'Existen dos preincripciones aceptadas para este colegio','error'=>true];
        return $result;
    }
}
