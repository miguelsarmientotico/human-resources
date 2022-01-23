<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\Inscripcion;
use App\Models\Document;
use App\Models\ProcesoFase;
use App\Models\DocuTipo;
use App\Models\Colegio;
use App\Models\Ubigeo;
use App\Models\Escuela;
use App\Models\Atencion;
use App\Models\Aula;
use App\Models\Area;
use App\Models\Turno;
use App\Models\User;
use App\Models\ExamenTipo;
use App\Models\CarnetDescarga;
use App\Models\AdmisionEscuela;
use App\Models\ProcesoFaseAula;
use App\Models\Recibo;
use App\Models\TipoExtraordinario;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Notifications\TurnosAgotados;


class InscripcionController extends Controller
{
    public function index()
    {
        $postulante = auth()->user()->postulante;
        $inscripciones = \DB::table('inscripciones as i')
            ->join('proceso_fases as pf', 'pf.id', '=', 'i.proceso_fase_id')
            ->join('procesos as pr', 'pr.id', '=', 'pf.proceso_id')
            ->join('fases as f', 'f.id', '=', 'pf.fase_id')
            ->leftJoin('tipo_extraordinarios as t', 't.id', '=', 'i.tipo_extraordinario_id')
            ->select('i.id', 'i.postulante_id', 'i.estado', 'i.proceso_fase_id', 't.descripcion as tipo_extraordinario', 'pr.descripcion as proceso', 'f.descripcion as fases', 'pf.anho', 'i.created_at', 'i.updated_at', 'i.finished_at')
            ->where('i.postulante_id', $postulante->id)
            //->whereNull('i.finished_at')        // Que no hayan finalizado?
            ->get();
        
        return Inertia::render('Seguimiento/Index', [
            'postulante' => $postulante,
            'inscripciones' => $inscripciones
        ]);
    }

    public function seguimiento($inscripcion_id)
    {
        $postulante = auth()->user()->postulante;
        //$inscripcion_id = $postulante->inscripciones[0]->id;
        $inscripcion = Inscripcion::find($inscripcion_id);

        if(!$postulante){
            return redirect('modalidades');
        }

        /*$inscripcion = \DB::table('inscripciones as i')
            ->join('postulantes as p', 'p.id', '=', 'i.postulante_id')
            ->join('proceso_fases as pf', 'pf.id', '=', 'i.proceso_fase_id')
            ->join('procesos as pr', 'pr.id', '=', 'pf.proceso_id')
            ->join('fases as f', 'f.id', '=', 'pf.fase_id')
            ->leftJoin('tipo_extraordinarios as t', 't.id', '=', 'i.tipo_extraordinario_id')
            ->select('i.id', 'i.postulante_id','i.created_at', 'i.estado', 'i.nues', 'i.nro_expediente', 'i.proceso_fase_id', 'i.correo_ceprunsa', 't.descripcion as tipo_extraordinario', 'pr.descripcion as proceso', 'f.descripcion as fases', 'pf.anho')
            ->where('i.id', $inscripcion_id)
            ->where('p.id', $postulante->id)
            ->first();*/

        if(!$inscripcion){
            return redirect('modalidades');
        }
        
        $atenciones = \DB::table('atenciones as a')
            ->select('a.id', 'a.estado', 'a.razon', 'a.fecha_asignado', 'a.fecha_atendido')
            ->where('a.inscripcion_id', $inscripcion->id)
            ->orderBy('a.fecha_asignado', 'asc')
            ->get();
        
        $escuela = AdmisionEscuela::where('nues', $inscripcion->nues)->first();
        
        $turnos = ProcesoFaseAula::join('turnos', 'proceso_fase_aulas.turno_id', '=', 'turnos.id')
            ->select('turnos.id', 'turnos.descripcion', 'turnos.hora_inicio', 'turnos.hora_fin')
            ->where(\DB::raw('proceso_fase_aulas.capacidad'), '<', \DB::raw('proceso_fase_aulas.capacidad_maxima'))
            ->where('proceso_fase_aulas.area_id', $escuela->admision_area)
            ->where('proceso_fase_aulas.proceso_fase_id', $inscripcion->proceso_fase_id)
            ->distinct()
            ->orderBy('turnos.descripcion', 'asc')
            ->get();
        
        //$deuda = Recibo::where('inscripcion_id', $inscripcion->id)->whereColumn('monto_total', '<>', 'monto_calculado')->orWhere(\DB::raw('monto_pagado'), '<', \DB::raw('monto_total'))->orWhere('tipo_pag', 'R')->first();
        $recibos = Recibo::select(\DB::raw("COALESCE(monto_pagado, 0) as monto_pagado, monto_total, monto_calculado"), 'tipo_pag' )
            ->where('inscripcion_id', $inscripcion->id)->get();

        $modalidad = ProcesoFase::where('proceso_fases.id', $inscripcion->proceso_fase_id)
            ->join('procesos as p', 'p.id', '=', 'proceso_fases.proceso_id')
            ->join('fases as f', 'f.id', '=', 'proceso_fases.fase_id')
            ->select('proceso_fases.activo_conf', 'proceso_fases.activo_reg', 'proceso_fases.anho', 'proceso_fases.nombre', 'proceso_fases.descargar_carnet', 
            'proceso_fases.descargar_carnet_suficiencia', 'proceso_fases.fase_id', 'proceso_fases.proceso_id', 'p.descripcion as proceso', 'f.descripcion as fase')
            ->first();
        
        $tipo_extraordinario = null;
            if (!empty($inscripcion->tipo_extraordinario_id)) {
                $tipo_extraordinario = TipoExtraordinario::find($inscripcion->tipo_extraordinario_id);
            }

        return Inertia::render('Seguimiento/EstadoInscripcion', [
            'inscripcion' => $inscripcion,
            'atenciones' => $atenciones,
            'escuela' => $escuela,
            'turnos' => $turnos,
            'modalidad' => $modalidad,
            'recibos' => $recibos,
            'tipo_extraordinario' => $tipo_extraordinario,
        ]);
    }

    public function observaciones(Request $request)
    {
        $validated = $request->validate([
            'inscripcion_id' => 'required|integer',
            'atencion_id' => 'required|integer'
        ]);

        $postulante = auth()->user()->postulante;
        if(!$postulante){
            //return redirect('dashboard');
            return redirect('modalidades');
        }

        $inscripcion = \DB::table('inscripciones as i')
            ->join('postulantes as p', 'p.id', '=', 'i.postulante_id')
            ->join('proceso_fases as pf', 'pf.id', '=', 'i.proceso_fase_id')
            ->join('procesos as pr', 'pr.id', '=', 'pf.proceso_id')
            ->join('fases as f', 'f.id', '=', 'pf.fase_id')
            ->leftJoin('tipo_extraordinarios as t', 't.id', '=', 'i.tipo_extraordinario_id')
            ->select('i.id', 'i.postulante_id','i.created_at', 'i.estado', 'i.proceso_fase_id', 'i.tipo_extraordinario_id', 't.descripcion as tipo_extraordinario', 'pr.descripcion as proceso', 'f.descripcion as fases', 'pf.anho')
            ->where('i.id', $validated['inscripcion_id'])
            ->where('p.id', $postulante->id)
            ->first();

        $documentacion = \DB::table('documents as d')
            ->join('tipodocs as tp', 'tp.id', '=', 'd.tipodoc_id')
            ->select('d.id as id', 'd.inscripcion_id as inscripcion_id', 'd.docname as docname', 'd.tipodoc_id as tipodoc_id', 'tp.titulo', 'tp.descripcion', 'tp.ext_permitida as ext_permitida', 'd.created_at as created_at', 'd.archivo_id')
            ->where('d.inscripcion_id', $validated['inscripcion_id'])
            ->orderBy('tp.id', 'ASC')
            ->get();
        
        $atencion = \DB::table('atenciones as a')
            ->select('a.id', 'a.estado', 'a.razon', 'a.doc_observados', 'a.indicador')
            ->where('a.id', $validated['atencion_id'])->first();

        $modalidad = \DB::table('proceso_fases')
            ->join('procesos as p', 'p.id', '=', 'proceso_fases.proceso_id')
            ->join('fases as f', 'f.id', '=', 'proceso_fases.fase_id')
            ->select('proceso_fases.id', 'proceso_fases.nombre', 'proceso_fases.anho', 'proceso_fases.proceso_id', 'proceso_fases.fase_id', 'p.descripcion as proceso', 'f.descripcion as fase')
            ->where('proceso_fases.id', $inscripcion->proceso_fase_id)
            ->first();
        
        $tipo_extraordinario = null;
            if (!empty($inscripcion->tipo_extraordinario_id)) {
                $tipo_extraordinario = TipoExtraordinario::find($inscripcion->tipo_extraordinario_id);
            }

        return Inertia::render('Seguimiento/Observaciones', [
            'documentacion' => $documentacion,
            'atencion' => $atencion,
            'inscripcion' => $inscripcion,
            'modalidad' => $modalidad,
            'tipo_extraordinario' => $tipo_extraordinario,
        ]);
    }

    public function mostrarTableroOperador()
    {
        $inscripciones = Inscripcion::select('id', 'estado', 'created_at')->where('estado', 1)->orderBy('created_at')->get();

        return Inertia::render('Operador/Index', [
            'cola_inscripciones' => $inscripciones
        ]);
    }

    public function getTotalPreinscritos($proceso_fase_id){
        $total = \DB::table('inscripciones')->where('proceso_fase_id', $proceso_fase_id)->where('estado', 1)->count();
        return response()->json(['total' => $total], 200);
    }

    public function generarpdf(Inscripcion $inscripcion)
    {               
        $user = auth()->user();
        $postulante = $user->postulante;
        if(!$postulante){
            return redirect('modalidades');
        }

        $proceso_fase = ProcesoFase::find($inscripcion->proceso_fase_id);
        $escuela = Escuela::select('nesc')->where('nues', $inscripcion->nues)->first();

        $docu_tipo = DocuTipo::find($user->docu_tipo_id);
        $colegio = Colegio::find($postulante->colegio_id);

        $recibos = Recibo::select('monto_total', 'tipo_pag')->where('inscripcion_id', $inscripcion->id)->get();
        
        $monto_pagar = $recibos->where('tipo_pag', 'I')->first()->monto_total;
        $cuarto_recibo = $recibos->where('tipo_pag', 'P1')->first();

        if($cuarto_recibo){
            $monto_pagar = $monto_pagar + $cuarto_recibo->monto_total;
        }

        if($inscripcion->tipo_extraordinario_id != '3' && $inscripcion->tipo_extraordinario_id != '4' && $inscripcion->tipo_extraordinario_id != '5'){
            $monto_pagar = $monto_pagar + $recibos->where('tipo_pag', 'PE')->first()->monto_total;
        }

        $ubigeo_colegio = Ubigeo::where('ubigeo',$colegio->ubig_dire_id)->first();

        $dpto_colegio = \DB::table('ubigeos as u')
            ->select('u.description')
            ->where('u.dpto', $ubigeo_colegio->dpto)
            ->where('u.prov', '00')
            ->where('u.dist', '00')
            ->first();
        $prov_colegio = \DB::table('ubigeos as u')
            ->select('u.description')
            ->where('u.dpto', $ubigeo_colegio->dpto)
            ->where('u.prov', $ubigeo_colegio->prov)
            ->where('u.dist', '00')
            ->first();
        $dist_colegio = \DB::table('ubigeos as u')
            ->select('u.description')
            ->where('u.dpto', $ubigeo_colegio->dpto)
            ->where('u.prov', $ubigeo_colegio->prov)
            ->where('u.dist', $ubigeo_colegio->dist)
            ->first();

        set_time_limit(300);
        $pdf = \PDF::loadView('pdf.constancia_preinscripcion', 
            [
                'user'  => $user,
                'proceso_fase' => $proceso_fase,
                'postulante'  => $postulante,
                'inscripcion'  => $inscripcion,
                'documento'  => $docu_tipo->desc,
                'colegio'  => $colegio->nombre,
                'monto_pagar' => $monto_pagar,
                'recibos' => $recibos,
                'colegio_lugar' => $dpto_colegio->description . " - " .
                                    $prov_colegio->description . " - " .
                                    $dist_colegio->description,
                'escuela'  => $escuela->nesc,
            ]);    
        $pdf->setPaper('A4', 'landscape');               
        return $pdf->download("constancia_preinscripcion_.pdf");
    }

    public function subirArchivos(Atencion $atencion)
    {
        $inscripcion = $atencion->inscripcion;
        $postulante = $inscripcion->postulante;
        $documentacion = \DB::table('documents as d')
            ->join('tipodocs as tp', 'tp.id', '=', 'd.tipodoc_id')
            ->select('d.id as id', 'd.inscripcion_id as inscripcion_id', 'd.docname as docname', 'd.tipodoc_id as tipodoc_id', 'tp.descripcion as descripcion', 'tp.titulo as titulo', 'd.created_at as created_at', 'd.archivo_id')
            ->where('d.inscripcion_id', $inscripcion->id)
            ->orderBy('id', 'ASC')
            ->get();

        // updated
        // $proceso_fase = $inscripcion->proceso_fase;
        // $tipo_extraordinario_id = $inscripcion->tipo_extraordinario_id;
        // $documentacion_para_proceso_query = \DB::table('documentacion_procesos as d')
        //     ->join('tipodocs as t', 't.id', '=', 'd.tipodoc_id')
        //     ->select('d.id', 'd.proceso_id', 'd.tipo_extraordinario_id', 'd.tipodoc_id', 't.titulo', 't.descripcion', 't.ext_permitida')
        //     ->where('proceso_id', $proceso_fase->proceso_id);

        // if($proceso_fase->proceso_id == config('admision.proceso.extraordinario')){
        //     $documentacion_para_proceso_query->where('tipo_extraordinario_id', $tipo_extraordinario_id);
        // }
        //     $documentacion_para_proceso_query->where('d.estado', true)
        //     ->orderBy('t.id', 'ASC')
        //     ->get();
        // $documentacion = $documentacion_para_proceso_query->get();
        
        return Inertia::render('Operador/Validaciones/SubirArchivos', [
            'atencion' => $atencion,
            'postulante' => $postulante,
            'inscripcion' => $inscripcion,
            'documentacion' => $documentacion,
        ]);
    }

    public function generarpdfFinal(Inscripcion $inscripcion)
    {
        //\Log::info($inscripcion);   
        
        $user = auth()->user();
        $postulante = $user->postulante;
        if(!$postulante){
            return redirect('modalidades');
        }

        $area = AdmisionEscuela::where('nues', $inscripcion->nues)->select('admision_area')->first();
        $area_ = Area::find($area->admision_area);
        $proceso_fase = ProcesoFase::find($inscripcion->proceso_fase_id);
        $info_grupo = ProcesoFaseAula::find($inscripcion->proceso_fase_aula_id);
        $turno = null;
        if($info_grupo){
            $turno = Turno::where('id', $info_grupo->turno_id)->select(DB::raw("TO_CHAR(hora_inicio,'HH24:MI') AS inicio"), DB::raw("TO_CHAR(hora_fin,'HH24:MI') AS fin"), 'descripcion')->first();
        }

        $year = now()->year;
        $path = $year.'/'.$proceso_fase->id.'/'.$user->id.'/fotos';
        $storage = storage_path('app/public').'/'.$path.'/1624316083.jpeg';
        $documento=Document::where('inscripcion_id',$inscripcion->id)->where('tipodoc_id',1)->first();//tipodoc_id== foto
        //$photo_path=storage_path('app/public').'/'.$documento->archivo->path;
        $photo_path=$documento->archivo->path;
        if (!Storage::exists($photo_path)) {            
            \Log::error("No se encuentra una foto para el diploma");
            abort(404);
        }
        $file=Storage::get($photo_path);
        $foto = base64_encode($file);

        set_time_limit(300);
        $pdf = \PDF::loadView('pdf.constancia_inscripcion', 
            [
                'user'  => $user,
                'proceso_fase' => $proceso_fase,
                'inscripcion'  => $inscripcion,
                'foto' => $foto,
                'area' => $area->admision_area,
                'area_' => $area_->sigla,
                'info_grupo' => $info_grupo,
                'turno' => $turno,
            ]);    
        $pdf->setPaper('A4', 'portrait');               
        return $pdf->download("ficha_inscripcion_" . $user->ndoc . ".pdf");
    }

    public function generarPDFCarnet(Inscripcion $inscripcion)
    {
        \Log::info("Descargando carnet " . $inscripcion->id); 
        
        $user = auth()->user();
        $postulante = $user->postulante;
        /*if(!$postulante){
            return redirect('modalidades');
        }*/

        $area = AdmisionEscuela::where('nues', $inscripcion->nues)->select('admision_area')->first();
        $proceso_fase = ProcesoFase::find($inscripcion->proceso_fase_id);

        $year = now()->year;
        $path = $year.'/'.$proceso_fase->id.'/'.$user->id.'/fotos';
        $storage = storage_path('app/public').'/'.$path.'/1624316083.jpeg';
        $documento=Document::where('inscripcion_id',$inscripcion->id)->where('tipodoc_id',1)->first();//tipodoc_id== foto

        $photo_path=$documento->archivo->path;
        if (!Storage::exists($photo_path)) {            
            \Log::error("No se encuentra una foto para el diploma");
            abort(404);
        }
        $file=Storage::get($photo_path);
        $foto = base64_encode($file);

        set_time_limit(300);
        //$pdf = \PDF::loadView('pdf.carnet');
        $pdf = \PDF::loadView('pdf.carnet', 
            [
                'user'  => $user,
                'proceso_fase' => $proceso_fase,
                'inscripcion'  => $inscripcion,
                'foto' => $foto,
                'area' => $area->area,
            ]); 
        $pdf->setPaper('A4', 'portrait'); 
        
        $local_datetime = Carbon::now('America/Lima');

        $examen_tipo = ExamenTipo::where('estado', true)->first();

        $carnet_descarga = new CarnetDescarga();
        $carnet_descarga->inscripcion_id = $inscripcion->id;
        $carnet_descarga->fecha_registro = $local_datetime->format('Y-m-d H:i:s');
        $carnet_descarga->examen_tipo_id = $examen_tipo->id;

        $carnet_descarga->save();
        
        return $pdf->download("carnet_" . $user->ndoc . ".pdf");
    }

    public function seleccionarGrupo(Request $request)
    {
        $validated = $request->validate([
            'inscripcion' => 'required',
            'turno' => 'required',
        ]);
        
        $inscripcion = Inscripcion::find($request->inscripcion);
        $escuela = AdmisionEscuela::where('nues', $inscripcion->nues)->first();
        $grupo = ProcesoFaseAula::where('turno_id', $request->turno)
            ->where(\DB::raw('capacidad'), '<', \DB::raw('capacidad_maxima'))
            ->where('proceso_fase_aulas.area_id', $escuela->admision_area)
            ->orderBy('id', 'ASC')
            ->first();

        if($grupo){
            $grupo->capacidad += 1;
            $grupo->save();

            $last_nro_exp = Inscripcion::max('nro_expediente');
            $inscripcion->proceso_fase_aula_id = $grupo->id;
            $inscripcion->nro_expediente = $last_nro_exp + 1;
            $inscripcion->estado = '3';
            $inscripcion->finished_at = now();
            $inscripcion->correo_ceprunsa = $this->generarCorreoCeprunsa($inscripcion);
            $inscripcion->save();

            $msg = 'Se registró su matrícula exitosamente.';
            $status = true;

            //Verificar si aun quedan cupos en tal turno para notificar al supervisor
            $grupo_libre = ProcesoFaseAula::where('turno_id', $request->turno)
                ->where(\DB::raw('capacidad'), '<', \DB::raw('capacidad_maxima'))
                ->where('proceso_fase_aulas.area_id', $escuela->admision_area)
                ->first();

            if(!$grupo_libre){
                $supervisores = User::role('Supervisor')->with('operador')->get();
                foreach($supervisores as $s){
                    $s->notify(new TurnosAgotados($request->turno, $grupo->area->descripcion));
                }
            }
        } else {
            $msg = 'Se acabaron los cupos para el turno seleccionado.';
            $status = false;
        }
        return response()->json(['mensaje' => $msg, 'status' => $status, 'info' => $inscripcion->correo_ceprunsa]);
    }

    public function generarCorreoCeprunsa($inscripcion)
    {
        $user = $inscripcion->postulante->user;
        $primer_nombre = strtolower(strtok($this->eliminar_acentos($user->firstname), " "));
        if(trim($user->fathername) == '-'){
            $apellido_paterno = strtolower($this->eliminar_acentos(str_replace(' ', '', $user->mothername)));
        } else {
            $apellido_paterno = strtolower($this->eliminar_acentos(str_replace(' ', '', $user->fathername)));
        }
        return $primer_nombre . '.' .  $apellido_paterno . '.' . $inscripcion->nro_expediente . '@cepr.unsa.pe';
    }

    function eliminar_acentos($cadena){
        //Reemplazamos la A y a
		$cadena = str_replace(
            array('Á', 'À', 'Â', 'Ä', 'á', 'à', 'ä', 'â', 'ª'),
            array('A', 'A', 'A', 'A', 'a', 'a', 'a', 'a', 'a'),
            $cadena
            );
     
            //Reemplazamos la E y e
            $cadena = str_replace(
            array('É', 'È', 'Ê', 'Ë', 'é', 'è', 'ë', 'ê'),
            array('E', 'E', 'E', 'E', 'e', 'e', 'e', 'e'),
            $cadena );
     
            //Reemplazamos la I y i
            $cadena = str_replace(
            array('Í', 'Ì', 'Ï', 'Î', 'í', 'ì', 'ï', 'î'),
            array('I', 'I', 'I', 'I', 'i', 'i', 'i', 'i'),
            $cadena );
     
            //Reemplazamos la O y o
            $cadena = str_replace(
            array('Ó', 'Ò', 'Ö', 'Ô', 'ó', 'ò', 'ö', 'ô'),
            array('O', 'O', 'O', 'O', 'o', 'o', 'o', 'o'),
            $cadena );
     
            //Reemplazamos la U y u
            $cadena = str_replace(
            array('Ú', 'Ù', 'Û', 'Ü', 'ú', 'ù', 'ü', 'û'),
            array('U', 'U', 'U', 'U', 'u', 'u', 'u', 'u'),
            $cadena );
     
            //Reemplazamos la N, n, C y c
            $cadena = str_replace(
            array('Ñ', 'ñ', 'Ç', 'ç'),
            array('N', 'n', 'C', 'c'),
            $cadena
            );
            
            return $cadena;
    }
}