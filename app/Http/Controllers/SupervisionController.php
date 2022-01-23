<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Storage;
use App\Models\Inscripcion;
use App\Models\Atencion;
use App\Models\Escuela;
use App\Models\AdmisionEscuela;
use App\Models\ProcesoFaseAula;
use App\Models\TrasladosInternos;
use App\Models\Aula;
use App\Models\ProcesoFase;
use App\Models\ProcesoEscuela;
use App\Models\Proceso;
use App\Models\Fase;
use App\Models\Ubigeo;
use App\Models\User;
use App\Models\Recibo;
use App\Models\Colegio;
use App\Models\Postulante;
use App\Models\PostulanteAntiguo;
use App\Models\RegistroInscripcion;
use App\Models\Document;
use App\Models\ConceptoMonto;
use App\Models\ReciboConcepto;
use App\Models\Archivo;
use App\Models\BancoBcp;
use App\Models\AlumnoEscuela;
use App\Models\CambioCarrera;
use App\Models\TipoExtraordinario;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class SupervisionController extends Controller
{
    public function getViewBusqueda(Request $request)
    {
        $modalidades_activas = ProcesoFase::with('proceso','fase')
        ->where('activo_busqueda', '=', true)
        ->get();
        
        return Inertia::render('Supervision/Busqueda', compact('modalidades_activas'));
    }

    public function search(Request $request)
    {
        
        $request->validate([
            'proceso_fase_id' => 'integer|nullable',
            'field' => 'required|string',
            'keywords' => 'required|string',
        ]);

        switch ($request->field) {
            case 'ndoc':
                $searchField = 'users.ndoc';
                break;

            case 'nombre_completo':
                    $searchField = User::raw("UPPER(CONCAT(fathername, ' ', mothername,' ',firstname ))");
                    $user = User::where(\DB::raw("UPPER(CONCAT(fathername, ' ', mothername,' ',firstname ))"), 'like', '%' . strtoupper($request->keywords) . '%')->first();
                    //\Log::info($user);
                    
                break;
            case 'email':
                $searchField = 'users.email';
                $user = User::where('email',$request->keywords)->first();
               
                break;
            case 'codigo_web':
                $searchField = 'inscripciones.codigo_web';
                $inscripcion = Inscripcion::where('codigo_web',$request->keywords)->first();
                $postulante = Postulante::where('id',$inscripcion->postulante_id)->first();
                $user = User::where('id',$postulante->user_id)->first();
                
                break;
            default:
                $searchField = 'users.ndoc';
                break;
        }        

        $query = \DB::table('users')
        ->leftJoin('postulantes', 'users.id', '=', 'postulantes.user_id')
        ->leftJoin('inscripciones', 'postulantes.id', '=', 'inscripciones.postulante_id')
        ->leftJoin('proceso_fases', 'proceso_fases.id', '=', 'inscripciones.proceso_fase_id')
        //->leftJoin('atenciones', 'inscripciones.id', '=', 'atenciones.inscripcion_id')
        ->select(
            'users.id as user_id',
            \DB::raw("CONCAT(users.fathername, ' ', users.mothername, ', ' , users.firstname) as nombre"),
            'users.email',
            'users.docu_tipo_id',
            'users.ndoc',
            'users.created_at',
            'postulantes.id as postulante_id',
            'inscripciones.id as inscripcion_id',
            'inscripciones.estado as inscripcion_estado',
            'proceso_fases.nombre as modalidad'
//            'postulantes.colegio_id as colegio',
        )
        //->where('inscripciones.estado','!=',3)
        ->whereNull("users.deleted_at")
        ->where($searchField, 'ilike', '%' . $request->keywords . '%');
        
        if($request->proceso_fase_id){
            $query->where('inscripciones.proceso_fase_id',$request->proceso_fase_id);
        }
        $postulantes=$query->orderBy('nombre')
                    ->groupBy('users.id', 'users.fathername', 'users.mothername', 'users.firstname', 'users.email', 'users.docu_tipo_id', 'users.ndoc', 'users.created_at', 'inscripciones.id', 'postulantes.id', 'proceso_fases.nombre')
                    ->get();

        return $postulantes;
    }
    public function historial(Inscripcion $inscripcion)
    {
        $postulante = Postulante::with('colegio','ubigeo_nacimiento','ubigeo_direccion')->find($inscripcion->postulante_id);
        $usuario = User::with('docuTipo')->find($inscripcion->postulante->user_id);

        $inscripciones = Inscripcion::with('proceso_fase','atenciones','recibos.recibo_conceptos.concepto_monto.concepto')
                        ->where('postulante_id',$inscripcion->postulante->id)
                        ->orderBy('created_at','ASC')
                        ->get();

        return Inertia::render('Supervision/Historial', [
            'inscripciones' => $inscripciones,
            'nombre' => $inscripcion->postulante->user->full_name,
            'ndoc' => $inscripcion->postulante->user->ndoc,
            'postulante' => $postulante,
            'usuario' => $usuario,
        ]);
    }
    public function detalle(Inscripcion $inscripcion)
    {
        $inscripciones = Inscripcion::with('proceso_fase','atenciones','recibos.recibo_conceptos.concepto_monto.concepto','atenciones.operador.user')
                        ->where('id',$inscripcion->id)
                        ->get();

        return Inertia::render('Supervision/Detalle', [
            'inscripciones' => $inscripciones,
            'nombre' => $inscripcion->postulante->user->full_name,
            'ndoc' => $inscripcion->postulante->user->ndoc,
        ]);
    }
    public function revisar(Inscripcion $inscripcion)
    {
        //$inscripcion = $atencion->inscripcion;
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
        
        $operadores = \DB::table('operadores as o')
                    ->join('users as u', 'u.id', '=', 'o.id')
                    ->select('u.id', \DB::raw("CONCAT(u.firstname, ' ', u.fathername, ' ', u.mothername) AS nombre"))
                    ->get();
        
        $atencion = Atencion::with("operador.user")->where('inscripcion_id',$inscripcion->id)
                            ->where('condicion', true)
                            ->first();
        $dni = $datos->ndoc;

        $modalidad = $inscripcion->proceso_fase;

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

        $recibos = Recibo::where('inscripcion_id',$inscripcion->id)->get();    

        $documentacion = Document::with('tipo_doc')
                        ->where('inscripcion_id', $inscripcion->id)->get();
        
        $departamentos = Ubigeo::select('id', 'dpto', \DB::raw("CONCAT(description, ' - ', dpto) AS descodigo"), 'description')->where('parent_id', 1)->get();

        $user_rol = auth()->user()->getRoleNames();

        $escuela = AdmisionEscuela::where('nues', $inscripcion->nues)->first();

        $aula_actual = ProcesoFaseAula::find($inscripcion->proceso_fase_aula_id);
        if($aula_actual){
            $turno_id=$aula_actual->turno_id;
            $turno_actual = $aula_actual->turno;
            $aula_inscripcion=Aula::find($aula_actual->aula_id);
        }else{
            $turno_id=null;
            $turno_actual = null;
            $aula_inscripcion = null;
        }
        $turnos = ProcesoFaseAula::join('turnos', 'proceso_fase_aulas.turno_id', '=', 'turnos.id')
            ->select('turnos.id', 'turnos.descripcion', 'turnos.hora_inicio', 'turnos.hora_fin')
            ->where(\DB::raw('proceso_fase_aulas.capacidad'), '<', \DB::raw('proceso_fase_aulas.capacidad_maxima'))
            ->where('proceso_fase_aulas.area_id', $escuela->admision_area)
            ->where('proceso_fase_aulas.turno_id', '<>', $turno_id)
            ->distinct()
            ->orderBy('turnos.descripcion', 'asc')
            ->get();
        
        $tipo_extraordinario = TipoExtraordinario::find($inscripcion->tipo_extraordinario_id);
        
        //DELETE THIS LINE AFTER CEPRUNSA 2022
        $ceprunsa2022 = Inscripcion::where('proceso_fase_id',91)->where('postulante_id',$inscripcion->postulante_id)->first();

        return Inertia::render('Supervision/Revisar', [
            'atencion' => $atencion,
            'postulante' => $postulante,
            'documentacion' => $documentacion,
            'datos' => $datos,
            'operadores' => $operadores,
            'inscripcion' => $inscripcion,
            'departamentos' => $departamentos,
            'user_rol' => $user_rol,
            'ceprunsa2022' => $ceprunsa2022,
            'alumno_unsa' => $alumno_unsa,
            'modalidad' => $modalidad,
            'recibos' => $recibos,
            'turno_actual' => $turno_actual,
            'turnos' => $turnos,
            'tipo_extraordinario' => $tipo_extraordinario,
            'aula_inscripcion' => $aula_inscripcion,
        ]);
    }
    public function eliminar_registrado(User $user)
    {   
        \Log::debug('["user"=>$user]');
        try {
            \DB::beginTransaction(); 
            
            $archivos_unlinked=Archivo::where('user_id',$user->id)->where('unlinked',true)->get();

            foreach ($archivos_unlinked as $a_unlinked) {
                Storage::delete($a_unlinked->path);
                $a_unlinked=Archivo::find($a_unlinked->id);
                $a_unlinked->delete();//eliminar archivo unlinked      
            }
            $user->delete();
            
            $result = ['successMessage' => 'Se ha eliminado el usuario con éxito','error'=>false];
            \DB::commit();
        } catch (\Exception $e) {
            \DB::rollBack();
            \Log::warning('eliminar_registrado@SupervisionController, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());
            $result = ['errorMessage' => 'No se pudo realizar la eliminacion del registro','error'=>true];
            //throw $th;
        }
        return redirect()->back()->with($result);
    }

    public function eliminar_postulante(User $user)
    {   
        \Log::debug(["user"=>$user]);
        
        try {
            \DB::beginTransaction(); 
            
            $archivos_unlinked=Archivo::where('user_id',$user->id)->where('unlinked',true)->get();

            foreach ($archivos_unlinked as $a_unlinked) {
                Storage::delete($a_unlinked->path);
                $a_unlinked=Archivo::find($a_unlinked->id);
                $a_unlinked->delete();//eliminar archivo unlinked      
            }
            $user->postulante()->delete();
            $user->forceDelete();
            
            $result = ['successMessage' => 'Se ha eliminado el postulante con éxito','error'=>false];
            \DB::commit();
        } catch (\Exception $e) {
            \DB::rollBack();
            \Log::warning('eliminar_postulante@SupervisionController, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());
            $result = ['errorMessage' => 'No se pudo realizar la eliminacion del registro','error'=>true];
            //throw $th;
        }
        return redirect()->back()->with($result);
    }

    public function update_correo(Request $request, Atencion $atencion)
    {

        try {
            \DB::beginTransaction(); 
            $postulante = $atencion->inscripcion->postulante;

            $user=User::find($postulante->user_id);
            $user->email=$request->nuevo_correo;
            $user->update();
            
            $result = ['successMessage' => 'Actualizacion realizada con éxito','error'=>false];
            \DB::commit();
        } catch (\Exception $e) {
            \DB::rollBack();
            \Log::warning('update_correo@reportecontroller, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());
            $result = ['errorMessage' => 'No se pudo realizar el cambio del correo','error'=>true];
            //throw $th;
        }
        return $result;
    }


    public function update_colegio(Request $request, Atencion $atencion)
    {   
        $request->validate(['colegio_id'=>'required']);
        $inscripcion = $atencion->inscripcion;
        
        $new_colegio=Colegio::find($request->colegio_id);
        $old_tipo_colegio = $inscripcion->postulante->colegio->tipo;

        if($inscripcion->estado=='3' && $old_tipo_colegio!=$new_colegio->tipo){
            $result = ['errorMessage' => 'El postulante ya ha realizado un pago, el cambio generara cambios en los montos','error'=>true];
            return $result;
        }else{
            try {
                \DB::beginTransaction(); 

         
                $postulante=Postulante::find($inscripcion->postulante->id);
                $postulante->colegio_id=$request->colegio_id;
                $postulante->colegio_ext=$request->colegio_ext;
                $postulante->update();

                if($old_tipo_colegio!=$new_colegio->tipo&&$inscripcion->proceso_fase->proceso_id!=3)
                {
                    foreach($inscripcion->recibos as $recibo){
                        $nuevos_concepto_montos=collect([]);
                        foreach($recibo->recibo_conceptos as $old_recibo_concepto){

                            $concepto_monto = ConceptoMonto::where('proceso_id', $old_recibo_concepto->concepto_monto->proceso_id);
                            if($old_recibo_concepto->concepto_id!=config('admision.suficiencia_id')){
                                $concepto_monto->where('tipo_colegio', $new_colegio->tipo)
                                            ->where('tipo_postulante', $old_recibo_concepto->concepto_monto->tipo_postulante);
                            }
                            $concepto_monto =$concepto_monto->where('concepto_id',$old_recibo_concepto->concepto_monto->concepto_id)
                                            ->where('estado', true)
                                            ->first(); 
                            Log::debug($concepto_monto);
                            $nuevos_concepto_montos->add($concepto_monto);
                        }
                        
                        $recibo_conceptos = [];
                        $concepto = array();

                        foreach ($nuevos_concepto_montos as $m) {
                            
                                $concepto['recibo_id'] = $recibo->id;
                                $concepto['created_at'] = now();
                                $concepto['concepto_monto_id'] = $m->id;
                                $concepto['monto_actual'] = $m->monto;
                                $recibo_conceptos[] = $concepto;
                        }
                        $recibo->recibo_conceptos()->delete(); //eliminar antigo recibo conceptos
                        ReciboConcepto::insert($recibo_conceptos);

                        $nuevo_monto_total = $nuevos_concepto_montos->sum('monto');

                        $recibo->monto_calculado = $nuevo_monto_total;
                        $recibo->monto_total = $nuevo_monto_total;
                        $recibo->cajero = 'sisadmision';
                        $recibo->update();
                        
                        $pago = BancoBcp::where('insc_id',$inscripcion->id)
                                ->where('post_id',$inscripcion->postulante_id)
                                ->where('ndoc',$inscripcion->postulante->user->ndoc)
                                ->where('anho',$inscripcion->proceso_fase->anho)
                                ->where('insc_codi_web',$inscripcion->codigo_web)
                                ->where('esta_id',1)// no pagado
                                ->where('tipo_pag', $recibo->tipo_pag)
                                ->first();
    
                        if($pago){
                            if($pago->flag == 0){   // No enviado
                                $pago->mont_calc = $recibo->monto_total;
                                $pago->update();
                            } else {
                                $pago->mont_calc = $recibo->monto_total;
                                $pago->oper = 'M';
                                $pago->flag = 0;
                                $pago->update();
                            }
                        }
                        
                    }

                }
                $nuevo_monto_recibo=$inscripcion->recibos()->where('tipo_pag','I')->first()->monto_total;
                $result = ['successMessage' => 'Actualizacion realizada con éxito','error'=>false,'nuevo_colegio'=>$new_colegio,'nuevo_monto_recibo'=>$nuevo_monto_recibo];
                \DB::commit();
            } catch (\Exception $e) {
                \DB::rollBack();
                \Log::warning('update_correo@reportecontroller, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());
                $result = ['errorMessage' => 'No se pudo realizar el cambio de colegio','error'=>true];
                //throw $th;
            }
        }
        
        return $result;
    }
    
    public function eliminar_incripcion(Inscripcion $inscripcion)
    {   
        
        if($inscripcion->estado=='3'){
            $result = ['errorMessage' => 'El postulante ya ha realizado un pago','error'=>true];
            
            return redirect()->back()->with($result);
        }else{
            try {
                \DB::beginTransaction(); 
                
                $postulante=Postulante::find($inscripcion->postulante_id);
                $postulante->revisado = false;
                $postulante->update();
               
                $pago=BancoBcp::where('insc_id',$inscripcion->id)
                                ->where('post_id',$inscripcion->postulante_id)
                                ->where('ndoc',$postulante->user->ndoc)
                                ->where('anho',$inscripcion->proceso_fase->anho)
                                ->where('insc_codi_web',$inscripcion->codigo_web)->first();
                
                //$inscripcion->recibos->
                foreach($inscripcion->recibos as $recibo){
                    $recibo->recibo_conceptos()->delete(); //eliminar recibo conceptos
                }
                $inscripcion->recibos()->delete();//elimina recibo
                $inscripcion->atenciones()->delete();//eliminar atenciones
                
         
                foreach($inscripcion->documentos as $documento){
                    Storage::delete($documento->archivo->path);
                    $documento=Document::find($documento->id);//eliminar documento
                    $archivo=Archivo::find($documento->archivo->id);
                    $documento->delete();//eliminar archivo
                    $archivo->delete();//eliminar archivo
                }

                // eliminar registro de traslados internos en extraordinarios
                if($inscripcion->tipo_extraordinario_id == "4"){
                    $registro_traslado = TrasladosInternos::where('inscripcion_id', $inscripcion->id);
                    //$registro_traslado = $inscripcion->traslados_internos;
                    $registro_traslado->delete();
                }

                Inscripcion::find($inscripcion->id)->delete();
                
                if($pago){
                    \Log::debug(["bancobcp"=>$pago]);
                    $pago->oper='E';
                    $pago->flag=0;
                    $pago->update();
                }else{
                    \Log::info("no se encuentra un pago para esta incripcion");
                }
                

                $result = ['successMessage' => 'Se ha eliminado la inscripcion de postulante con éxito','error'=>false];
                \DB::commit();
            } catch (\Exception $e) {
                \DB::rollBack();
                \Log::warning('eliminar_incripcion@reportecontroller, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());
                $result = ['errorMessage' => 'No se pudo realizar la eliminacion de la inscripcion','error'=>true];
                //throw $th;
            }
        }
        
        return redirect()->route('operador.reportes.viewpreinscritos')->with($result);;
    }
    public function eliminacion_total(Inscripcion $inscripcion)
    {   
        if($inscripcion->estado=='3'){
            $result = ['errorMessage' => 'El postulante ya ha realizado un pago','error'=>true];
            
            return redirect()->back()->with($result);
        }else{
            try {
                \DB::beginTransaction(); 
               
                $postulante=Postulante::find($inscripcion->postulante_id);

                $pago=BancoBcp::where('insc_id',$inscripcion->id)
                                ->where('post_id',$inscripcion->postulante_id)
                                ->where('ndoc',$postulante->user->ndoc)
                                ->where('anho',$inscripcion->proceso_fase->anho)
                                ->where('insc_codi_web',$inscripcion->codigo_web)->first();

                foreach($inscripcion->recibos as $recibo){
                    $recibo->recibo_conceptos()->delete(); //eliminar recibo conceptos
                }
                $inscripcion->recibos()->delete();//elimina recibo
                $inscripcion->atenciones()->delete();//eliminar atenciones
                
                $inscripcion->atenciones()->delete();//eliminar atenciones
                foreach($inscripcion->documentos as $documento){
                    Storage::delete($documento->archivo->path);
                    //\Log::debug(["filepath "=>$documento->archivo->path]);
                    $documento=Document::find($documento->id);//eliminar documento
                    $archivo=Archivo::find($documento->archivo->id);
                    $documento->delete();//eliminar documento
                    $archivo->delete();//eliminar archivo       
                }
                Inscripcion::find($inscripcion->id)->delete();
                //$postulante=Postulante::find($inscripcion->postulante_id);

                $user=User::find($postulante->user_id);

                $archivos_unlinked=Archivo::where('user_id',$user->id)->where('unlinked',true)->get();

                foreach ($archivos_unlinked as $a_unlinked) {
                    Storage::delete($a_unlinked->path);
                    $a_unlinked=Archivo::find($a_unlinked->id);
                    $a_unlinked->delete();//eliminar archivo unlinked      
                }

                $postulante->delete();
                $user->forceDelete();
                
                if($pago){
                    $pago->oper='E';
                    $pago->flag=0;
                    $pago->update();
                }else{
                    \Log::info("no se encuentra un pago para esta incripcion");
                }
                
                $result = ['successMessage' => 'Se ha eliminado el registro totalmente del postulante con éxito','error'=>false];
                \DB::commit();
            } catch (\Exception $e) {
                \DB::rollBack();
                \Log::warning('eliminar_incripcion@reportecontroller, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());
                $result = ['errorMessage' => 'No se pudo realizar la eliminacion del registro','error'=>true];
                //throw $th;
            }
        }
        
        return redirect()->route('operador.reportes.viewpreinscritos')->with($result);;
    }

    public function establecerCambioPrograma(Request $request, Inscripcion $inscripcion)
    {
        $request->validate([
            'escuela' => 'required',
            'especialidad' => 'sometimes|nullable',
            'instrumento' => 'sometimes|nullable'
        ]);

        if($inscripcion->estado != '3'){
            return redirect()->back()->with(['errorMessage' => 'No se puede realizar el cambio porque todavia no esta inscrito','error'=>true]);
        }

        try {
            \DB::beginTransaction();
            $concepto_cambio = ConceptoMonto::where('proceso_id', $inscripcion->proceso_fase->proceso_id)->where('concepto_id', config('admision.concepto_cambio_id'))->where('estado',true)->first();

            // Crear recibo por concepto de cambio de carrera
            $recibo_cambio = Recibo::create([
                'inscripcion_id' => $inscripcion->id,
                'monto_calculado' => $concepto_cambio->monto,
                'monto_total' => $concepto_cambio->monto,
                'tipo_pag' => 'C',
                'cargado' => false
            ]);

            // Agregar el detalle del recibo
            $nuevo_concepto = ReciboConcepto::create([
                'recibo_id' => $recibo_cambio->id,
                'concepto_monto_id' => $concepto_cambio->id,
                'monto_actual' => $concepto_cambio->monto,
            ]);

            $cambio = CambioCarrera::create([
                'inscripcion_id' => $inscripcion->id,
                'nues_anterior' => $inscripcion->nues,
                'espe_anterior' => $inscripcion->numesp,
                'inst_anterior' => $inscripcion->instrumento_id,
                'nues_nueva' => $request->escuela,
                'espe_nueva' => $request->especialidad,
                'inst_nuevo' => $request->instrumento,
                'recibo_id' => $recibo_cambio->id,
                'operador_id' => \Auth::user()->id
            ]);
            
            \DB::commit();
            $result = ['successMessage' => 'Cambio establecido, el postulante debera pagar el recibo por concepto de cambio de carrera para efectuarse', 'error' => false];
        } catch (\Exception $e) {
            \DB::rollBack();
            \Log::warning('EstablecerCambioCarrera, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());
            $result = ['errorMessage' => 'No se pudo aplicar el descuento. Ha ocurrido una exepcion: '.$e->getMessage()];
        }

        return redirect()->route('supervision.revisar', $inscripcion->id)->with($result);
    }

    public function update_programa_estudios(Request $request, Inscripcion $inscripcion)
    {
        $request->validate([
            'escuela' => 'required',
            'especialidad' => 'sometimes|nullable',
            'instrumento' => 'sometimes|nullable'
        ]);

        $recibo_ins = $inscripcion->recibos->where('tipo_pag', 'I')->first();

        try {
            \DB::beginTransaction();
            $recibo_modificado = false;

            $nueva_escuela = AdmisionEscuela::where('nues', $request->escuela)->first();
            $escuela_admision = $inscripcion->escuela_area;

            // Si estaba inscrito a una escuela con suficiencia
            if($escuela_admision->estado_suficiencia == true){
                // Ya no quiere una escuela con suficiencia
                if($nueva_escuela->estado_suficiencia != true){
                    // eliminar concepto de suficiencia
                    $concepto_suficiencia = ConceptoMonto::where('proceso_id', $inscripcion->proceso_fase->proceso_id)->where('concepto_id', config('admision.suficiencia_id'))->where('tipo_postulante', $inscripcion->tipo_extraordinario_id)/*->where('tipo_colegio', $inscripcion->postulante->colegio->tipo)*/->where('estado',true)->first();

                    if(empty($concepto_suficiencia)){
                        $result = ['errorMessage' => 'No hay un concepto de suficiencia para este postulante','error'=>true];
                    } else {
                        $concepto_eliminar= $recibo_ins->recibo_conceptos->where('concepto_monto_id', $concepto_suficiencia->id)->first();
                        $recibo_ins->monto_calculado -= $concepto_eliminar->monto_actual;   // no puede tener descuento
                        $recibo_ins->monto_total -= $concepto_eliminar->monto_actual;
                        $recibo_ins->save();
                        $concepto_eliminar->delete();
                        $recibo_modificado = true;
                    }
                }
            } else {
                // No tenia escuela con suficiencia y ahora si quiere
                if($nueva_escuela->estado_suficiencia == true){
                    $concepto_suficiencia = ConceptoMonto::where('proceso_id', $inscripcion->proceso_fase->proceso_id)->where('concepto_id', config('admision.suficiencia_id'))/*->where('tipo_postulante', $inscripcion->tipo_extraordinario_id)->where('tipo_colegio', $inscripcion->postulante->colegio->tipo)*/->where('estado',true)->first();

                    
                    // Si ya pago su recibo de inscripcion
                    if($recibo_ins->monto_pagado || $recibo_ins->fecha_pagado){
                        // Generar reintegro de suficiencia
                        $recibo_reintegro = Recibo::create([
                            'inscripcion_id' => $inscripcion->id,
                            'monto_calculado' => $concepto_suficiencia->monto,
                            'monto_total' => $concepto_suficiencia->monto,
                            'tipo_pag' => 'R',
                            'cargado' => false
                        ]);

                        // Agregar nuevo monto de suficiencia
                        $nuevo_concepto = ReciboConcepto::create([
                            'recibo_id' => $recibo_reintegro->id,
                            'concepto_monto_id' => $concepto_suficiencia->id,
                            'monto_actual' => $concepto_suficiencia->monto,
                        ]);
                    } else {
                        // Agregar nuevo monto de suficiencia
                        $nuevo_concepto = ReciboConcepto::create([
                            'recibo_id' => $recibo_ins->id,
                            'concepto_monto_id' => $concepto_suficiencia->id,
                            'monto_actual' => $concepto_suficiencia->monto,
                        ]);

                        $recibo_ins->monto_calculado += $nuevo_concepto->monto_actual;   // no puede tener descuento
                        $recibo_ins->monto_total += $nuevo_concepto->monto_actual;
                        $recibo_ins->save();
                        $recibo_modificado = true;
                    }
                }
                

                if($recibo_modificado){
                    $pago = BancoBcp::where('insc_id',$inscripcion->id)
                                ->where('post_id',$inscripcion->postulante_id)
                                ->where('ndoc',$inscripcion->postulante->user->ndoc)
                                ->where('anho',$inscripcion->proceso_fase->anho)
                                ->where('insc_codi_web',$inscripcion->codigo_web)
                                ->where('esta_id',1)
                                ->where('tipo_pag', $recibo_ins->tipo_pag)
                                ->first();

                    if(!empty($pago)){
                        if($pago->flag == 0){   // No enviado
                            $pago->mont_calc = $recibo_ins->monto_total;
                            $pago->update();
                        } else {
                            $pago->mont_calc = $recibo_ins->monto_total;
                            $pago->oper = 'M';
                            $pago->flag = '0';
                            $pago->update();
                        }
                    }
                }
            }

            // Cambiar escuela
            $inscripcion->nues = $request->escuela;
            $inscripcion->numesp = $request->especialidad;
            $inscripcion->instrumento_id = $request->instrumento;
            $inscripcion->update();
            

            \DB::commit();
            $result = ['successMessage' => 'Actualizacion realizada con éxito', 'error' => false];
        } catch (\Exception $e) {
            \DB::rollBack();
            \Log::warning('CambiarCarrera, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());
            $result = ['errorMessage' => 'No se pudo aplicar el descuento. Ha ocurrido una exepcion: '.$e->getMessage()];
        }

        return $result;
    }
    
    public function show_usuario_postulante(User $user,Request $request) 
    {
        
        $postulante=null;
        $usuario=$user;
        if($request->postulante_id!=null)
        {
            $postulante=Postulante::find($request->postulante_id);
            $postulante->direccion_distrito_id=$postulante->ubigeo_direccion->id;//distrito
            $postulante->direccion_provincia_id=$postulante->ubigeo_direccion->ubigeo_parent->id;//departamento
            $postulante->direccion_departamento_id=$postulante->ubigeo_direccion->ubigeo_parent->ubigeo_parent->id;//departamento
            
            
            $postulante->colegio_distrito_id=$postulante->colegio->ubigeo->id;//distrito
            $postulante->colegio_provincia_id=$postulante->colegio->ubigeo->ubigeo_parent->id;//provincia
            $postulante->colegio_departamento_id=$postulante->colegio->ubigeo->ubigeo_parent->ubigeo_parent->id;//provincia
            
            $postulante->colegio_ubigeo=$postulante->colegio->ubig_dire_id;//distrito

        }
        $departamentos = Ubigeo::select('id', 'dpto', DB::raw("CONCAT(description, ' - ', dpto) AS descodigo"), 'description')->where('parent_id', 1)->get();

        return Inertia::render('Supervision/RevisarUserPostulante', compact('usuario', 'postulante','departamentos'));
    }

    public function update_usuario_postulante(User $user,Request $request) 
    {
        
        try {
            \DB::beginTransaction();
            $validated=$request->validate([
                'usuario.ndoc'=>['required'],
                'usuario.email'=>['required'],
                'usuario.firstname'=>['required'],
                'usuario.mothername'=>['required'],
                'usuario.fathername'=>['required'],
            ]);
            //\Log::debug(["validated"=> $validated["usuario"]]);
            $input = collect($validated["usuario"])->toArray();
            $user->update($input);
            
            if($request->postulante!=null){
                //\Log::debug(["validated"=>$request->postulante->id]);
                $postulante=Postulante::find($request->postulante["id"]);

                $validated=$request->validate([
                    'postulante.direccion'=>['required'],
                    'postulante.ubig_dire_id'=>['required'],
                    'postulante.ubig_naci_id'=>['required'],
                    'postulante.fnac'=>['required'],
                    'postulante.colegio_id'=>['required'],
                    'postulante.ano_egre'=>['required'],
                ]);
                
                $input = collect($validated["postulante"])->toArray();
                $postulante->update($input);
            }
        

            $result = ['successMessage' => 'Se ha actualizado del postulante con éxito','error'=>false];
            \DB::commit();
        } catch (\Exception $e) {
            \DB::rollBack();
            \Log::warning('eliminar_incripcion@reportecontroller, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());
            $result = ['errorMessage' => 'No se pudo realizar la actualizacion del registro','error'=>true];
            //throw $th;
        }
        return redirect()->back()->with($result);
    }

    public function showCambioCarreraForm(Request $request, Inscripcion $inscripcion)
    {
        // VALIDAR QUE ESTE INSCRITO
        if($inscripcion->estado != '3'){
            return redirect()->back()->with(['errorMessage' => 'No se puede realizar el cambio porque todavia no esta inscrito','error'=>true]);
        }

        $cambio_existente = CambioCarrera::where('inscripcion_id', $inscripcion->id)->whereNull('fecha_cambio')->first();
        if(!empty($cambio_existente)){
            return redirect()->back()->with(['errorMessage' => 'El postulante ya tiene un cambio de carrera pendiente','error'=>true]);
        }

        // VALIDAR QUE PUEDE CAMBIAR DE CARRERA
        $modalidad = $inscripcion->proceso_fase;
        if(!$modalidad->cambio_carrera || !$modalidad->tipo_cambio_carrera){
            return redirect()->back()->with(['errorMessage' => 'No estan permitidos los cambios de carrera en esta modalidad','error'=>true]);
        }

        $area_id = AdmisionEscuela::where('nues', $inscripcion->nues)->first()->admision_area;
        $proceso_id = $inscripcion->proceso_fase->proceso_id;
        $tipo = $modalidad->tipo_cambio_carrera;
        $escuelas = null;
        switch($tipo){
            // Dentro del mismo area excluyendo suficiencia (entradas y salidas)
            case 1: 
                if($inscripcion->escuela_area->estado_suficiencia){
                    return redirect()->back()->with(['errorMessage' => 'Los programas con suficiencia no pueden cambiarse en este proceso','error'=>true]);
                }
                $escuelas = $this->getEscuelasOfAreaForProcess($proceso_id, $inscripcion->tipo_extraordinario_id, $area_id, false);
                break;
            // Dentro del misma area incluyendo suficiencia
            case 2:
                $escuelas = $this->getEscuelasOfAreaForProcess($proceso_id, $inscripcion->tipo_extraordinario_id, $area_id, true);
                break;
            // Fuera de la misma area excluyendo suficiencia (entradas y salidas)
            case 3:   
                if($inscripcion->escuela_area->estado_suficiencia){
                    return redirect()->back()->with(['errorMessage' => 'Los programas con suficiencia no pueden cambiarse en este proceso','error'=>true]);
                }
                $escuelas = $this->getEscuelasOfAreaForProcess($proceso_id, $inscripcion->tipo_extraordinario_id, null, false);
                break;
            // Fuera de la misma area incluyendo suficiencia
            case 4:
                $escuelas = $this->getEscuelasOfAreaForProcess($proceso_id, $inscripcion->tipo_extraordinario_id, null, true);
                break;
            default: 
                return redirect()->back()->with(['errorMessage' => 'Error no identificado en el tipo de cambio de carrera','error'=>true]);
        }

        // Remover programa actual
        $nues_actual = $inscripcion->nues;
        /*$escuelas = $escuelas->filter(function ($value, $key) use($nues_actual){
            return $value['admision_escuela']['nues']!=$nues_actual;
        });*/
        
        return Inertia::render('Supervision/CambioCarrera', [
            'inscripcion_id' => $inscripcion->id,
            'datos' => $request->datos,
            'modalidad' => $request->modalidad,
            'programa_actual' => $request->programa_actual,
            'nues_actual' => $nues_actual,
            'escuelas' => $escuelas
        ]);
    }

    protected function getEscuelasOfAreaForProcess($proceso_id, $tipo_extraordinario_id, $area_id, $include_suficiencia)
    {
        // CAMBIAR DENTRO DE SU AREA
        $escuelas = ProcesoEscuela::with([
            'admision_escuela', 
            'admision_escuela.escuela_dufa' => function($query){            
                $query->select('nues', 'nesc')
                    ->where('nive', 'Z');
            }])
            ->whereHas('admision_escuela', function($query) use ($area_id, $include_suficiencia){ 
                if($area_id != null) {
                    $query->where('admision_area', $area_id);
                }
                if(!$include_suficiencia){
                    $query->where('estado_suficiencia', false);
                }
                $query->where('estado', true);
            })
            ->where('proceso_id', $proceso_id)
            ->where('tipo_extraordinario_id', $tipo_extraordinario_id?:null)
            ->where('estado', true)
            ->get();
        
        return $escuelas;
    }

    public function mostrarReciboSupervision(Inscripcion $inscripcion)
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
            ->orderBy('rc.recibo_id','ASC')
            ->get();

        foreach($recibos as $r){
            $r->_showDetails = true;
        }

        return Inertia::render('Supervision/MostrarRecibo', [
            'recibos' => $recibos,
            'suficiencia' => $suficiencia,
            'nombre' => $inscripcion->postulante->user->full_name,
            'ndoc' => $inscripcion->postulante->user->ndoc,
            'modalidad' => $inscripcion->proceso_fase->nombre,
            'inscripcion_id' => $inscripcion->id,
            'codigo_web' => $inscripcion->codigo_web
        ]);
    }
}
