<?php

namespace App\Http\Controllers;

use App\Models\Alumno;
use App\Models\DireccionAlumno;
use App\Models\Ubigeo;
use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\Postulante;
use App\Models\Escuela;
use App\Models\DocuTipo;
use App\Models\ProcesoFase;
use App\Models\DocumentacionProceso;
use App\Models\Inscripcion;
use App\Models\Archivo;
use App\Models\Document;
use App\Models\Atencion;
use App\Http\Requests\PreinscribirRequest;
use App\Models\Colegio;
use App\Models\ConceptoMonto;
use App\Models\PostulanteAntiguo;
use App\Models\Recibo;
use App\Models\ReciboConcepto;
use App\Models\AdmisionEscuela;
use App\Models\TrasladosInternos;
use App\Models\ProcesoEscuela;
use App\Models\TipoExtraordinario;
use App\Models\AlumnoEscuela;
use Illuminate\Support\Str;
use App\Notifications\PreinscripcionAceptada;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PreInscripcionController extends Controller
{
    public function dirigir(Request $request)
    {
        $validated = $request->validate([
            'proceso_fase_id' => 'required|integer',
            'tipo_extraordinario_id' => 'nullable',
        ]);

        $postulante = Postulante::where('user_id', auth()->user()->id)->first();

        $proceso_fase_activo_insc = ProcesoFase::find($validated['proceso_fase_id']);

        $inscripcion = Inscripcion::where('postulante_id', $postulante->id)->where('proceso_fase_id', $validated['proceso_fase_id'])->first();
        if($inscripcion){
            return redirect()->route('preinscripciones.seguimiento.mostrar',  ['inscripcion_id' => $inscripcion->id]);

        }else{
            if($proceso_fase_activo_insc->activo_insc){
                if($postulante->revisado){
                    return redirect()->route('preinscripciones.formulario', ['proceso_fase_id' => $validated['proceso_fase_id'], 'tipo_extraordinario_id'  => $validated['tipo_extraordinario_id']]);
                }else{
                    return redirect()->route('preinscripciones.completar_datos');
                }
            }else{
                $result = ['errorMessage' => 'Las Preinscripciones para el proceso '.$proceso_fase_activo_insc->nombre.' han culminado'];
                return redirect('modalidades')->with($result);
            }
        }


        // Si no se ha inscrito en ningun proceso aun
        // if (!$postulante->insc) {
        //     if($postulante->revisado){
        //         return redirect()->route('preinscripciones.formulario', ['proceso_fase_id' => $validated['proceso_fase_id'], 'tipo_extraordinario_id'  => $validated['tipo_extraordinario_id']]);
        //     }else{
        //         return redirect()->route('preinscripciones.completar_datos');
        //     }
            
        // } else {
        //     $inscripcion = Inscripcion::where('postulante_id', $postulante->id)->where('proceso_fase_id', $validated['proceso_fase_id'])->first();
        //     if (empty($inscripcion)) {    // si no se ha inscrito en la modalidad seleccionada aun
        //         return redirect()->route('preinscripciones.completar_datos');
        //     } else {     
        //         return redirect()->route('preinscripciones.seguimiento.mostrar',  ['inscripcion_id' => $inscripcion->id]);
        //     }
        // }

        //$inscripcion = Inscripcion::where('postulante_id', $postulante->id)->where('proceso_fase_id', $proceso_fase_id)->first();
    }

    public function getFormulario($proceso_fase_id, $tipo_extraordinario_id = null)
    {
        $postulante = Postulante::with('user')->where('user_id', auth()->user()->id)->first();
        $inscripcion = Inscripcion::where('postulante_id', $postulante->id)->where('proceso_fase_id', $proceso_fase_id)->where('tipo_extraordinario_id', $tipo_extraordinario_id?:null)->first();

        if (!empty($inscripcion)) {
            return redirect('modalidades');
        }
        $proceso_fase = \DB::table('proceso_fases')
            ->join('procesos as p', 'p.id', '=', 'proceso_fases.proceso_id')
            ->join('fases as f', 'f.id', '=', 'proceso_fases.fase_id')
            ->select('proceso_fases.id', 'proceso_fases.nombre', 'proceso_fases.anho', 'proceso_fases.proceso_id', 'proceso_fases.fase_id', 'p.descripcion as proceso', 'f.descripcion as fase', 'proceso_fases.tipo_procedencia')
            ->where('proceso_fases.id', $proceso_fase_id)
            ->first();
            
        $escuelas_pre = ProcesoEscuela::with([
            'admision_escuela' => function($query){            
                $query->where('estado',true);
            }, 
            'admision_escuela.escuela_dufa' => function($query){            
                $query->select('nues', 'nesc')
                    ->where('nive', 'Z');
            }])
            ->where('proceso_id', $proceso_fase->proceso_id)
            ->where('tipo_extraordinario_id', $tipo_extraordinario_id?:null)
            ->where('estado', true)
            ->get();

        $tipo_extraordinario = null;
        $escuelas_origen = null;
        if (!empty($tipo_extraordinario_id)) {
            $tipo_extraordinario = TipoExtraordinario::find($tipo_extraordinario_id);
            if($tipo_extraordinario_id == '4'){ // Traslados internos
                $escuelas_pre = null;

                $dni = auth()->user()->ndoc;
                $escuelas_origen = AlumnoEscuela::with('alumno:cui,dic', 'escuela:nues,nesc')
                    ->whereHas('alumno', function ($query) use($dni) {
                        $query->where(function ($query) use($dni){
                            $query->where('dic', 'D' . $dni)
                            ->orWhere('dic', 'E' . $dni);
                        })
                            ->where('sede', '')
                            ->where('cond', 'A');
                    })    
                    ->whereHas('escuela', function ($query) {
                        $query->select('nues', 'nesc')
                            ->where('nive', 'Z');                 
                    })          
                    ->get();
            }
        }
        
        /*Escuela::select('nues', 'nesc')
            ->with(['admision_escuela' => function($query){            
                $query->where('estado',true); 
            }])
            ->where('nive', 'Z')
            ->orderBy('nesc')
            ->get()
            ->where('admision_escuela', '!=', null);*/
        
        //$escuelas_pre = array();

        // NO PUEDO REUTILIZAR LA FUNCION `getDocumentacionRequerida` POR EL JOIN
        $documentacion_para_proceso_query = \DB::table('documentacion_procesos as d')
            ->join('tipodocs as t', 't.id', '=', 'd.tipodoc_id')
            ->select('d.id', 'd.proceso_id', 'd.tipo_extraordinario_id', 'd.tipodoc_id', 't.titulo', 't.descripcion', 't.ext_permitida')
            ->where('proceso_id', $proceso_fase->proceso_id);

        if($proceso_fase->proceso_id == config('admision.proceso.extraordinario')){
            $documentacion_para_proceso_query->where('tipo_extraordinario_id', $tipo_extraordinario_id);
        }
            $documentacion_para_proceso_query->where('d.estado', true)
            ->orderBy('t.id', 'ASC')
            ->get();
            $documentacion_para_proceso = $documentacion_para_proceso_query->get();
            
        return Inertia::render('Preinscripcion/index', [
            'postulante' => $postulante,
            'modalidad' => $proceso_fase,
            'tipo_extraordinario' => $tipo_extraordinario,
            'escuelas_pre' => $escuelas_pre,
            'escuelas_origen' => $escuelas_origen,
            'documentacion_para_proceso' => $documentacion_para_proceso
        ]);
    }

    public function completarDatos()
    {
        $user = \Auth::user();
        //datos sisacad
        /* $datos_siac = \DB::table('acdiden as a')
                    ->leftJoin('acdidir as b', 'a.cui', '=', 'b.cui')
                    ->leftJoin('colegios as c', 'c.codigo', '=', 'b.ccol')
                    ->leftJoin('ubigeos as un', 'un.ubigeo', '=', 'lun')
                    ->select(\DB::raw("DISTINCT a.cui, b.dir, 
                        TRIM(SUBSTRING_INDEX(TRIM(apn),'/',1)) as appa,
                        TRIM(SUBSTRING_INDEX(SUBSTRING_INDEX(TRIM(apn),',',1),'/',-1)) as apma,
                        TRIM(SUBSTRING_INDEX(TRIM(apn),',',-1)) as nomb,
                        IF(length(fen)=8 and fen<>'00000000',CONCAT(SUBSTRING(fen,1,4),'-',SUBSTRING(fen,5,2),'-',SUBSTRING(fen,7,2)),fen) as fen,
                        IF(length(lun)=4,concat(lun,'00'),lun) as lun,
                        sex,
                        IF(SUBSTRING(dic,1,1)='D' or SUBSTRING(dic,1,1)='E','01','00') as doti_id,
                        SUBSTRING(dic,2) as dni, tel,mail,ccol,egre,c.nombre as colegio,un.id as ubig_naci_id, un.description as lugar_nacimiento"
                    ))
                    ->where('a.dic', '=',  'D')
                    ->first(); */
        //\Log::info($user->docu_tipo_id);
        $tipo_doc = DocuTipo::where('id', $user->docu_tipo_id)->select('desc')->first();            
        $paises = Ubigeo::select('id', 'pais', 'description', 'ubigeo')->whereNull('parent_id')->get();
        $departamentos = Ubigeo::select('id', 'dpto', DB::raw("CONCAT(description, ' - ', dpto) AS descodigo"), 'description')->where('parent_id', 1)->get();
        
        $postulante = Postulante::where('user_id', $user->id)->first();
        $post_antiguo = PostulanteAntiguo::where('post_ndoc', $user->ndoc)->first();
        $datos_siac = Alumno::with('direccion_alumno.colegio.ubigeo')->with('ubigeo_nacimiento')
            ->where('dic', 'D' . $user->ndoc)
            ->orWhere('dic', 'E' . $user->ndoc)
            ->first();

        if($postulante){
            $postulante->direccion_distrito_id=$postulante->ubigeo_direccion->id;//distrito
            $postulante->direccion_provincia_id=$postulante->ubigeo_direccion->ubigeo_parent->id;//departamento
            $postulante->direccion_departamento_id=$postulante->ubigeo_direccion->ubigeo_parent->ubigeo_parent->id;//departamento

            $postulante->colegio_distrito_id=$postulante->colegio->ubigeo->id;//distrito
            $postulante->colegio_provincia_id=$postulante->colegio->ubigeo->ubigeo_parent->id;//provincia
            $postulante->colegio_departamento_id=$postulante->colegio->ubigeo->ubigeo_parent->ubigeo_parent->id;//provincia
            
            $postulante->nacimiento_distrito_id=$postulante->ubigeo_nacimiento->id;//distrito //pais
            if($postulante->ubigeo_nacimiento->parent_id!=null){
                $postulante->nacimiento_provincia_id=$postulante->ubigeo_nacimiento->ubigeo_parent->id;//departamento
                $postulante->nacimiento_departamento_id=$postulante->ubigeo_nacimiento->ubigeo_parent->ubigeo_parent->id;//provincia    
            }
            

            $postulante->ubig_colegio=$postulante->colegio->ubigeo->ubigeo;//distrito
        }
        else if ($post_antiguo != null) {
            if ($post_antiguo->ubig_dire != null && $post_antiguo->ubig_dire != "" && strlen($post_antiguo->ubig_dire) == 6){
                $prdir = Ubigeo::where('ubigeo', $post_antiguo->ubig_dire)->first();
                $post_antiguo->Prdir = ($prdir ? $prdir->parent_id : null);
                if ($post_antiguo->Prdir && $post_antiguo->Prdir != null){
                    $post_antiguo->Ddir = Ubigeo::where('id', $post_antiguo->Prdir)->first()->parent_id;
                }
                else{
                    unset($post_antiguo->Prdir);
                    unset($post_antiguo->ubig_dire);
                }
            }
            else{
                unset($post_antiguo->ubig_dire);
            }

            if ($post_antiguo->ubig_naci != null && $post_antiguo->ubig_naci != "" && strlen($post_antiguo->ubig_naci) == 6){
                $prnac = Ubigeo::where('ubigeo', $post_antiguo->ubig_naci)->first();
                $post_antiguo->Prnac = ($prnac ? $prnac->parent_id : null);
                if ($post_antiguo->Prnac && $post_antiguo->Prnac != null){
                    $post_antiguo->Dnac = Ubigeo::where('id', $post_antiguo->Prnac)->first()->parent_id;
                }
                else{
                    unset($post_antiguo->Prnac);
                    unset($post_antiguo->ubig_naci);
                }
            }
            else{
                unset($post_antiguo->ubig_naci);
            }

            $post_antiguo->ubig_colegio = Colegio::where('codigo', $post_antiguo->cole_id)->first()->ubig_dire_id;
            $post_antiguo->Predu = Ubigeo::where('ubigeo', $post_antiguo->ubig_colegio)->first()->parent_id;
            $post_antiguo->Dedu = Ubigeo::where('id', $post_antiguo->Predu)->first()->parent_id;

        }
            
        if ($datos_siac == null || $datos_siac->direccion_alumno == null || $datos_siac->ubigeo_nacimiento == null) {
            $datos_siac = null;
        }
            //\Log::info($datos_siac);
            
        return Inertia::render('CompletarDatos/CompletarDatos', [
            'user' => $user,
            'datos_siac' => $datos_siac,
            'post_antiguo' => $post_antiguo,
            'postulante' => $postulante,
            'docTipo' => $tipo_doc,
            'paises' => $paises,
            'departamentos' => $departamentos
        ]);
    }

    public function fases()
    {
        $user = \Auth::user();
        return Inertia::render('Admin/ProcesoFases/index', [
            'user' => $user
        ]);
    }

    public function confirmarDatos($proceso_fase_id, $tipo_extraordinario_id = null)
    {
        $user = \Auth::user();
        $postulante = \DB::table('users')
            ->join('postulantes as p', 'p.user_id', '=', 'users.id')
            ->join('colegios as c', 'p.colegio_id', '=', 'c.codigo')
            ->select('users.id as user_id', 'users.email', 'p.id', 'p.direccion', 'p.sexo', 'p.fnac', 'p.ano_egre', 'p.telefono', 'p.telefono_emergencia', 'c.nombre', 'p.ubig_dire_id', 'p.ubig_naci_id', 'c.ubig_dire_id as ubig_cole_id')
            ->where('users.id', $user->id)->first();

        $ubigeo_direccion = Ubigeo::find($postulante->ubig_dire_id);
        $ubigeo_nacimiento = Ubigeo::find($postulante->ubig_naci_id);
        $ubigeo_colegio = Ubigeo::find($postulante->ubig_cole_id);

        return Inertia::render('ConfirmarDatos/index', [
            'postulante' => $postulante,
            'ubigeo_nacimiento' => $ubigeo_nacimiento,
            'ubigeo_direccion' => $ubigeo_direccion,
            'ubigeo_colegio' => $ubigeo_colegio,
            'proceso_fase_id' => $proceso_fase_id,
            'tipo_extraordinario_id' => $tipo_extraordinario_id
        ]);
    }

    public function preinscribir(PreinscribirRequest $request)
    {
        $validated = $request->validated();

        $proceso_fase = ProcesoFase::find($validated['proceso_fase_id']);
        // Verificar que el proceso fase seleccionado este activo y que ha enviado el tipo de postulacion en caso de extraordinario
        if (!$proceso_fase->activo_insc) {
            return response()->json(['status' => false, 'errors' => 'Las inscripciones para este proceso ya no estan disponibles!'], 403);
        }
        if ($proceso_fase->proceso_id == 3 && !$validated['tipo_extraordinario_id']) {
            return response()->json(['status' => false, 'errors' => 'Para el extraordinario debe seleccionar un tipo de postulacion!'], 403);
        }

        // Validar escuela activa en el proceso
        $escuela = ProcesoEscuela::whereHas('admision_escuela', function($query) use ($validated) {            
                $query->where('nues', $validated['nues']);
            })
            ->where('proceso_id', $proceso_fase->proceso_id)
            ->where('estado', true)
            ->first();

        if(empty($escuela)){
            return response()->json(['status' => false, 'errors' => 'El programa de estudios seleccionado no esta disponible para este proceso!'], 403);
        }

        //! Validar que ha enviado el mismo numero de ids de tipodocs que documentos.
        if (count($validated['tipodocs_ids']) != count($validated['documentos_ids'])) {
            return response()->json(['status' => false, 'errors' => 'Faltan subir documentos requeridos.'], 422);
        }

        $user = auth()->user();

        //! Validar que todos los documentos sean del usuario
        $invalid_archives = Archivo::where('user_id', '!=', $user->id)->whereIn('id', $validated['documentos_ids'])->count();

        if ($invalid_archives != 0) {
            return response()->json(['status' => false, 'errors' => 'Alguno de los documentos presentados no corresponde al usuario en sesion.'], 422);
        }

        //! Validar que tenga todos los documentos requeridos para el proceso seleccionado...
        $postulante = Postulante::find($validated['postulante_id']);
        if ($postulante->id != $user->postulante->id) {
            return response()->json(['status' => false, 'errors' => 'El id de postulante enviado no corresponde al que existe en sesion.'], 403);
        }

        //! Verificar que ha subido todos los documentos requeridos para su postulacion
        $tipo_documentos_requeridos = $this->getDocumentacionRequerida($postulante, $proceso_fase, $validated['tipo_extraordinario_id']);

        if (sort($validated['tipodocs_ids']) !== sort($tipo_documentos_requeridos)) {
            return response()->json(['status' => false, 'errors' => 'Fata documentacion requerida para su postulacion a este proceso!'], 404);
        }

        while (true) {
            $registrado_old_cepreunsa=null;
            $codigo_web = substr($user->ndoc, -2, -1) . sprintf("%'.02d", now()->second) . substr(now()->minute, -1)  . substr($user->ndoc, -1);
            switch($proceso_fase->proceso_id){
                case 1: //Ordinario
                    $codigo_web = "A" . $codigo_web;
                    break;

                case 2: //Ceprunsa
                    $codigo_web = "C" . $codigo_web;
                    $registrado_old_cepreunsa = PostulanteAntiguo::with('regi_inscripciones')->where('post_ndoc', $user->ndoc)
                        ->whereHas('regi_inscripciones', function ($query) use($codigo_web){
                            $query->where('insc_ano_proc', '2022')->where('insc_proc', 2)->where('insc_codi_web', $codigo_web);
                        })->first();
                    break;

                case 3: //Extraordinario
                    $codigo_web = "E" . $codigo_web;
                    break;

                case 4: //Ciclo quintos
                    $codigo_web = "Q" . $codigo_web;
                    break;
            }
            $inscripcion_registrada = Inscripcion::where('codigo_web', 'like', '%' . $codigo_web . '%')->first();
            
            if ($inscripcion_registrada === null && $registrado_old_cepreunsa === null) {
                break;
            }
        }

        try {
            DB::beginTransaction();

            // Proceder a la preinscripcion
            $inscripcion = new Inscripcion;
            $inscripcion->postulante_id = $validated['postulante_id'];
            $inscripcion->proceso_fase_id = $validated['proceso_fase_id'];
            $inscripcion->tipo_extraordinario_id = $validated['tipo_extraordinario_id'];
            $inscripcion->nues = $validated['nues'];
            $inscripcion->numesp = $validated['numesp'];
            $inscripcion->instrumento_id = $validated['instrumento_id'];
            $inscripcion->subtipo = $validated['subtipo'];
            $inscripcion->cuenta_id = 1;    // INTERNET
            $inscripcion->codigo_web = $codigo_web;
            $inscripcion->created_at = now();
            $inscripcion->save();

            // si es extraordinario traslados externos
            if ($proceso_fase->proceso_id == 3 && ($validated['tipo_extraordinario_id'] == 3 || $validated['tipo_extraordinario_id'] == 5)) {
                $postulante->universidad_id = $validated['universidad_id'];
                $postulante->save();
            }

            // si es extraordinario deportistas o discapacitados
            if ($proceso_fase->proceso_id == 3 && ($validated['tipo_extraordinario_id'] == 7 || $validated['tipo_extraordinario_id'] == 'D')) {
                $inscripcion->detalle = $validated['detalle'];
                $inscripcion->save();
            }

            // si es extraordinario traslados internos
            if ($proceso_fase->proceso_id == 3 && $validated['tipo_extraordinario_id'] == 4) {
                $traslados_internos = new TrasladosInternos();
                $traslados_internos->inscripcion_id = $inscripcion->id;
                $traslados_internos->nues_anterior = $validated['nues_anterior'];
                $traslados_internos->espe_anterior = $validated['espe_anterior'];
                $traslados_internos->nues_nueva = $validated['nues'];
                $traslados_internos->espe_nueva = $validated['numesp'];
                $traslados_internos->save();
            }

            $documents_payload = array();
            $document = array();
            $document['inscripcion_id'] = $inscripcion->id;

            for ($i = 0; $i < count($validated['documentos_ids']); $i++) {
                $document['docname'] = Str::random(8) . ".pdf";
                $document['tipodoc_id'] = $validated['tipodocs_ids'][$i];
                $document['archivo_id'] = $validated['documentos_ids'][$i];
                $document['verificado'] = false;
                $document['cuenta_id'] = 1; // INTERNET
                $document['created_at'] = now();
                $documents_payload[] = $document;
            }

            Document::insert($documents_payload);

            // Vincular archivos a la inscripcion
            $updated = DB::table('archivos')->whereIn('id', $validated['documentos_ids'])->update([
                'unlinked' => false
            ]);

            //GENERAR RECIBOS
            $admision_escuela = AdmisionEscuela::where('nues',$inscripcion->nues)->where('estado',true)->first();

            $concepto_montos_query = ConceptoMonto::where('proceso_id', $inscripcion->proceso_fase->proceso_id)
                                    ->where('estado', true)
                                    ->where('concepto_id','<>', config('admision.suficiencia_id'));
                                    
            switch($proceso_fase->proceso_id){
                case config('admision.proceso.extraordinario'): //Extraordinario
                    $concepto_montos_query->where('tipo_postulante', $validated['tipo_extraordinario_id']);

                    // if(in_array($validated['tipo_extraordinario_id'],
                    // [config('admision.tipo_extraordinario.Traslados_Externos'),
                    // config('admision.tipo_extraordinario.Traslados_Internos'),
                    // config('admision.tipo_extraordinario.Titulados_y_Graduados')])){
                    if(in_array($validated['tipo_extraordinario_id'],
                        [config('admision.tipo_extraordinario.Primeros_Puestos'),
                        config('admision.tipo_extraordinario.Discapacitados'),
                        config('admision.tipo_extraordinario.Victimas_de_Violencia'),
                        config('admision.tipo_extraordinario.Convenio_Andres_Bello_(Iniciar_estudios_univ.)'),
                        config('admision.tipo_extraordinario.Bachillerato_Internacional'),
                        config('admision.tipo_extraordinario.Deportistas_Calificados')])){
                    
                        $concepto_montos_query->where(function ($query) use ($inscripcion){
                            $query->where('tipo_colegio', $inscripcion->postulante->colegio->tipo)
                                ->orWhere('tipo_colegio', null);
                        });
                    }
                    break;

                default://Ordinario//Ceprunsa//Quintos
                    $concepto_montos_query->where('tipo_colegio', $inscripcion->postulante->colegio->tipo);
                    break;
            }
            $concepto_montos= $concepto_montos_query->get();
            if($concepto_montos->isEmpty()) throw new \Exception("no existe conceptos para crear recibos");

            foreach ($concepto_montos as $index => $concepto_monto){
                
                $tipo_pago;
                switch($concepto_monto->concepto_id){
                    case config('admision.inscripcion_id'): 
                            $tipo_pago='I';
                        break;

                    case config('admision.pension1_id'): 
                            $tipo_pago='P1';
                        break;

                    case config('admision.pension2_id'):
                            $tipo_pago='P2';
                        break;

                    case config('admision.pension3_id'):
                            $tipo_pago='P3';
                        break;
                    case config('admision.ceprunsa_examen_extraordinario_id'):
                            $tipo_pago='PE';
                        break;
                }

                $array_concepto_montos=collect([$concepto_monto]);
                if($admision_escuela->estado_suficiencia && $concepto_monto->concepto_id==config('admision.inscripcion_id')){
                    if($validated['tipo_extraordinario_id']!=config('admision.tipo_extraordinario.Traslados_Externos')){
                        $suficiencia_concepto_monto=ConceptoMonto::where('proceso_id', $inscripcion->proceso_fase->proceso_id)->where('concepto_id', config('admision.suficiencia_id'))->where('estado', true)->first();
                        $array_concepto_montos->add($suficiencia_concepto_monto);
                    }                
                }
                
                $monto_total = $array_concepto_montos->sum('monto');

                $recibo = new Recibo();
                $recibo->inscripcion_id = $inscripcion->id;
                $recibo->monto_calculado = $monto_total;
                $recibo->monto_total = $monto_total;
                $recibo->cajero = 'sisadmision';
                $recibo->tipo_pag = $tipo_pago;
                $recibo->save();
                
                $recibo_conceptos = [];
                $concepto = array();

                foreach ($array_concepto_montos as $m) {
                    
                        $concepto['recibo_id'] = $recibo->id;
                        $concepto['created_at'] = now();
                        $concepto['concepto_monto_id'] = $m->id;
                        $concepto['monto_actual'] = $m->monto;
                        $recibo_conceptos[] = $concepto;
                }
                ReciboConcepto::insert($recibo_conceptos);
            }
            
            $postulante->revisado=false;
            $postulante->update();
            DB::commit();
            return response()->json(['status' => true, 'inscripcion_id' => [ $admision_escuela],'error'=>false], 200,);
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error($e);
            return response()->json(['status' => false, 'errors' => 'No se pudo completar la operacion.' . $e->getMessage()], 500);
        }
    }

    protected function generarRecibo(Inscripcion $inscripcion)
    {
        //return response()->json(['status' => false, 'errors' => 'No se pudo completar la operacion.' . $inscripcion], 500);
        try {
            DB::beginTransaction();
            $concepto_montos = ConceptoMonto::where('proceso_id', $inscripcion->proceso_fase->proceso_id)
                //->where('tipo_postulante', $inscripcion->tipo_extraordinario_id)
                ->where('tipo_colegio', $inscripcion->postulante->colegio->tipo)
                ->where('estado', true)
                ->get();

            $monto_total = $concepto_montos->sum('monto');

            $recibo = Recibo::create([
                'inscripcion_id' => $inscripcion->id,
                'monto_calculado' => $monto_total,
                'created_at' => now()
            ]);

            $recibo_conceptos = [];
            $concepto = array();
            $concepto['recibo_id'] = $recibo->id;
            $concepto['created_at'] = now();
            foreach ($concepto_montos as $m) {
                $concepto['concepto_monto_id'] = $m->id;
                $concepto['monto_actual'] = $m->monto;
                $recibo_conceptos[] = $concepto;
            }

            ReciboConcepto::insert($recibo_conceptos);
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            Log::warning('GenerarRecibo, Detalle: "' . $e->getMessage() . '" on file ' . $e->getFile() . ':' . $e->getLine());
            throw new \Exception("No se pudo generar el recibo para la inscripcion con ID {$inscripcion->id}");
        }
    }

    public function actualizar(Request $request)
    {
        $validated = $request->validate([
            'inscripcion_id' => [
                'required',
            ],
            'tipodocs_ids' => ['required'],
            'tipodocs_ids.*' => ['int'],
            'documentos_ids' => ['required'],
            'documentos_ids.*' => ['int'],
            'documentacion' => ['required'],
        ]);

        //! Validar que ha enviado el mismo numero de ids de tipodocs que documentos.
        if (count($validated['tipodocs_ids']) != count($validated['documentos_ids'])) {
            return response()->json(['status' => false, 'errors' => 'Faltan subir documentos requeridos.'], 422);
        }

        $user = auth()->user();

        //! Validar que todos los documentos sean del usuario
        $invalid_archives = Archivo::where('user_id', '!=', $user->id)->whereIn('id', $validated['documentos_ids'])->count();

        if ($invalid_archives != 0) {
            return response()->json(['status' => false, 'errors' => 'Alguno de los documentos presentados no corresponde al usuario en sesion.'], 422);
        }

        for ($i = 0; $i < count($validated['documentos_ids']); $i++) {
            $update_file_new = \DB::table('archivos')->where('id', $validated['documentacion'][$i]['archivo_id'])->update([
                'unlinked' => true
            ]);

            $documento = \DB::table('documents')
                ->where('inscripcion_id', $validated['inscripcion_id'])
                ->where('tipodoc_id', $validated['tipodocs_ids'][$i])
                ->update([
                    'archivo_id' =>  $validated['documentos_ids'][$i],
                    'updated_at' => now(),
                ]);
        }

        $update_file_new = \DB::table('archivos')->whereIn('id', $validated['documentos_ids'])->update([
            'unlinked' => false
        ]);

        \DB::table('atenciones')->where('inscripcion_id', $validated['inscripcion_id'])->update([
            'condicion' => false
        ]);

        $atencion_old = \DB::table('atenciones')->where('inscripcion_id', $validated['inscripcion_id'])->orderBy('id', 'desc')->first();

        \DB::beginTransaction();
        $atencion = new Atencion();
        $atencion->inscripcion_id = $validated['inscripcion_id'];
        $atencion->operador_id = $atencion_old->operador_id;
        $atencion->razon = $atencion_old->razon;
        $atencion->fecha_asignado = now();
        $atencion->estado = 1;
        $atencion->envio = 1;
        $atencion->save();
        \DB::commit();

        return response()->json(['status' => true, 'inscripcion_id' => $validated['inscripcion_id']], 200);
    }

    public function actualizarAdmin(Request $request)
    {
        $validated = $request->validate([
            'inscripcion_id' => ['required'],
            'tipodocs_ids' => ['required'],
            'tipodocs_ids.*' => ['int'],
            'documentos_ids' => ['required'],
            'documentos_ids.*' => ['int'],
            'documentacion' => ['required'],
            'user_id' => ['required'],
            'atencion_id' => ['required'],
        ]);

        $atencion = Atencion::find($validated['atencion_id']);
        $operador = auth()->user()->operador;

        if ($atencion->operador_id != $operador->id || $atencion->condicion != true || ($atencion->estado != '2' && $atencion->estado != '4')) {
            $result = ['errorMessage' => 'No tiene permitida esta operacion.'];
            return redirect()->back()->with($result);
        }

        //! Validar que ha enviado el mismo numero de ids de tipodocs que documentos.
        if (count($validated['tipodocs_ids']) != count($validated['documentos_ids'])) {
            return response()->json(['status' => false, 'errors' => 'Faltan subir documentos requeridos.'], 422);
        }

        //! Validar que todos los documentos sean del usuario
        $invalid_archives = Archivo::where('user_id', '!=', $validated['user_id'])->whereIn('id', $validated['documentos_ids'])->count();

        if ($invalid_archives != 0) {
            return response()->json(['status' => false, 'errors' => 'Alguno de los documentos presentados no corresponde al usuario en sesion.'], 422);
        }

        for ($i = 0; $i < count($validated['documentos_ids']); $i++) {
            $update_file_new = \DB::table('archivos')->where('id', $validated['documentacion'][$i]['archivo_id'])->update([
                'unlinked' => true
            ]);

            $documento = \DB::table('documents')
                ->where('inscripcion_id', $validated['inscripcion_id'])
                ->where('tipodoc_id', $validated['tipodocs_ids'][$i])
                ->update([
                    'archivo_id' =>  $validated['documentos_ids'][$i],
                    'updated_at' => now(),
                ]);
        }

        $update_file_new = \DB::table('archivos')->whereIn('id', $validated['documentos_ids'])->update([
            'unlinked' => false
        ]);

        try {
            $atencion->estado = '3';    // ACEPTADO
            $atencion->fecha_atendido = now();
            $inscripcion = $atencion->inscripcion;
            $inscripcion->estado = '5'; // REVISADO

            $this->generarRecibo($inscripcion);

            $atencion->save();
            $inscripcion->save();
            $postulante = $inscripcion->postulante->user;
            $postulante->notify(new PreinscripcionAceptada($inscripcion->proceso_fase->nombre));

            $result = ['successMessage' => 'Preinscripcion aceptada con éxito'];
        } catch (\Exception $e) {
            $result = ['errorMessage' => 'No se pudo confirmar la preinscripcion.'];
            \Log::warning('DocumentacionProcesoController@restore, Detalle: "' . $e->getMessage() . '" on file ' . $e->getFile() . ':' . $e->getLine());
        }

        return response()->json(['status' => true, 'inscripcion_id' => $validated['inscripcion_id']], 200);
    }

    protected function getDocumentacionRequerida(Postulante $postulante, ProcesoFase $proceso_fase, $tipo_extraordinario_id = null)
    {
        return \DB::table('documentacion_procesos')->select('tipodoc_id')->where('proceso_id', $proceso_fase->proceso_id)->where('tipo_extraordinario_id', $tipo_extraordinario_id)->where('estado', true)->get()->pluck('tipodoc_id')->all();
    }
}
