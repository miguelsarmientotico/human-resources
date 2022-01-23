<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Alumno;
use App\Models\AlumnoEscuela;
use App\Models\Deuda;
use App\Models\Exoneracion;
use App\Models\Inhabilitado;
use App\Models\IngresanteAnterior;
use App\Models\PostulanteAntiguo;
use App\Models\ProcesoFase;
use App\Models\Postulante;


class ValidacionController extends Controller
{
    /*  $sql = "SELECT b.apn,a.nues,cond FROM acdidal=a,acdiden=b,actescu=c
                    	WHERE c.nive='Z' and a.nues=c.nues and a.cui=b.cui
                    	and (dic='E$dni' or dic='D$dni') and cond in ('A','N','I')"; */
    
    public function escuelas_por_dni(Request $request)
    {        
        $dni = $request->ndoc;
       
        $escuelas_activas = AlumnoEscuela::with('alumno:cui,dic', 'escuela:nues,nesc')
                    ->whereHas('alumno', function ($query) use($dni) {
                        $query->where('dic', 'D' . $dni)
                            ->orWhere('dic', 'E' . $dni);
                    })    
                    ->whereHas('escuela', function ($query) {
                        $query->where('nive', 'Z');                 
                    })     
                    ->whereIn('cond', ['A', 'N', 'I', 'S'])            
                    ->get();

        $extraordinario_activo = ProcesoFase::where('proceso_id',config("admision.proceso.extraordinario"))
                                ->where('activo',true)
                                ->where('activo_insc',true)
                                ->get();

        if (count($escuelas_activas) >= 2 && count($extraordinario_activo)==0) {
            return [                    
                'error' => true,
                'mensaje' => 'Ud. esta registrado en el Sistema Académico en 2 o más escuelas, comuníquese con dufa@unsa.edu.pe'
            ];           
        }
        
        return ['error' => false];
    }

    /*  $sql = "SELECT a.nues,cond FROM acdidal=a,acdiden=b,actescu=c WHERE
            	c.nive='Z' and a.nues=c.nues and a.cui=b.cui
            	and (apn=\"$postulante\") and cond in ('A','N','I','S') $AND_FNAC*/

    /* $sql = "SELECT cesc, procs, ydeuact, ydeuori,cresols FROM adposdeuda "
           	. "WHERE (apn=\"$postulante_deu\" OR apn=\"$postulante\") AND fnac='$fecha_naci' AND sex='$rdb_post_sexo'"; */
    public function escuelas_por_apn_fecha_nac(Request $request)
    {        
        $apn = $request->apellidos . ', ' . $request->nombres;
        $fecha_nac = $request->fecha_nac;
        $fen = str_replace("-", "", $fecha_nac); 
        $sexo = $request->sexo; 
            
        $escuelas_activas = AlumnoEscuela::with('alumno:cui,dic', 'escuela:nues,nesc')
                    ->whereHas('alumno', function ($query) use($apn, $fen) {
                        $query->where('apn', $apn)
                            ->where('fen', $fen);
                    })    
                    ->whereHas('escuela', function ($query) {
                        $query->where('nive', 'Z');                 
                    })     
                    ->whereIn('cond', ['A', 'N', 'I', 'S'])            
                    ->get();
        
        $extraordinario_activo = ProcesoFase::where('proceso_id',config("admision.proceso.extraordinario"))
                    ->where('activo',true)
                    ->where('activo_insc',true)
                    ->get();

        if (count($escuelas_activas) >= 2 && count($extraordinario_activo)==0) {
            return [                    
                'error' => true,
                'mensaje' => 'Ud. esta registrado en el Sistema Académico en 2 o más escuelas, comuníquese con dufa@unsa.edu.pe'
            ];           
        }

        $deuda = Deuda::select('cesc', 'procs', 'ydeuact', 'ydeuori', 'cresols', 'procs')
                        ->where('apn', $apn)
                        ->where('fnac', $fecha_nac)
                        ->where('sex', $sexo)
                        ->first();

        if ($deuda) {
            $proceso_fase = explode("_", $deuda->procs);
            $anio = $proceso_fase[0];
            $fase = $proceso_fase[1];
            if($fase == 'q'){
                $fase = 'ciclo quintos';
            }
            if($anio < 2019){
                $mensaje = nl2br("Ud. tiene una deuda de $deuda->ydeuact soles del año $anio fase $fase, comuníquese con jlazarte@unsa.edu.pe");
            } else {
                $mensaje = nl2br("Ud. tiene una deuda de $deuda->ydeuact soles del año $anio fase $fase.
                Realice el depósito en el BCP
                Para realizar el pago deberá proporcionar:
                1.        El Nombre de la Cuenta: UNSA VIRTUAL (ventanillas de Agencia) ó Código de cuenta: 2854 (AGENTES BCP).
                2.        Su código bancario (número de su DNI).
                Verifique que en la Boleta de Depósito/Voucher del Banco coincida el apellido y nombre y el monto pagado.");
            }

            return [                    
                'error' => true,
                'mensaje' => $mensaje,
            ];           
        }

        return ['error' => false];
        
    }

    /*public function exoneracion_por_dni(Request $request)
    {     
        $ndoc = $request->ndoc;

        $exoneracion = Exoneracion::select('ed_ndoc', 'ed_monto', 'ed_tipo')
            ->whereIn('ed_tipo', ['I', 'T'])
            ->where('ed_ndoc', $ndoc)
            ->first();

        if ($exoneracion) {
            return [                    
                'exo_encontrado' => true,
                'mensaje' => "Este alumno es beneficiario de exoneracion de pago"
            ];           
        }
        
        return ['exo_encontrado' => false];
    }*/

    //verificar que un postulante no postule a una carrera y especialidad actual
    /*$sql_m = "select * from acdidal=a,acdiden=b where a.nues='$sel_escuela' $act_espe and a.cui=b.cui 
                    and apn=\"$postulante\" and cond<>'P' and cond<>'O' $AND_FNAC";*/
    public function escuelas_por_codigo_especialidad(Request $request)
    {         
        $dni = $request->ndoc;
        $apn = $request->apellidos . ', ' . $request->nombres;
        $fecha_nac = $request->fecha_nac;
        $fen = str_replace("-", "", $fecha_nac);
        $nues = $request->nues;
        $espe = $request->espe;       
        
        $escuela_activa_dni = AlumnoEscuela::with('alumno:cui,dic', 'escuela:nues,nesc')
                                    ->whereHas('alumno', function ($query) use($dni) {
                                        $query->where('dic', 'D' . $dni)
                                            ->orWhere('dic', 'E' . $dni);
                                    })    
                                    ->whereHas('escuela', function ($query) {
                                        $query->where('nive', 'Z');                
                                    })     
                                    ->where('nues', $nues)
                                    ->where('espe', $espe)
                                    ->where('cond', '<>', 'P') 
                                    ->where('cond', '<>', 'O')           
                                    ->first();        
    
        $escuela_activa_apn_fnac = AlumnoEscuela::with('alumno:cui,dic', 'escuela:nues,nesc')
                                    ->whereHas('alumno', function ($query) use($apn, $fen) {
                                        $query->where('apn', $apn)
                                            ->where('fen', $fen);
                                    })    
                                    ->whereHas('escuela', function ($query) {
                                        $query->where('nive', 'Z');                
                                    })     
                                    ->where('nues', $nues)
                                    ->where('espe', $espe)
                                    ->where('cond', '<>', 'P') 
                                    ->where('cond', '<>', 'O')           
                                    ->first();

        if ($escuela_activa_dni || $escuela_activa_apn_fnac) {

            if (!$espe) {
                return [                    
                    'error' => true,
                    'mensaje' => 'Ud. ya se encuentra registrado con el programa de estudios seleccionado, comuníquese con dufa@unsa.edu.pe'
                ];    
            }
            else {
                return [                    
                    'error' => true,
                    'mensaje' => 'Ud. ya se encuentra registrado con el programa de estudios y especialidad seleccionada, comuníquese con dufa@unsa.edu.pe'
                ]; 
            }                       
        }
        
        return ['error' => false];
    }  

    //verificar ingresantes anteriores
    /*SELECT apn,cesc, (select nesc from actescu where escu=cesc and nive ='Z') nesc,aing 
        FROM  ingresantes_ant WHERE apn=\"$postulante\" AND fnac='$fnac' AND sex='$sexo' AND aing='$periodo' LIMIT 1*/
    
     /*$sql = "SELECT concat(postinh_appa,', ',postinh_apma,'/',postinh_nomb) as nombre FROM postulante_inhabilitado
                WHERE (postinh_ndoc='$dni' or  (postinh_appa=\"$appa\" and postinh_apma=\"$apma\" and postinh_nomb=\"$nomb\")) and anho_habil>'$anno'";*/
    
    public function ingresantes_por_proceso(Request $request)
    {        
        $apPaterno = $request->apPaterno;
        $apMaterno = $request->apMaterno;
        $nombres = $request->nombres;
        $ndoc = $request->ndoc;
        $apn = $request->apellidos . ', ' . $request->nombres;
        $fnac = $request->fecha_nac;
        $sexo = $request->sexo;
        $anio_ingreso = $request->anio_ingreso;    
        
        

        $ceprequintos=$this->validar_ceprequintos($ndoc);
        if($ceprequintos['error']){
            return $ceprequintos;
        }

        $ingresante_anterior = IngresanteAnterior::with('escuela')
                                ->where('apn', $apn)
                                ->where('fnac', $fnac)
                                ->where('sex', $sexo)
                                ->where('aing', $anio_ingreso)
                                ->first();

        if ($ingresante_anterior) {
            return [                    
                'error' => true,
                'mensaje' => "Ud. ya ingreso a una escuela para un proceso $anio_ingreso, comuníquese con Dirección Universitaria de Admisión - dua@unsa.edu.pe"
            ];           
        }

        $inhabilitado_apn = Inhabilitado::select('postinh_appa', 'postinh_apma', 'postinh_nomb', 'anho_habil')
                        ->where('postinh_appa', $apPaterno)
                        ->where('postinh_apma', $apMaterno)
                        ->where('postinh_nomb', $nombres)
                        ->where('anho_habil', '>', $anio_ingreso)
                        ->first();

        $inhabilitado_ndoc = Inhabilitado::select('postinh_appa', 'postinh_apma', 'postinh_nomb', 'anho_habil')
                            ->where('postinh_ndoc', $ndoc)                    
                            ->first();

        if ($inhabilitado_apn) {
            return [                    
                'error' => true,
                'mensaje' => "Ud. se encuentra inhabilitado hasta el año $inhabilitado_apn->anho_habil, comuníquese con Dirección Universitaria de Admisión - dua@unsa.edu.pe"
            ];
        }

        if($inhabilitado_ndoc) {
            return [                    
                'error' => true,
                'mensaje' => "Ud. se encuentra inhabilitado hasta el año $inhabilitado_ndoc->anho_habil, comuníquese con Dirección Universitaria de Admisión - dua@unsa.edu.pe"
            ];    
        } 
        $proceso_fase=ProcesoFase::find($request->proceso_fase_id);  
        $postulante=Postulante::find($request->postulante_id);  

        if($proceso_fase->proceso_id==config('admision.proceso.extraordinario')){
            if($proceso_fase->tipo_extraordinario_id == config('admision.tipo_extraordinario.Primeros_Puestos') ||
                $proceso_fase->tipo_extraordinario_id == config('admision.tipo_extraordinario.Bachillerato_Internacional')){
                //validar que el anho coincida 2022 egresados 2021;
                if(($proceso_fase->anho-1)!=$postulante->ano_egre){
                    return [                    
                        'error' => true,
                        'mensaje' => "Solo egresados del año ".($proceso_fase->anho-1)." pueden postular a este proceso, comuníquese con Dirección Universitaria de Admisión - dua@unsa.edu.pe"
                    ]; 
                }
            }
            // if($proceso_fase->tipo_extraordinario_id==config('admision.tipo_extraordinario.Traslados_Internos')){
            //     $ 
            //     return 
            // }
        }
        
        return ['error' => false];
    }     

    protected function validar_ceprequintos($dni)
    {
       
        $ceprequintos = PostulanteAntiguo::with('regi_inscripciones')->where('post_ndoc', $dni)
        ->whereHas('regi_inscripciones', function ($query){
            $query->where('insc_ano_proc', '2022')->where('insc_proc',4)->where('esta_id','7');
        })->first();
        
        if($ceprequintos){
            return [                    
                'error' => true,
                'mensaje' => "El postulante es ingresante del proceso Ceprequintos 2022, si tiene algun inconveniente comuniquese con dua@unsa.edu.pe"
            ]; 
        }else{
            return ['error'=>false];
        }
    }
    public function get_registros_escuelas_siac($dni)
    {        
       
        $escuelas_activas = AlumnoEscuela::with('alumno:cui,dic', 'escuela:nues,nesc')
                    ->whereHas('alumno', function ($query) use($dni) {
                        $query->where('dic', 'D' . $dni)
                            ->orWhere('dic', 'E' . $dni);
                    })    
                    ->whereHas('escuela', function ($query) {
                        $query->where('nive', 'Z');                 
                    })     
                    ->whereIn('cond', ['A', 'N', 'I', 'S'])            
                    ->get();

        return count($escuelas_activas); 
        // if (count($escuelas_activas) >= 2) {
        //     return [                    
        //         'error' => true,
        //         'mensaje' => 'Ud. esta registrado en el Sistema Académico en 2 o más escuelas, comuníquese con dufa@unsa.edu.pe'
        //     ];           
        // }else{
        //     return ['error' => false];
        // }
    }
}
