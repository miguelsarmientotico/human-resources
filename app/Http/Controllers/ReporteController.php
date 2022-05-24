<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use App\Models\Persona;
use App\Models\CargoLaboral;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Illuminate\Database\Eloquent\Builder;
use App\Exports\InscritosExport;

use App\Exports\CorreosExport;
use App\Exports\CeprunsaExport;
use App\Exports\IngresantesExport;
use App\Exports\RegularizacionExport;
use Maatwebsite\Excel\Facades\Excel;
use Carbon\Carbon;

class ReporteController extends Controller
{

    public function showDashboard(Request $request)
    {

        /*$modalidades_activas = \DB::table('proceso_fases as pf')
            ->join('procesos as p', 'p.id', '=', 'pf.proceso_id')
            ->join('fases as f', 'f.id', '=', 'pf.fase_id')
            ->select('pf.id', 'pf.anho', 'pf.proceso_id', 'pf.fase_id', 'p.descripcion as proceso', 'f.descripcion as fase')
            ->where('pf.activo_insc', '=', true)
            ->get(); */
            
        //Inscritos por escuela y por proceso
        //  $inscritos_escuela = \DB::table('inscripciones')
        //     ->join('actescu', 'actescu.nues', '=', 'inscripciones.nues')
        //     ->select('actescu.nues', 'actescu.nesc as labels', \DB::raw("COUNT(*) as datasets" ))
        //     ->groupBy('actescu.nues', 'actescu.nesc')
        //     ->get();  

        // $inscritos_escuela = Inscripcion::with('escuela')
        //     //->select('actescu.nues', 'actescu.nesc as labels', \DB::raw("COUNT(*) as datasets" ))
        //     //->groupBy('actescu.nues', 'actescu.nesc')
        //     ->get();  
        
        //Cantidad de personas por sexo
        $personas_sexo=DB::table('personas')
        ->select(DB::raw("(CASE WHEN sexo = 'Masculino' THEN 'Masculino' WHEN sexo = 'Femenino' THEN 'Femenino' ELSE 'No indica' END) as labels"), DB::raw("COUNT(*) as datasets" ))
        ->groupBy('sexo')
        ->get();

        $personas_sexo_dataset = $personas_sexo->pluck('datasets')->all();
        $personas_sexo_labels = $personas_sexo->pluck('labels')->all();

        //Cantidad de Personas por Estado Civil
        $personas_estado_civil=DB::table('personas')
        ->select(DB::raw("(CASE WHEN estado_civil = 'Casado' THEN 'Casado' WHEN estado_civil = 'Soltero' THEN 'Soltero' WHEN estado_civil = 'Viudo' THEN 'Viudo' WHEN estado_civil = 'Divorciado' THEN 'Divorciado' WHEN estado_civil = 'Conviviente' THEN 'Conviviente' ELSE 'No indica' END) as labels"), 
        DB::raw("COUNT(*) as datasets" ))
        ->groupBy('estado_civil')
        ->get();

        $personas_estado_civil_dataset = $personas_estado_civil->pluck('datasets')->all();
        $personas_estado_civil_labels = $personas_estado_civil->pluck('labels')->all();
        // \Log::info($personas_estado_civil_dataset );
        // \Log::info($personas_estado_civil_labels );

        //Cantidad de Trabajadores por dependencia
       /* $personas_dependencias=\DB::table('personas')
        ->join('rol_informacion_documento_legajos', 'rol_informacion_documento_legajos.persona_id', '=', 'personas.id')
        ->join('informacion_roles', 'informacion_roles.rol_informacion_documento_legajo_id', '=', 'rol_informacion_documento_legajos.id')
        ->join('cargo_laborales', 'cargo_laborales.id', '=', 'informacion_roles.cargo_laboral_id')
        ->join('dependencias', 'dependencias.id', '=', 'cargo_laborales.dependencia_id')
        ->select("dependencias.nombre as labels", \DB::raw("COUNT(*) as datasets" ))
        ->groupBy('dependencias.nombre')
        ->get();

        $personas_dependencias_dataset = $personas_dependencias->pluck('datasets')->all();
        $personas_dependencias_labels = $personas_dependencias->pluck('labels')->all();*/

        //Cantidad de Trabajadores por Categoria de Contrato
        /*$personas_categoria=\DB::table('personas')
        ->join('rol_informacion_documento_legajos', 'rol_informacion_documento_legajos.persona_id', '=', 'personas.id')
        ->join('informacion_roles', 'informacion_roles.rol_informacion_documento_legajo_id', '=', 'rol_informacion_documento_legajos.id')
        ->join('tipo_categorias', 'tipo_categorias.id', '=', 'informacion_roles.tipo_categoria_id')
        ->select("tipo_categorias.descripcion as labels", \DB::raw("COUNT(*) as datasets" ))
        ->groupBy('tipo_categorias.descripcion')
        ->get();

        $personas_categoria_dataset = $personas_categoria->pluck('datasets')->all();
        $personas_categoria_labels = $personas_categoria->pluck('labels')->all();*/

        //Cantidad de Personas por Rango de edades
        /*$personas_categoria_edad=\DB::table('personas')
        ->join('rol_informacion_documento_legajos', 'rol_informacion_documento_legajos.persona_id', '=', 'personas.id')
        ->join('informacion_roles', 'informacion_roles.rol_informacion_documento_legajo_id', '=', 'rol_informacion_documento_legajos.id')
        ->get();*/
        $personas_categoria_edad=DB::table('personas')
        ->select(DB::raw("(date(now())-fecha_nacimiento)/365 as labels"),DB::raw("count(*) as datasets"))
        ->groupBy('labels')
        ->orderBy('labels','ASC')
        ->get();

       
        $personas_categoria_edad_dataset = $personas_categoria_edad->pluck('datasets')->all();
        $personas_categoria_edad_labels = $personas_categoria_edad->pluck('labels')->all();
        
        // listarContadorPersona()
        // \Log::debug(['$inscritos_escuela_dataset'=>$inscritos_escuela_dataset]);
        // \Log::debug(['$inscritos_escuela_labels'=>$inscritos_escuela_labels]);


        //Inscritos por escuela y por proceso
       /* $inscritos_escuela = \DB::table('inscripciones')
            ->join('actescu', 'actescu.nues', '=', 'inscripciones.nues')
            ->select('actescu.nues', 'actescu.nesc as labels', \DB::raw("COUNT(*) as datasets" ))
            ->groupBy('actescu.nues', 'actescu.nesc')
            ->get();  

        $inscritos_escuela_dataset = $inscritos_escuela->pluck('datasets')->all();
        $inscritos_escuela_labels = $inscritos_escuela->pluck('labels')->all();*/

        /*Cantidad de inscritos suficiencia
        $inscritos_suficiencia_dataset = [];
        $inscritos_suficiencia_labels = [];

        $escuelas2 = Escuela::whereIn('nues',[406,405,471,431])->get();
        foreach ($escuelas2 as $escuela2){
            $inscritos_escuela2 = Inscripcion::where('nues',$escuela2->nues)
            ->where('estado',3)
            ->where('proceso_fase_id',94)
            ->get();
            if($inscritos_escuela2->count() != 0){
                
                array_push($inscritos_suficiencia_labels,$escuela2->nesc);
                array_push($inscritos_suficiencia_dataset,$inscritos_escuela2->count());
                
                //\Log::debug(['num'=>$inscritos_escuela->count()]);
            }
        }*/
        

        /* Cantidad de expedientes por estados de atencion
         $atenciones_estado=\DB::table('atenciones')
        ->leftjoin('inscripciones', 'inscripciones.id', '=', 'atenciones.inscripcion_id')
        ->select(\DB::raw("(CASE WHEN atenciones.estado = '1' THEN 'Nuevos' WHEN atenciones.estado = '2' THEN 'Observado' WHEN atenciones.estado = '3' THEN 'Revisados' WHEN atenciones.estado = '8' THEN 'Beneficiado' ELSE 'Derivado' END) as labels"), \DB::raw("COUNT(*) as datasets" ))
        ->where('atenciones.condicion', '=', true)
        ->where('inscripciones.proceso_fase_id','=',94)
        ->groupBy('atenciones.estado')
        ->get();

        $atenciones_estado_dataset = $atenciones_estado->pluck('datasets')->all();
        $atenciones_estado_labels = $atenciones_estado->pluck('labels')->all(); */

        /* Cantidad de expedientes por estados de Inscripción 
        $inscripciones_estado=\DB::table('inscripciones')
        ->select(\DB::raw("(CASE WHEN estado = '1' THEN 'Pendiente de Revisión' WHEN estado = '2' THEN 'Observado' WHEN estado = '5' THEN 'Pendiente de Pago' WHEN estado = '3' THEN 'Inscritos/Pagaron' ELSE 'Sin Estado' END) as labels"), \DB::raw("COUNT(*) as datasets" ))
        ->where('inscripciones.proceso_fase_id','=',94)
        ->groupBy('estado')
        ->get();

        $inscritos_estado_dataset = $inscripciones_estado->pluck('datasets')->all();
        $inscritos_estado_labels = $inscripciones_estado->pluck('labels')->all();*/


        /* Cantidad de inscritos por tipo de colegio por Proceso Fase
        $inscripciones_tipo_colegio=\DB::table('inscripciones')
        ->join('postulantes', 'postulantes.id', '=', 'inscripciones.postulante_id')
        ->join('colegios', 'colegios.codigo', '=', 'postulantes.colegio_id')
        ->select(\DB::raw("(CASE WHEN colegios.tipo = '1' THEN 'Nacional' 
        WHEN colegios.tipo = '2' THEN 'Parroquial' ELSE 'Privado' END) as labels"), \DB::raw("COUNT(*) as datasets" ))
        ->where('inscripciones.estado', '=', '3')
        ->where('inscripciones.proceso_fase_id','=',94)
        ->groupBy('colegios.tipo')
        ->get();  

        $inscritos_tipo_colegio_dataset = $inscripciones_tipo_colegio->pluck('datasets')->all();
        $inscritos_tipo_colegio_labels = $inscripciones_tipo_colegio->pluck('labels')->all(); */
        


        /* Cantidad de inscritos por tipo de colegio por Proceso Fase
         $inscripciones_tipo_colegio=\DB::table('inscripciones')
        ->join('postulantes', 'postulantes.id', '=', 'inscripciones.postulante_id')
        ->join('colegios', 'colegios.codigo', '=', 'postulantes.colegio_id')
        ->leftjoin('atenciones', 'atenciones.inscripcion_id','=','inscripciones.id')
        ->select(\DB::raw("(CASE WHEN colegios.tipo = '1' THEN 'Nacional' 
        WHEN colegios.tipo = '2' THEN 'Parroquial' 
        ELSE 'Privado' END) as labels"), \DB::raw("COUNT(*) as datasets" ))
        ->where('atenciones.condicion', '=', true)
        ->groupBy('colegios.tipo')
        ->get();  

        $inscritos_tipo_colegio_dataset = $inscripciones_tipo_colegio->pluck('datasets')->all();
        $inscritos_tipo_colegio_labels = $inscripciones_tipo_colegio->pluck('labels')->all(); */

         /*Cantidad de inscritos por submodalidades de extraordinarios por Proceso Fase
         $inscripciones_submodalidades=\DB::table('inscripciones')
        ->join('proceso_fases', 'proceso_fases.id', '=', 'inscripciones.proceso_fase_id')
        ->join('tipo_extraordinarios', 'tipo_extraordinarios.id', '=', 'inscripciones.tipo_extraordinario_id')
        ->join('atenciones', 'atenciones.inscripcion_id','=','inscripciones.id')
        ->select("tipo_extraordinarios.descripcion as labels", \DB::raw("COUNT(*) as datasets" ))
        ->where('atenciones.condicion', '=', true)
        ->where('inscripciones.proceso_fase_id','=',94)
        ->groupBy('tipo_extraordinarios.descripcion')
        ->get();  

        $inscripciones_submodalidades_dataset = $inscripciones_submodalidades->pluck('datasets')->all();
        $inscripciones_submodalidades_labels = $inscripciones_submodalidades->pluck('labels')->all(); */

        /* Cantidad de inscritos por areas y por Proceso Fase
         $inscripciones_area=\DB::table('inscripciones')
        ->join('actescu', 'actescu.nues', '=', 'inscripciones.nues')
        ->join('atenciones', 'atenciones.inscripcion_id','=','inscripciones.id')
        ->select(\DB::raw("(CASE WHEN actescu.area = '1' THEN 'Biomedicas' 
        WHEN actescu.area = '2' THEN 'Ingenierias' 
        ELSE 'Sociales' END) as labels"), \DB::raw("COUNT(*) as datasets" ))
        ->where('atenciones.condicion', '=', true)
        ->groupBy('actescu.area')
        ->get();  

        $inscripciones_area_dataset = $inscripciones_area->pluck('datasets')->all();
        $inscripciones_area_labels = $inscripciones_area->pluck('labels')->all(); 
    
        $inscripciones_area_dataset = [];
        $inscripciones_area_labels = []; */

        /*$escuelas = EscuelaArea::select(
            \DB::raw("(CASE WHEN area = '1' THEN 'Biomedicas' 
        WHEN area = '2' THEN 'Ingenierias' 
        ELSE 'Sociales' END) as label"),'area','nesc','nues')
        ->where('area','<>','')->orderBy('area','DESC')->get();
        $escuelas =AdmisionEscuela::with([
                'escuela_dufa' => function($q){ $q->select('nues', 'nesc'); }
            ])
            ->select(\DB::raw("(CASE WHEN admision_area = '1' THEN 'Biomedicas' WHEN admision_area = '2' THEN 'Ingenierias'  ELSE 'Sociales' END) as label"),'admision_area','nues')
            ->where('admision_area','!=','')
            ->orderBy('admision_area','DESC')
            ->get();
        
        $current_area_label=' ';


        foreach ($escuelas as $escuela){

    
            //\Log::debug(['area'=>$escuela->area,'escuela'=>$escuela->nesc]);
            if($current_area_label!=$escuela->label){

                $current_area_label=$escuela->label;
                //\Log::debug(['label'=>$current_area_label,'counter'=>$inscripciones_area_dataset]);
                array_push($inscripciones_area_dataset,0);
                array_push($inscripciones_area_labels,$current_area_label);
            }
            //\Log::debug(['area'=>$escuela->area,'escuela'=>$escuela->nesc,'escuela'=>$escuela->nues]);
             
            $inscritos_escuela = Inscripcion::where('nues',$escuela->nues)->where('estado','3')->where('proceso_fase_id',94)->get();
            $last_key = count($inscripciones_area_dataset) - 1;
            $inscripciones_area_dataset[$last_key]+=$inscritos_escuela->count();
            //\Log::debug(['key'=>$last_key,'total'=>$inscripciones_area_dataset[$last_key],'escuela'=>$inscritos_escuela->count()]);
         }

         //\Log::debug(["labels"=>$inscripciones_area_labels,"counter"=>$inscripciones_area_dataset]);*/
        $query2 =collect();
        $inicio=0;
        $fin=0;
        $a=collect();
        $b=collect();
        $c=collect();
        for ($i = 0; $i < 100; $i=$i+10){
    
            $query=DB::table('personas')
            ->select("sexo",DB::raw("count((date(now())-fecha_nacimiento)/365) as numero"))
            ->where(DB::raw("(date(now())-fecha_nacimiento)/365"), ">=" ,$i)
            ->where(DB::raw("(date(now())-fecha_nacimiento)/365"), "<" ,$i+10)
            ->groupBy('sexo')
            ->get();
            $inicio =$i;
            $fin =$i+10-1;
            if($query->count()==0){
                 \Log::info('vacio');
                $query2->push(["Femenino"=>0,"0"=>0,"1"=>"[".$inicio.' , '.$fin."]"]);
            }
             if($query->count() == 2){ 
             }
            $s= 0;
            $a=collect([]);
            $b=collect([]);
            $c=collect([]);
            // \Log::info($inicio);
            foreach ($query as $key => $detalle) {
                if($detalle->sexo =='Femenino'){
                    $a=collect(['Femenino'=> $detalle->numero]);
                }
                else if($detalle->sexo =='Masculino' ){
                    $b=collect(['Masculino'=> $detalle->numero]);
                    $c=collect(['Masculino'=> "[".$inicio.' , '.$fin."]"]);
                    $b = $a->concat($b);
                    $c = $b->concat($c);

                    $query2->push($c); 
                }
     
            }

        }
              
            $listnodefinidos=collect([]);
             $query3=$query2->shift(); 
             \Log::info($query3); 
             
             $listnodefinidos->push($query3->pull('Femenino')+$query3->pull('0'));

             $personas_edad_nodefinidos_dataset = $listnodefinidos;
             \Log::info($personas_edad_nodefinidos_dataset); 
             $personas_edad_masculino_dataset = $query2->pluck('0')->all();
             $personas_edad_femenino_dataset = $query2->pluck('Femenino')->all();
             $personas_edad_labels = $query2->pluck('1')->all();

            //  \Log::info($personas_edad_masculino_dataset);
            //  \Log::info($personas_edad_femenino_dataset);   
            //  \Log::info($personas_edad_labels);      

        /* return Inertia::render('Admin/Dashboard', [
            'inscritos_escuela_dataset' => $inscritos_escuela_dataset,
            'inscritos_escuela_labels' => $inscritos_escuela_labels,
            //'inscritos_estado_dataset' => $inscritos_estado_dataset,
            //'inscritos_estado_labels' => $inscritos_estado_labels,
            // 'inscritos_tipo_colegio_dataset' => $inscritos_tipo_colegio_dataset,
            // 'inscritos_tipo_colegio_labels' => $inscritos_tipo_colegio_labels,
            //'modalidades_activas' => $modalidades_activas,
            'inscripciones_submodalidades_dataset' => $inscripciones_submodalidades_dataset,
            'inscripciones_submodalidades_labels' => $inscripciones_submodalidades_labels,
            'inscripciones_area_dataset' => $inscripciones_area_dataset,
            'inscripciones_area_labels' => $inscripciones_area_labels,
        ]); */
        // \Log::info(auth()->user()->email);
        return Inertia::render('Admin/Dashboard', [
            'personas_sexo_dataset' => $personas_sexo_dataset,
            'personas_sexo_labels' => $personas_sexo_labels,
            'personas_estado_civil_dataset' => $personas_estado_civil_dataset,
            'personas_estado_civil_labels'=> $personas_estado_civil_labels,
            //'personas_dependencias_dataset' => $personas_dependencias_dataset,
            //'personas_dependencias_labels' => $personas_dependencias_labels,
            /*'personas_categoria_dataset' => $personas_categoria_dataset,
            'personas_categoria_labels' => $personas_categoria_labels,*/
            'personas_categoria_edad_dataset' => $personas_categoria_edad_dataset,
            'personas_categoria_edad_labels' => $personas_categoria_edad_labels,

            'personas_edad_masculino_dataset' => $personas_edad_masculino_dataset,
            'personas_edad_femenino_dataset' => $personas_edad_femenino_dataset,
            'personas_edad_labels' => $personas_edad_labels,
            'personas_edad_nodefinidos_dataset' => $personas_edad_nodefinidos_dataset,

        ]);
    }

    public function listarContadorPersona(){

          
}
///////CHEQUEA LA DEFINICION (esta consulta trae todos los expedientes atendidos por mi en estado 3 de la tabla atenciones)
    // Retorna todas las inscripciones de un proceso para repartir entre los operadores 
    public function getReporteViewAtendidos(Request $request)
    {
        if(!$request->has('page')){
            // $modalidades_activas = \DB::table('proceso_fases as pf')
            //     ->join('procesos as p', 'p.id', '=', 'pf.proceso_id')
            //     ->join('fases as f', 'f.id', '=', 'pf.fase_id')
            //     ->select('pf.id', 'pf.anho', 'pf.proceso_id', 'pf.fase_id', 'p.descripcion as proceso', 'f.descripcion as fase')
            //     ->where('pf.activo_insc', '=', true)
            //     ->get();

            /*$modalidades_activas = ProcesoFase::with('proceso','fase')
                ->where('activo_insc', '=', true)
                ->get();*/

            $is_supervisor = auth()->user()->roles->where('name', 'Supervisor')->count() > 0;

            return Inertia::render('Operador/Reportes/Atendidos', [
                'modalidades_activas' => $modalidades_activas,
                'is_supervisor' => $is_supervisor,
            ]);
        }
        $filter=$request->filter;
        $operador = auth()->user()->operador;

        // $query = \DB::table('atenciones as a')
        // ->join('inscripciones as i', 'i.id', '=', 'a.inscripcion_id')
        // /*->join(\DB::connection('mysql'))->table('actescu as e', 'e.nues', '=', 'i.nues')*/
        // ->join('postulantes as p', 'p.id', '=', 'i.postulante_id')
        // ->join('users as u', 'u.id', '=', 'p.user_id')
        // /*->select('a.id', \DB::raw("CONCAT(u.fathername, '/', u.mothername, ', ' , u.firstname) as nombre"), 'p.id as postulante_id', 'u.email', 'p.telefono', 'i.id as inscripcion_id', 'i.codigo_web', 'e.nesc', 'i.numesp', 'i.created_at as fecha_inscrito', 'i.estado', 'a.fecha_atendido')*/
        // ->select('a.id', \DB::raw("CONCAT(u.fathername, '/', u.mothername, ', ' , u.firstname) as nombre"), 'p.id as postulante_id', 'u.email', 'p.telefono', 'i.id as inscripcion_id', 'i.codigo_web', 'i.numesp', 'i.created_at as fecha_inscrito', 'i.estado', 'a.fecha_atendido')
        // ->where('i.proceso_fase_id', $request->proceso_fase_id)    // $request->proceso_fase_id
        // ->where('a.operador_id', $operador->id)
        // ->where('a.estado', '3')    // tabla atenciones ACEPTADO=3
        // ->where('a.condicion', true)
        // ->where('u.ndoc', 'like', '%' . $request->filter . '%');
        
        // $query= Atencion::with(['inscripcion'])
        //     ->with(['inscripcion'=>function ($query) use($request){
        //         $query->with('postulante.user','escuela','proceso_fase')
        //         ->where('id',$request->proceso_fase_id);
        //     }]) 
        //     // ->whereHas('inscripcion',function ($query) use($request){
        //     //     $query->with('postulante.user','escuela','proceso_fase')
        //     //     ->where('id',$request->proceso_fase_id);
        //     // })               
        // ->where('operador_id',  $operador->id)
        // ->where('estado', '3');// tabla atenciones ACEPTADO=3

        $callback_filter=function ($query) use($filter){
            $query->where(\DB::raw("UNACCENT(UPPER(CONCAT(firstname, ' ', fathername, ' ', mothername)))"), 'like', '%' . strtoupper($filter) . '%')
            ->orWhere('email', 'like', '%' . $filter . '%');
        };

        $escuelas = Escuela::where('nesc', 'like', '%' . strtoupper($filter) . '%')->select('nues')->pluck('nues'); 

        $query= Inscripcion::with('escuela','instrumento', //'especialidad' dont work
        'postulante.user','postulante.colegio.ubigeo','postulante.ubigeo_direccion','atenciones','escuela.facultad')
        // ->with(['atenciones'=>function ($query) use ($operador){
        //     $query->where('operador_id',  $operador->id)
        //     ->where('estado', '3');
        // }])
        ->whereHas('atenciones',function ($query) use ($operador){
            $query->where('operador_id',  $operador->id)
            ->where('estado', '3');
        })
        ->where(function ($query) use($filter, $callback_filter, $escuelas){
            $query->whereHas('postulante.user', $callback_filter)
            ->orWhere('codigo_web', 'like', '%' . $filter . '%')->orWhere('created_at', 'like', '%' . $filter . '%')
            ->orWhere('estado', $filter)
            ->orWhereIn('nues', $escuelas);
        })
        ->where('proceso_fase_id', $request->proceso_fase_id);


        $sortby = $request->sortby;

        if ($sortby && !empty($sortby)) {                        
            $sortdirection = $request->sortdesc == "true" ? 'desc' : 'asc';
            $query = $query->orderBy($sortby, $sortdirection);
        }

        return $query->paginate($request->size);
    }
    public function getReporteViewPreInscritos(Request $request)
    {
        if(!$request->has('page')){
            
            $modalidades_activas = ProcesoFase::with('proceso','fase')
                ->where('activo_insc', '=', true)
                ->get();
            
            $is_supervisor = auth()->user()->roles->where('name', 'Supervisor')->count() > 0;

            return Inertia::render('Operador/Reportes/Preinscritos', [
                'modalidades_activas' => $modalidades_activas,
                'is_supervisor' => $is_supervisor,
            ]);
        }
        $filter=$request->filter;
        $operador = auth()->user()->operador;
        
        // $query= Atencion::with('inscripcion.postulante.user','inscripcion.escuela','inscripcion.proceso_fase')
        //     ->with(['inscripcion'=>function ($query) use($request){
        //         $query->where('id',$request->proceso_fase_id);
        //     }])                
        // ->where('operador_id',  $operador->id)
        // ->where('estado', '3');

        $callback_filter=function ($query) use($filter){
            $query->where(\DB::raw("UNACCENT(UPPER(CONCAT(firstname, ' ', fathername, ' ', mothername)))"), 'like', '%' . strtoupper($filter) . '%')
            ->orWhere('email', 'like', '%' . $filter . '%');
        };

        $escuelas = Escuela::where('nesc', 'like', '%' . strtoupper($filter) . '%')->select('nues')->pluck('nues'); 


        $query= Inscripcion::with('escuela', 'instrumento',//'especialidad' dont work
        'postulante.user','postulante.colegio.ubigeo','postulante.ubigeo_direccion','atenciones','escuela.facultad')
        ->with(['atenciones'=>function ($query){
            $query->where('condicion', true);
        }])
        ->where(function ($query) use($filter, $callback_filter, $escuelas){
            $query->whereHas('postulante.user', $callback_filter)
            ->orWhere('codigo_web', 'like', '%' . $filter . '%')->orWhere('created_at', 'like', '%' . $filter . '%')
            ->orWhere('estado', $filter)
            ->orWhereIn('nues', $escuelas);
        })
        ->where('estado','!=', '3') //3=> inscrito, buscar todos los estados menos el inscrito
        ->where('proceso_fase_id', $request->proceso_fase_id);
        

        $sortby = $request->sortby;

        if ($sortby && !empty($sortby)) {                        
            $sortdirection = $request->sortdesc == "true" ? 'desc' : 'asc';
            $query = $query->orderBy($sortby, $sortdirection);
        }

        return $query->paginate($request->size);
    }
    public function getReporteViewInscritos(Request $request)
    {
        if(!$request->has('page')){
            
            $modalidades_activas = ProcesoFase::with('proceso','fase')
                ->where('activo_insc', '=', true)
                ->get();

            $is_supervisor = auth()->user()->roles->where('name', 'Supervisor')->count() > 0;

            return Inertia::render('Operador/Reportes/Inscritos', [
                'modalidades_activas' => $modalidades_activas,
                'is_supervisor' => $is_supervisor,
            ]);
        }

        $filter=$request->filter;
        $operador = auth()->user()->operador;
        
        // $query= Atencion::with('inscripcion.postulante.user','inscripcion.escuela','inscripcion.proceso_fase')
        //     ->with(['inscripcion'=>function ($query) use($request){
        //         $query->where('id',$request->proceso_fase_id);
        //     }])                
        // ->where('operador_id',  $operador->id)
        // ->where('estado', '3');

        $callback_filter=function ($query) use($filter){
            $query->where(\DB::raw("UNACCENT(UPPER(CONCAT(firstname, ' ', fathername, ' ', mothername)))"), 'like', '%' . strtoupper($filter) . '%')
            ->orWhere('email', 'like', '%' . $filter . '%');
        };

        $escuelas = Escuela::where('nesc', 'like', '%' . strtoupper($filter) . '%')->select('nues')->pluck('nues'); 


        $query= Inscripcion::with('escuela', 'instrumento',//'especialidad' dont work
        'postulante.user','postulante.colegio.ubigeo','postulante.ubigeo_direccion','atenciones','escuela.facultad')
        ->with(['atenciones'=>function ($query){
            $query->where('condicion', true);
        }])
        ->where(function ($query) use($filter, $callback_filter, $escuelas){
            $query->whereHas('postulante.user', $callback_filter)
            ->orWhere('codigo_web', 'like', '%' . $filter . '%')->orWhere('created_at', 'like', '%' . $filter . '%')
            ->orWhere('estado', $filter)
            ->orWhereIn('nues', $escuelas);
        })
        ->where('proceso_fase_id', $request->proceso_fase_id)
        ->where('estado', '3'); //3=> inscrito

        // $query = \DB::table('atenciones as a')
        // ->join('inscripciones as i', 'i.id', '=', 'a.inscripcion_id')
        // /*->join(\DB::connection('mysql'))->table('actescu as e', 'e.nues', '=', 'i.nues')*/
        // ->join('postulantes as p', 'p.id', '=', 'i.postulante_id')
        // ->join('users as u', 'u.id', '=', 'p.user_id')
        // /*->select('a.id', \DB::raw("CONCAT(u.fathername, '/', u.mothername, ', ' , u.firstname) as nombre"), 'p.id as postulante_id', 'u.email', 'p.telefono', 'i.id as inscripcion_id', 'i.codigo_web', 'e.nesc', 'i.numesp', 'i.created_at as fecha_inscrito', 'i.estado', 'a.fecha_atendido')*/
        // ->select('a.id', \DB::raw("CONCAT(u.fathername, '/', u.mothername, ', ' , u.firstname) as nombre"), 'p.id as postulante_id', 'u.email', 'p.telefono', 'i.id as inscripcion_id', 'i.codigo_web', 'i.numesp', 'i.created_at as fecha_inscrito', 'i.estado', 'a.fecha_atendido')
        // ->where('i.proceso_fase_id', $request->proceso_fase_id)    // $request->proceso_fase_id
        // ->where('a.operador_id', $operador->id)
        // ->where('a.estado', '3')    // aceptado
        // ->where('a.condicion', true)
        // ->where('u.ndoc', 'like', '%' . $request->filter . '%');
        $sortby = $request->sortby;

        if ($sortby && !empty($sortby)) {                        
            $sortdirection = $request->sortdesc == "true" ? 'desc' : 'asc';
            $query = $query->orderBy($sortby, $sortdirection);
        }

        return $query->paginate($request->size);
    }

    public function getReporteViewIngresantes(Request $request)
    {
        if(!$request->has('page')){
            
            $modalidades_activas = ProcesoFase::with('proceso','fase')
                ->where('activo_busqueda', '=', true)
                ->get();

            $is_supervisor = auth()->user()->roles->where('name', 'Supervisor')->count() > 0;

            return Inertia::render('Operador/Reportes/Ingresantes', [
                'modalidades_activas' => $modalidades_activas,
                'is_supervisor' => $is_supervisor,
            ]);
        }

        $filter=$request->filter;
        $operador = auth()->user()->operador;

        $callback_filter=function ($query) use($filter){
            $query->where(\DB::raw("UNACCENT(UPPER(CONCAT(firstname, ' ', fathername, ' ', mothername)))"), 'like', '%' . strtoupper($filter) . '%')
            ->orWhere('email', 'like', '%' . $filter . '%')
            ->orWhere('nro_expediente', 'like', '%' . $filter . '%');
        };

        $escuelas = Escuela::where('nesc', 'like', '%' . strtoupper($filter) . '%')->select('nues')->pluck('nues'); 


        $query= Inscripcion::with('escuela', 'instrumento',//'especialidad' dont work
        'postulante.user','postulante.colegio.ubigeo','postulante.ubigeo_direccion','atenciones','escuela.facultad')
        ->with(['atenciones'=>function ($query){
            $query->where('condicion', true);
        }])
        ->where(function ($query) use($filter, $callback_filter, $escuelas){
            $query->whereHas('postulante.user', $callback_filter)
            ->orWhere('codigo_web', 'like', '%' . $filter . '%')->orWhere('created_at', 'like', '%' . $filter . '%')
            ->orWhere('estado', $filter)
            ->orWhereIn('nues', $escuelas);
        })
        ->where('proceso_fase_id', $request->proceso_fase_id)
        ->where('estado', '7');

        $sortby = $request->sortby;

        if ($sortby && !empty($sortby)) {                        
            $sortdirection = $request->sortdesc == "true" ? 'desc' : 'asc';
            $query = $query->orderBy($sortby, $sortdirection);
        }

        return $query->paginate($request->size);
    }

    public function getReporteViewGenerales(Request $request)
    {
        $personas = Persona::select('id as value', 'nombres as text')->get();

        return Inertia::render('Operador/Reportes/Index', [
            'personas' => $personas,
        ]);
        // if(!$request->has('page')){
            
        //     $modalidades_activas = ProcesoFase::with('proceso','fase')
        //         ->where('activo_insc', '=', true)
        //         ->get();
        //     return Inertia::render('Operador/Reportes/Atendidos', [
        //         'modalidades_activas' => $modalidades_activas,
        //     ]);
        // }

        // $operador = auth()->user()->operador;

      
        
        // $query= Atencion::with('inscripcion.postulante.user','inscripcion.escuela','inscripcion.proceso_fase')
        //     ->with(['inscripcion'=>function ($query) use($request){
        //         $query->where('id',$request->proceso_fase_id);
        //     }])                
        // ->where('operador_id',  $operador->id)
        // ->where('estado', '3');// tabla atenciones ACEPTADO=3
        // // $query = Atencion::with('inscripcion');

        // $sortby = $request->sortby;

        // if ($sortby && !empty($sortby)) {                        
        //     $sortdirection = $request->sortdesc == "true" ? 'desc' : 'asc';
        //     $query = $query->orderBy($sortby, $sortdirection);
        // }

        // return $query->paginate($request->size);
    }
    
//////////////////////////////////////// Reportes Exel /////////////////////////////////////////////////
    public function getReportePersonas(Request $request)
    {
        //$request->validate(['sexo' => 'required']);
    

        //$resultados=Persona::with('id','nombres','apellido_paternidad','apellido_maternidad', 'sexo') ->where('sexo', $request->sexo)
        $resultados=Persona::select(
          'nombres',
          'apellido_paterno',
          'apellido_materno',
          'nacionalidad',
          'sexo',
          'fecha_nacimiento',
          'correo_institucional',
          'correo_principal',
          'telefono',    
          'celular',
          'estado_civil',    
          'grupo_sanguineo',
        )
          ->orderBy('id')
          ->get(); //3=> inscrito


        return $resultados;
    }
    public function getReporteInscritos(Request $request)
    {
        $request->validate(['sexo' => 'required']);
    

        //$resultados=Persona::with('id','nombres','apellido_paternidad','apellido_maternidad', 'sexo') ->where('sexo', $request->sexo)
        $resultados=CargoLaboral::select('nombre','dependencia_id')
                    ->orderBy('id')
                    ->get(); //3=> inscrito


        return $resultados;
    }

    public function getReportePreinscritos(Request $request)
    {
        $request->validate(['proceso_fase_id' => 'required|integer']);

        $resultados=Inscripcion::with('escuela','instrumento','postulante.user',
            'postulante.colegio.ubigeo.ubigeo_parent.ubigeo_parent','postulante.ubigeo_direccion','atenciones','escuela.facultad')
                    ->with(['atenciones'=>function ($query){
                        $query->where('condicion', true);
                    }])                    
                    ->where('proceso_fase_id', $request->proceso_fase_id)
                    ->orderBy('nues')
                    ->where('estado', '<>', '3')->get(); //5=> preincritos

        foreach($resultados as $resultado){
            $resultado->especialidad;
            
            $resultado->ubicacion_colegio=$resultado->postulante->colegio->ubigeo->description.', '.
            $resultado->postulante->colegio->ubigeo->ubigeo_parent->description.', '.
            $resultado->postulante->colegio->ubigeo->ubigeo_parent->ubigeo_parent->description;
        }
                    
        return $resultados;
    }

    public function getReporteInscritosSuficiencia(Request $request)
    {
        $request->validate(['proceso_fase_id' => 'required|integer']);

        $resultados=Inscripcion::with('escuela','instrumento','postulante.user','aula_asignada.aula','aula_asignada.turno',
            'postulante.colegio.ubigeo.ubigeo_parent.ubigeo_parent','postulante.ubigeo_direccion','atenciones','escuela.facultad')
                    ->with(['atenciones'=>function ($query){
                        $query->where('condicion', true);
                    }])
                    ->where('proceso_fase_id', $request->proceso_fase_id)
                    ->where('estado', '3')
                    ->orderBy('nues')
                    ->whereIn('nues',[406,405,471,431])->get();

        foreach($resultados as $resultado){
            $resultado->especialidad;

            $resultado->ubicacion_colegio=$resultado->postulante->colegio->ubigeo->description.', '.
            $resultado->postulante->colegio->ubigeo->ubigeo_parent->description.', '.
            $resultado->postulante->colegio->ubigeo->ubigeo_parent->ubigeo_parent->description;
            
        }

        return $resultados;
    }
    public function getReportePreinscritosSuficiencia(Request $request)
    {
        $request->validate(['proceso_fase_id' => 'required|integer']);

        $resultados=Inscripcion::with('escuela','instrumento','postulante.user','aula_asignada.aula','aula_asignada.turno',
                    'postulante.colegio.ubigeo.ubigeo_parent.ubigeo_parent','postulante.ubigeo_direccion','atenciones','escuela.facultad')
                    ->with(['atenciones'=>function ($query){
                        $query->where('condicion', true);
                    }])
                    ->where('proceso_fase_id', $request->proceso_fase_id)
                    ->where('estado', '<>', '3')
                    ->orderBy('nues')
                    ->whereIn('nues',[406,405,471,431])->get();

        foreach($resultados as $resultado){
            $resultado->especialidad;

            $resultado->ubicacion_colegio=$resultado->postulante->colegio->ubigeo->description.', '.
            $resultado->postulante->colegio->ubigeo->ubigeo_parent->description.', '.
            $resultado->postulante->colegio->ubigeo->ubigeo_parent->ubigeo_parent->description;
        }
        return $resultados;
    }
    public function getReporteAceptadoNoPagadoficiencia(Request $request)
    {
        $request->validate(['proceso_fase_id' => 'required|integer']);

        $resultados=Inscripcion::with('escuela','instrumento','postulante.user','aula_asignada.aula','aula_asignada.turno',
                    'postulante.colegio.ubigeo.ubigeo_parent.ubigeo_parent','postulante.ubigeo_direccion','atenciones','escuela.facultad')
                    ->with(['atenciones'=>function ($query){
                        $query->where('condicion', true);
                    }])
                    ->where('proceso_fase_id', $request->proceso_fase_id)
                    ->where('estado', '5')
                    ->orderBy('nues')
                    ->whereIn('nues',[406,405,471,431])->get();

        foreach($resultados as $resultado){
            $resultado->especialidad;

            $resultado->ubicacion_colegio=$resultado->postulante->colegio->ubigeo->description.', '.
            $resultado->postulante->colegio->ubigeo->ubigeo_parent->description.', '.
            $resultado->postulante->colegio->ubigeo->ubigeo_parent->ubigeo_parent->description;
        }
        return $resultados;
    }

    // Se cambio hay que revisar esto
    public function revisarReporte(Atencion $atencion)
    {
        $inscripcion = $atencion->inscripcion;
        $inscripcion->escuela;
        $inscripcion->especialidad;
        $inscripcion->instrumento;
        $postulante = $inscripcion->postulante;

        
        $datos = User::with('postulante.colegio','docuTipo',
                        'postulante.ubigeo_nacimiento')
                        ->where('id', $postulante->user_id)->first();                       
        
        $operadores = User::role(['Supervisor'])->whereHas('operador',function($q){$q->whereNull('deleted_at');})->without(['roles','permissions'])->select('id', \DB::raw("CONCAT(firstname, ' ', fathername,' ', mothername) AS nombre"))->get();

        $dni = $datos->ndoc;

        $ceprequintos = PostulanteAntiguo::with('regi_inscripciones')->where('post_ndoc', $dni)
                        ->whereHas('regi_inscripciones', function (Builder $query){
                            $query->where('insc_ano_proc', '2022')->where('insc_proc',4)->where('esta_id','3');
                        })->first();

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

        $modalidad = ProcesoFase::where('activo',true)->where('activo_insc',true)->where('activo_reg',true)->first();
        $recibo = Recibo::where('inscripcion_id',$inscripcion->id)->first();    

        $documentacion = Document::with('tipo_doc')
                        ->where('inscripcion_id', $inscripcion->id)->get();
        
        $departamentos = Ubigeo::select('id', 'dpto', \DB::raw("CONCAT(description, ' - ', dpto) AS descodigo"), 'description')->where('parent_id', 1)->get();

        $user_rol = auth()->user()->getRoleNames();
        
        return Inertia::render('Operador/Reportes/Revisar', [
            'atencion' => $atencion,
            'postulante' => $postulante,
            'documentacion' => $documentacion,
            'datos' => $datos,
            'operadores' => $operadores,
            'inscripcion' => $inscripcion,
            'departamentos' => $departamentos,
            'user_rol' => $user_rol,
            'ceprequintos' => $ceprequintos,
            'alumno_unsa' => $alumno_unsa,
            'modalidad' => $modalidad,
            'escuelas_pre' => $escuelas_pre,
            'recibo' => $recibo,
        ]);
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
        $inscripcion = $atencion->inscripcion;
        //\Log::debug(["incripcion"=>$request->colegio_id]);
        if($inscripcion->estado=='3'){
            $result = ['errorMessage' => 'El postulante ya ha realizado un pago','error'=>true];
            
            return $result;
        }else{
            try {
                \DB::beginTransaction(); 

                $new_colegio=Colegio::find($request->colegio_id);
                $old_tipo_colegio = $inscripcion->postulante->colegio->tipo;

                $postulante=Postulante::find($inscripcion->postulante->id);
                $postulante->colegio_id=$request->colegio_id;
                $postulante->update();

                if($old_tipo_colegio!=$new_colegio->tipo)
                {
                    $inscripcion->recibo->recibo_conceptos()->delete();
                    Recibo::find($inscripcion->recibo->id)->delete();

                    $concepto_montos = ConceptoMonto::where('proceso_id', $inscripcion->proceso_fase->proceso_id)
                        ->where('tipo_colegio', $new_colegio->tipo)
                        ->where('tipo_postulante', 1)
                        ->where('estado', true)
                        ->get();

                    $suficiencia = ConceptoMonto::where('proceso_id', $inscripcion->proceso_fase->proceso_id)->where('concepto_id', 5)->where('estado', true)->first();


                    if ($inscripcion->nues == '405' || $inscripcion->nues == '406' || $inscripcion->nues == '471' || $inscripcion->nues == '431') {
                        $monto_total = $concepto_montos->sum('monto') + $suficiencia->monto;
                    } else {
                        foreach ($concepto_montos as $m) {
                            if ($m->concepto_id === 1) {
                                $monto_total = $m->monto;
                            }
                        }
                    }

                    $recibo = new Recibo();
                    $recibo->inscripcion_id = $inscripcion->id;
                    $recibo->monto_calculado = $monto_total;
                    $recibo->monto_total = $monto_total;
                    $recibo->cajero = 'sisadmision';
                    $recibo->save();

                    $pago=BancoBcp::where('insc_id',$inscripcion->id)
                    ->where('post_id',$inscripcion->postulante_id)
                    ->where('ndoc',$postulante->user->ndoc)
                    ->where('anho',$inscripcion->proceso_fase->anho)
                    ->where('insc_codi_web',$inscripcion->codigo_web)->first();
                    
                    if($pago->flag==0){
                        $pago->mont_calc=$monto_total;
                        $pago->update();
                    }else if($pago->flag==1){
                        $pago->oper='M';
                        $pago->mont_calc=$monto_total;
                        $pago->flag=0;
                        $pago->update();
                    }else{
                        \Log::info("no se encuentra un pago para esta incripcion");
                    }


                    if ($inscripcion->nues == '405' || $inscripcion->nues == '406' || $inscripcion->nues == '471' || $inscripcion->nues == '431') {
                        $recibo_conceptos = [];
                        $concepto = array();
                        foreach ($concepto_montos as $m) {
                            $concepto['recibo_id'] = $recibo->id;
                            $concepto['created_at'] = now();
                            $concepto['concepto_monto_id'] = $m->id;
                            $concepto['monto_actual'] = $m->monto;
                            //$concepto['monto_total'] = $m->monto;
                            $recibo_conceptos[] = $concepto;
                        }
                        $concepto['recibo_id'] = $recibo->id;
                        $concepto['created_at'] = now();
                        $concepto['concepto_monto_id'] = $suficiencia->id;
                        $concepto['monto_actual'] = $suficiencia->monto;
                       // $concepto['monto_total'] = $suficiencia->monto;
                        $recibo_conceptos[] = $concepto;
                        ReciboConcepto::insert($recibo_conceptos);
                    } else {
                        $recibo_conceptos = [];
                        $concepto = array();
                        foreach ($concepto_montos as $m) {
                            if ($m->concepto_id === 1) {
                                $concepto['recibo_id'] = $recibo->id;
                                $concepto['created_at'] = now();
                                $concepto['concepto_monto_id'] = $m->id;
                                $concepto['monto_actual'] = $m->monto;
                               // $concepto['monto_total'] = $m->monto;
                            $recibo_conceptos[] = $concepto;
                            }
                        }
                        ReciboConcepto::insert($recibo_conceptos);
                    }

                }
                
                $result = ['successMessage' => 'Actualizacion realizada con éxito','error'=>false,'nuevo_colegio'=>$new_colegio];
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

                $inscripcion->recibo->recibo_conceptos()->delete(); //eliminar recibo conceptos
                $inscripcion->recibo()->delete();//elimina recibo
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

                $archivos_unlinked=Archivo::where('user_id',$user->id)->get();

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



    public function getReporteViewRegistrados(Request $request)
    {
        if(!$request->has('page')){
            
            // $modalidades_activas = ProcesoFase::with('proceso','fase')
            //     ->where('activo_insc', '=', true)
            //     ->get();
            
            // $is_supervisor = auth()->user()->operador->is_supervisor;


            return Inertia::render('Operador/Reportes/Registrados', [
                // 'modalidades_activas' => $modalidades_activas,
                // 'is_supervisor' => $is_supervisor,
            ]);
        }
        $filter=$request->filter;
        $operador = auth()->user()->operador;

        $callback_filter=function ($query) use($filter){
            $query->where(\DB::raw("UNACCENT(UPPER(CONCAT(firstname, ' ', fathername, ' ', mothername)))"), 'like', '%' . strtoupper($filter) . '%')
            ->orWhere('email', 'like', '%' . $filter . '%')
            ->orWhere('ndoc', 'like', '%' . $filter . '%');
        };
       
        $query=User::doesntHave('postulante')->doesntHave('operador')->with('docuTipo')
                    ->where($callback_filter);

        $sortby = $request->sortby;

        if ($sortby && !empty($sortby)) {                        
            $sortdirection = $request->sortdesc == "true" ? 'desc' : 'asc';
            $query = $query->orderBy($sortby, $sortdirection);
        }

        return $query->paginate($request->size);
    }

    public function getReporteViewPostulantes(Request $request)
    {
        if(!$request->has('page')){
            
            // $modalidades_activas = ProcesoFase::with('proceso','fase')
            //     ->where('activo_insc', '=', true)
            //     ->get();
            // $is_supervisor = auth()->user()->operador->is_supervisor;

            return Inertia::render('Operador/Reportes/Postulantes', [
                // 'modalidades_activas' => $modalidades_activas,
                // 'is_supervisor' => $is_supervisor,
            ]);
        }
        $filter=$request->filter;
        $operador = auth()->user()->operador;
        

        $callback_filter=function ($query) use($filter){
            $query->where(\DB::raw("UNACCENT(UPPER(CONCAT(firstname, ' ', fathername, ' ', mothername)))"), 'like', '%' . strtoupper($filter) . '%')
            ->orWhere('email', 'like', '%' . $filter . '%')
            ->orWhere('ndoc', 'like', '%' . $filter . '%');
        };

        $query=User::has('postulante')->whereHas('postulante',function ($query){
            $query->doesntHave('inscripciones');
            })->with('docuTipo')
            ->where($callback_filter);
        

        $sortby = $request->sortby;

        if ($sortby && !empty($sortby)) {                        
            $sortdirection = $request->sortdesc == "true" ? 'desc' : 'asc';
            $query = $query->orderBy($sortby, $sortdirection);
        }

        return $query->paginate($request->size);
    }
    /*public function eliminar_registrado(User $user)
    {   
        
        try {
            \DB::beginTransaction(); 
            
            $user->delete();
            
            $result = ['successMessage' => 'Se ha eliminado el registro totalmente del postulante con éxito','error'=>false];
            \DB::commit();
        } catch (\Exception $e) {
            \DB::rollBack();
            \Log::warning('eliminar_incripcion@reportecontroller, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());
            $result = ['errorMessage' => 'No se pudo realizar la eliminacion del registro','error'=>true];
            //throw $th;
        }
        return redirect()->route('operador.reportes.viewregistrados')->with($result);
    }
    public function eliminar_postulante(User $user)
    {   
        
        try {
            \DB::beginTransaction(); 
            
            $user->postulante()->delete();
            $user->delete();
            
            $result = ['successMessage' => 'Se ha eliminado el registro totalmente del postulante con éxito','error'=>false];
            \DB::commit();
        } catch (\Exception $e) {
            \DB::rollBack();
            \Log::warning('eliminar_incripcion@reportecontroller, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());
            $result = ['errorMessage' => 'No se pudo realizar la eliminacion del registro','error'=>true];
            //throw $th;
        }
        return redirect()->route('operador.reportes.viewpostulantes')->with($result);
    }

    public function search(Request $request)
    {
        $request->validate([
            'proceso_fase_id' => 'required|integer',
            'field' => 'required|string',
            'keywords' => 'required|string',
        ]);

        //\Log::info($request);

        switch ($request->field) {
            case 'ndoc':
                $searchField = 'users.ndoc';
                $exoneracion = Exoneracion::select('ed_ndoc', 'ed_monto')
                    ->whereIn('ed_tipo', ['I', 'T'])
                    ->where('ed_ndoc', $request->keywords)
                    ->first();
                break;
            case 'nombre_completo':
                    $searchField = User::raw("UPPER(CONCAT(firstname, ' ',fathername, ' ', mothername))");
                    $user = User::where(\DB::raw("UPPER(CONCAT(firstname, ' ',fathername, ' ', mothername))"), 'like', '%' . strtoupper($request->keywords) . '%')->first();
                    //\Log::info($user);
                    $exoneracion = Exoneracion::select('ed_ndoc', 'ed_monto')
                        ->whereIn('ed_tipo', ['I', 'T'])
                        ->where('ed_ndoc', $user->ndoc)
                        ->first();
                break;
            case 'email':
                $searchField = 'users.email';
                $user = User::where('email',$request->keywords)->first();
                $exoneracion = Exoneracion::select('ed_ndoc', 'ed_monto')
                    ->whereIn('ed_tipo', ['I', 'T'])
                    ->where('ed_ndoc', $user->ndoc)
                    ->first();
                break;
            case 'codigo_web':
                $searchField = 'inscripciones.codigo_web';
                $inscripcion = Inscripcion::where('codigo_web',$request->keywords)->first();
                $postulante = Postulante::where('id',$inscripcion->postulante_id)->first();
                $user = User::where('id',$postulante->user_id)->first();
                $exoneracion = Exoneracion::select('ed_ndoc', 'ed_monto')
                    ->whereIn('ed_tipo', ['I', 'T'])
                    ->where('ed_ndoc', $user->ndoc)
                    ->first();
                break;
            default:
                $searchField = 'users.ndoc';
                break;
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
                    'proceso_fases.nombre as modalidad'
                    //'postulantes.colegio_id as colegio',
                )
                ->where('inscripciones.estado','!=',3)
                ->where($searchField, 'ilike', '%' . $request->keywords . '%')
                ->orderBy('nombre')
                //->groupBy('users.id', 'users.fathername', 'users.mothername', 'users.firstname', 'users.email', 'users.docu_tipo_id', 'users.ndoc', 'users.created_at', 'inscripciones.id', 'postulantes.id', 'proceso_fases.nombre')
                ->get();
                //\Log::info($postulantes);
        }        

        return $postulantes;
    }

    public function mostrarRecibo(Inscripcion $inscripcion)
    {
        $suficiencia = false;
        $recibo = Recibo::where('inscripcion_id',$inscripcion->id)->first(); 
        $detalles_recibo = ReciboConcepto::where('recibo_id',$recibo->id)->get();        
        foreach ($detalles_recibo as $indice => $datos) {
            if($datos->concepto_monto_id != 4){
                $recibo->monto_calculado = $datos->monto_actual;
                $recibo->monto_total = $datos->monto_actual;
            } else {
                $suficiencia = true;
            }
            
        }
        return Inertia::render('Operador/Operaciones/Descuentos/MostrarRecibo', [
            'recibo' => $recibo,
            'suficiencia' => $suficiencia,
        ]);
    }

    public function agregarDescuento(Request $request)
    {
        try {
            $recibo = Recibo::where('inscripcion_id', $request->inscripcion_id)->first();
            $detalles_recibo = ReciboConcepto::where('recibo_id', $recibo->id)->get();        
            foreach ($detalles_recibo as $indice => $datos) {
                if($datos->concepto_monto_id == 4){
                    $recibo->monto_calculado = $request->monto_calculado + $datos->monto_actual;
                    $recibo->monto_total = $request->monto_total + $datos->monto_actual;
                }else{
                    $recibo->monto_calculado = $request->monto_calculado;
                    $recibo->monto_total = $request->monto_total;
                }
            }
            $recibo->nro_resolucion = $request->nro_resolucion;            
            $recibo->descuento = $request->descuento;
            $recibo->update();

            $inscripcion = Inscripcion::where('id',$request->inscripcion_id)->first();
            $postulante = Postulante::where('id',$inscripcion->postulante_id)->first();
            $pagos_no_enviados=BancoBcp::where('insc_id',$inscripcion->id)
                             ->where('post_id',$inscripcion->postulante_id)
                             ->where('ndoc',$postulante->user->ndoc)
                             ->where('anho',$inscripcion->proceso_fase->anho)
                             ->where('insc_codi_web',$inscripcion->codigo_web)
                             ->where('esta_id',1)
                             ->where('flag',0)
                             ->first();
            if($pagos_no_enviados != ''){
                $pagos_no_enviados->mont_calc = $recibo->monto_total;
                $pagos_no_enviados->nro_reso = $recibo->nro_resolucion;
                $pagos_no_enviados->dscto = $recibo->descuento;
                $pagos_no_enviados->update(); 
            }
            $pagos_enviados=BancoBcp::where('insc_id',$inscripcion->id)
                             ->where('post_id',$inscripcion->postulante_id)
                             ->where('ndoc',$postulante->user->ndoc)
                             ->where('anho',$inscripcion->proceso_fase->anho)
                             ->where('insc_codi_web',$inscripcion->codigo_web)
                             ->where('esta_id',1)
                             ->where('flag',1)
                             ->first();
            if($pagos_enviados != ''){
                $pagos_enviados->mont_calc = $recibo->monto_total;
                $pagos_enviados->nro_reso = $recibo->nro_resolucion;
                $pagos_enviados->dscto = $recibo->descuento; 
                $pagos_enviados->oper = 'M';
                $pagos_enviados->flag = '0';
                $pagos_enviados->update();
            }
            $result = ['successMessage' => 'Descuento asignado con éxito'];
        } catch (\Exception $e) {
            $result = ['errorMessage' => 'No se pudo asignar el descuento'];
            \Log::warning('ReporteController@agregarDescuento, Detalle: "' . $e->getMessage() . '" on file ' . $e->getFile() . ':' . $e->getLine());
        }   
            $suficiencia = false;
            $recibo = Recibo::where('inscripcion_id',$inscripcion->id)->first(); 
            $detalles_recibo = ReciboConcepto::where('recibo_id',$recibo->id)->get();        
            foreach ($detalles_recibo as $indice => $datos) {
                if($datos->concepto_monto_id != 4){
                    $recibo->monto_calculado = $datos->monto_actual;
                    $recibo->monto_total = $datos->monto_actual;
                }else{
                    $suficiencia = true;
                }
                
            }
            return Inertia::render('Operador/Operaciones/Descuentos/MostrarRecibo', [
                'recibo' => $recibo,
                'suficiencia' => $suficiencia,
            ])->with($result);
    }*/
    public function getReporteViewBusqueda(Request $request)
    {
        return Inertia::render('Operador/Reportes/Busqueda');
    }

    public function getReporteInscritosCeprunsa(ProcesoFase $proceso_fase) 
    {
        //return Excel::download(new UsersExport, 'users.xlsx');
        if($proceso_fase->proceso_id != 2){
            return response()->json(['message' => 'No es un proceso ceprunsa'], 404);
        }
         return (new InscritosExport($proceso_fase->id))->download('inscritos_por_aula_ceprunsa.xlsx');
    }

    public function getReporteInscritosCeprunsaGeneral(ProcesoFase $proceso_fase) 
    {
            if($proceso_fase->proceso_id != 2){
                return response()->json(['message' => 'No es un proceso ceprunsa'], 404);
            }
            return Excel::download(new CeprunsaExport($proceso_fase->id), 'aulas_'.$proceso_fase->nombre.'.xlsx');
    }

    public function getReporteAsignacionCorreos(ProcesoFase $proceso_fase) 
    {
            if($proceso_fase->proceso_id != 2){
                return response()->json(['message' => 'No es un proceso ceprunsa'], 404);
            }
            $local_datetime = Carbon::now('America/Lima');
            $local_datetime = $local_datetime->format('Y-m-d H:i:s');
            return Excel::download(new CorreosExport($proceso_fase->id), 'correos_'.$proceso_fase->nombre.'_'.$local_datetime.'.xlsx');
    }
    public function getReporteIngresantes(ProcesoFase $proceso_fase) 
    {
            $local_datetime = Carbon::now('America/Lima');
            $local_datetime = $local_datetime->format('Y-m-d H:i:s');
            return Excel::download(new IngresantesExport($proceso_fase->id), 'Ingresantes_'.$proceso_fase->nombre.'_'.$local_datetime.'.xlsx');
    }

    public function getReporteRegularizacion(ProcesoFase $proceso_fase) 
    {
            $local_datetime = Carbon::now('America/Lima');
            $local_datetime = $local_datetime->format('Y-m-d H:i:s');
            return Excel::download(new RegularizacionExport($proceso_fase->id), 'Regularizacion_'.$proceso_fase->nombre.'_'.$local_datetime.'.xlsx');
    }
}


