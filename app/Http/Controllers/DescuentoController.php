<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\Exoneracion;
use App\Models\User;
use App\Models\Inscripcion;
use App\Models\Postulante;
use App\Models\Recibo;
use App\Models\ReciboConcepto;
use App\Models\BancoBcp;
use App\Models\ConceptoMonto;

class DescuentoController extends Controller
{
    public function searchPostulante(Request $request)
    {
        $request->validate([
            'proceso_fase_id' => 'required|integer',
            'field' => 'required|string',
            'keywords' => 'required|string',
        ]);

        switch ($request->field) {
            case 'ndoc':
                $searchField = 'users.ndoc';
                break;
            case 'nombre_completo':
                $searchField = User::raw("UPPER(CONCAT(firstname, ' ',fathername, ' ', mothername))");
                $user = User::where(\DB::raw("UPPER(CONCAT(firstname, ' ',fathername, ' ', mothername))"), 'ilike', '%' . $request->keywords . '%')->first();
                break;
            case 'email':
                $searchField = 'users.email';
                $user = User::where('email', $request->keywords)->first();
                break;
            case 'codigo_web':
                $searchField = 'inscripciones.codigo_web';
                $inscripcion = Inscripcion::with('postulante.user')->where('codigo_web',$request->keywords)->first();
                $user = optional(optional($inscripcion)->postulante)->user;
                break;
            default:
                $searchField = 'users.ndoc';
                $request->field = 'ndoc';
                break;
        }

        $exoneracion = null;
        if($request->field == 'ndoc' || !empty($user)){
            $exoneracion = Exoneracion::select('ed_ndoc', 'ed_monto')
                ->whereIn('ed_tipo', ['I', 'T'])
                ->where('ed_ndoc', $request->field == 'ndoc' ? $request->keywords : $user->ndoc)
                ->first();
        }
        
        if(!$exoneracion){
            $postulantes = \DB::table('users')
            ->leftJoin('postulantes', 'users.id', '=', 'postulantes.user_id')
            ->leftJoin('inscripciones', 'postulantes.id', '=', 'inscripciones.postulante_id')
            ->leftJoin('proceso_fases', 'proceso_fases.id', '=', 'inscripciones.proceso_fase_id')
            ->select(
                'users.id',
                \DB::raw("CONCAT(users.fathername, '/', users.mothername, ', ' , users.firstname) as nombre"),
                'users.email',
                'users.docu_tipo_id',
                'users.ndoc',
                'users.created_at',
                'postulantes.id as postulante_id',
                'inscripciones.id as inscripcion_id',
                //'postulantes.colegio_id as colegio',
            )
            ->where('proceso_fases.id', $request->proceso_fase_id)
            //->where('inscripciones.estado','!=',3)  // no se porque filtra
            ->where($searchField, 'ilike', '%' . $request->keywords . '%')
            ->orderBy('nombre')
            //->groupBy('users.id', 'users.fathername', 'users.mothername', 'users.firstname', 'users.email', 'users.docu_tipo_id', 'users.ndoc', 'users.created_at', 'inscripciones.id', 'postulantes.id', 'proceso_fases.nombre')
            ->get();
        }        

        return $postulantes;
    }

    public function mostrarRecibo(Inscripcion $inscripcion)
    {
        $suficiencia = false;
        //$recibo = Recibo::where('inscripcion_id', $inscripcion_id)->first();
        //$recibo = Recibo::with('recibo_conceptos.concepto_monto.concepto')->where('inscripcion_id', $inscripcion->id)->get();

        $recibos = \DB::table('recibos as r')
            ->join('recibo_conceptos as rc', 'rc.recibo_id', '=', 'r.id')
            ->join('concepto_montos as cm', 'cm.id', '=', 'rc.concepto_monto_id')
            ->join('conceptos as c', 'c.id', '=', 'cm.concepto_id')
            ->select('r.id', 'r.monto_calculado', 'r.monto_pagado', 'r.monto_total', 'r.descuento as descuento_recibo', 'nro_resolucion', 'r.fecha_pagado', 'rc.concepto_monto_id', 'rc.monto_actual as monto_concepto', 'rc.descuento', \DB::raw("CASE WHEN rc.monto_descontado is not null THEN rc.monto_descontado ELSE rc.monto_actual END as monto_a_pagar"), 'cm.tipo_postulante', 'cm.tipo_colegio', 'cm.monto as monto_real', 'c.nombre as concepto', 'c.estado')
            ->where('r.inscripcion_id', $inscripcion->id)
            ->where('c.id', '!=', config('admision.suficiencia_id'))    // 5
            ->orderBy('c.id')
            ->get();

        foreach($recibos as $r){
            $r->_showDetails = true;
        }

        return Inertia::render('Operador/Operaciones/Descuentos/MostrarRecibo', [
            'recibos' => $recibos,
            'suficiencia' => $suficiencia,
            'nombre' => $inscripcion->postulante->user->full_name,
            'ndoc' => $inscripcion->postulante->user->ndoc,
            'modalidad' => $inscripcion->proceso_fase->nombre,
            'inscripcion_id' => $inscripcion->id
        ]);
    }

    public function mostrarReciboReintegro(Inscripcion $inscripcion)
    {
        $suficiencia = false;
        //$recibo = Recibo::where('inscripcion_id', $inscripcion_id)->first();
        //$recibo = Recibo::with('recibo_conceptos.concepto_monto.concepto')->where('inscripcion_id', $inscripcion->id)->get();

        $recibos = \DB::table('recibos as r')
            ->join('recibo_conceptos as rc', 'rc.recibo_id', '=', 'r.id')
            ->join('concepto_montos as cm', 'cm.id', '=', 'rc.concepto_monto_id')
            ->join('conceptos as c', 'c.id', '=', 'cm.concepto_id')
            ->select('r.id', 'r.monto_calculado', 'r.monto_pagado', 'r.monto_total', 'r.descuento as descuento_recibo', 'nro_resolucion', 'r.fecha_pagado', 'rc.concepto_monto_id', 'rc.monto_actual as monto_concepto', 'rc.descuento', 'rc.monto_descontado as monto_a_pagar', 'cm.tipo_postulante', 'cm.tipo_colegio', 'cm.monto as monto_real', 'c.nombre as concepto', 'c.estado')
            ->where('r.inscripcion_id', $inscripcion->id)
            ->where('c.id', '!=', config('admision.suficiencia_id'))    // 5
            ->orderBy('c.id')
            ->get();

        foreach($recibos as $r){
            $r->_showDetails = true;
        }

        return Inertia::render('Operador/Operaciones/Reintegros/MostrarRecibo', [
            'recibos' => $recibos,
            'suficiencia' => $suficiencia,
            'nombre' => $inscripcion->postulante->user->full_name,
            'ndoc' => $inscripcion->postulante->user->ndoc,
            'modalidad' => $inscripcion->proceso_fase->nombre,
            'inscripcion_id' => $inscripcion->id
        ]);
    }

    public function mostrarRetiro(Inscripcion $inscripcion)
    {
        
        $inscripcion = Inscripcion::where('id',$inscripcion->id)->first();

        return Inertia::render('Operador/Operaciones/Retiros/MostrarRetiro', [
            'nombre' => $inscripcion->postulante->user->full_name,
            'ndoc' => $inscripcion->postulante->user->ndoc,
            'modalidad' => $inscripcion->proceso_fase->nombre,
            'inscripcion_id' => $inscripcion->id,
            'inscripcion_estado' => $inscripcion->estado,
            'inscripcion_resolucion' => $inscripcion->nro_resolucion,
        ]);
    }

    /**
     * Aplica un descuento en los conceptos de los recibos seleccionados por el operador.
     */
    public function aplicarDescuentos(Request $request)
    {
        $request->validate([
            'recibo_concepto_ids' => 'required|array',
            'recibo_concepto_ids.*' => 'required|array|size:2',
            'descuento' => 'required|numeric',
            'nro_resolucion' => 'required',
            'monto_calculado_total' => 'sometimes|numeric',
            'inscripcion_id' => 'required|integer'
        ]);

        $recibo_ids = [];
        foreach($request->recibo_concepto_ids as $rc){
            $recibo_ids[$rc[0]][] = $rc[1];
        }

        try {
            \DB::beginTransaction(); 

            $recibos = Recibo::with('recibo_conceptos')->whereIn('id', array_keys($recibo_ids))->get();

            $monto_total_con_descuento = 0;
            // Aplicar descuentos
            foreach($recibo_ids as $recibo_id => $concepto_monto_ids){
                // encontrar su recibo
                $recibo = $recibos->where('id', $recibo_id)->first();
                
                // Verificar que este recibo no se pago aun
                if($recibo->fecha_pagado || $recibo->monto_pagado){
                    throw new \Exception("Un recibo seleccionado ya fue pagado");
                }

                // Verificar que el recibo no ha recibido un descuento
                if($recibo->descuento){
                    throw new \Exception("Un recibo seleccionado ya tiene un descuento");
                }

                // Aplicar el descuento a los montos
                //foreach($concepto_monto_ids as $cm_id){
                $monto_total = 0;
                foreach($recibo->recibo_conceptos as $recibo_concepto){
                    if(in_array($recibo_concepto->concepto_monto_id, $concepto_monto_ids)){
                        // Verificar que no se ha aplicado un descuento al monto
                        if($recibo_concepto->descuento){
                            throw new \Exception("Un concepto seleccionado ya tiene un descuento");
                        }

                        // Aplicar el descuento al concepto
                        $recibo_concepto->monto_descontado = sprintf("%.2f", $recibo_concepto->monto_actual - $recibo_concepto->monto_actual*((float)$request->descuento/100));
                        $recibo_concepto->descuento = $request->descuento;
                        $recibo_concepto->save();
                    } 
                    
                    $monto_total += $recibo_concepto->monto_descontado ? $recibo_concepto->monto_descontado : $recibo_concepto->monto_actual;
                }

                // Guardar el monto total con descuento del recibo 
                $recibo->monto_total = $monto_total <= 0 ? 5 : $monto_total;
                $recibo->descuento = $request->descuento;
                $recibo->nro_resolucion = $request->nro_resolucion;
                $recibo->save();

                $monto_total_con_descuento += $recibo->monto_total;
            }

            $inscripcion = Inscripcion::where('id',$request->inscripcion_id)->first();
            $postulante = Postulante::where('id',$inscripcion->postulante_id)->first();

            // Actualizar cada recibo en la tabla bancoBcp
            foreach($recibos as $r){
                $pago = BancoBcp::where('insc_id',$inscripcion->id)
                             ->where('post_id',$inscripcion->postulante_id)
                             ->where('ndoc',$postulante->user->ndoc)
                             ->where('anho',$inscripcion->proceso_fase->anho)
                             ->where('insc_codi_web',$inscripcion->codigo_web)
                             ->where('esta_id',1)
                             ->where('tipo_pag', $r->tipo_pag)
                             ->first();
 
                if(!empty($pago)){
                    if($pago->flag == 0){   // No enviado
                        $pago->mont_calc = $r->monto_total;
                        $pago->nro_reso = $r->nro_resolucion;
                        $pago->dscto = $r->descuento;
                        $pago->update();
                    } else {
                        $pago->mont_calc = $r->monto_total;
                        $pago->nro_reso = $r->nro_resolucion;
                        $pago->dscto = $r->descuento; 
                        $pago->oper = 'M';
                        $pago->flag = '0';
                        $pago->update();
                    }
                }
            }
            
            $result = ['successMessage' => 'Los montos han sido descontados con exito!'];
            \DB::commit();
        } catch (\Exception $e) {
            \DB::rollBack();
            \Log::warning('AplicarDescuento, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());
            $result = ['errorMessage' => 'No se pudo aplicar el descuento. Ha ocurrido una exepcion: '.$e->getMessage()];
        }

        return redirect()->back()->with($result);
    }

    public function aplicarReintegros(Request $request)
    {
        $request->validate([
            'nro_resolucion' => 'sometimes|required',
            'monto_calculado_total' => 'sometimes|numeric',
            'inscripcion_id' => 'required|integer'
        ]);

        try {
            \DB::beginTransaction(); 

            $inscripcion = Inscripcion::where('id', $request->inscripcion_id)->first();

            $concepto_monto_reintegro = ConceptoMonto::where('proceso_id', $inscripcion->proceso_fase->proceso_id)->where('estado', true)->where('concepto_id','=', config('admision.reintegro_id'))->first();

            $monto_total = $request->monto_calculado_total;

            $recibo = new Recibo();
            $recibo->inscripcion_id = $request->inscripcion_id;
            $recibo->monto_calculado = $monto_total;
            $recibo->monto_total = $monto_total;
            $recibo->cajero = 'sisadmision';
            $recibo->nro_resolucion = $request->nro_resolucion;
            $recibo->tipo_pag = 'R';
            $recibo->save();

            // Agregar el detalle del recibo
            $nuevo_concepto = ReciboConcepto::create([
                'recibo_id' => $recibo->id,
                'concepto_monto_id' => $concepto_monto_reintegro->id,
                'monto_actual' => $monto_total,
            ]);
            
            $result = ['successMessage' => 'Se ha generado el reintegro con exito!'];
            \DB::commit();
        } catch (\Exception $e) {
            \DB::rollBack();
            \Log::warning('AplicarReintegro, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());
            $result = ['errorMessage' => 'No se pudo aplicar el reintegro. Ha ocurrido una exepcion: '.$e->getMessage()];
        }

        return redirect()->back()->with($result);
    }

    public function aplicarRetiros(Request $request)
    {
        $request->validate([
            'nro_resolucion' => 'sometimes|required',
            'inscripcion_id' => 'required|integer'
        ]);
        try {
            \DB::beginTransaction(); 

            $inscripcion = Inscripcion::where('id', $request->inscripcion_id)->first();

            $resolucion = Inscripcion::where('nro_resolucion', 'ilike', '%' . $request->nro_resolucion . '%')->first();
            if($resolucion && $request->nro_resolucion == $resolucion->nro_resolucion){
                $result = ['errorMessage' => 'La resolución ya fue asignada a otra inscripcion'];
                \DB::commit();
            }else{
            $inscripcion->nro_resolucion = $request->nro_resolucion;
            $inscripcion->estado = '4';
            $inscripcion->update();
            
            $result = ['successMessage' => 'Se ha efectuado el retiro con exito!'];
            \DB::commit();
            }
        } catch (\Exception $e) {
            \DB::rollBack();
            \Log::warning('AplicarRetiro, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());
            $result = ['errorMessage' => 'No se pudo aplicar el retiro. Ha ocurrido una exepcion: '.$e->getMessage()];
        }

        return redirect()->back()->with($result);
    }
}