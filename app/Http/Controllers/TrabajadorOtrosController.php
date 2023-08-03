<?php
namespace App\Http\Controllers;

use App\Models\Persona;
use App\Models\InfoNumeros;
use Illuminate\Http\Request;
use App\Models\Validacion;
use App\Models\TempDocumentoIdentidad;

use App\Http\Controllers\LoginWithGoogleController;
use App\Models\TempPersona;
use App\Models\TempInfoCv;
use App\Models\InfoValidacion;
use Inertia\Inertia;

class TrabajadorOtrosController extends Controller 
{
    //
    public function index(Request $request)
    {
        
    }
    public function show(){

      
        
        // CV DATOS PERSONALES DOCENTE
        // $personal = TempInfoCv::select('temp_cv_datos_personales.*')
        // ->join('temp_cv_datos_personales', 'temp_info_cvs.temp_cv_datos_personales_id', '=', 'temp_cv_datos_personales.id')     
        // ->where('temp_info_cvs.info_validacion_id', $info_validacion->validacion_id)
        // ->first();
        
        //CV DATOS INFO EDUCACION
        // $info_educacion = TempInfoCv::select('temp_cv_estudios.*')
        // ->join('temp_cv_estudios', 'temp_cv_estudios.temp_info_cv_id', '=', 'temp_info_cvs.id')     
        // ->where('temp_info_cvs.info_validacion_id', $info_validacion->validacion_id)
        // ->orderBy('temp_cv_estudios.id', 'ASC')
        // ->get();
    $info_validacion = Persona::select('info_validaciones.*')
        ->join('validaciones', 'validaciones.persona_id', 'personas.id')
        ->join('info_validaciones', 'info_validaciones.validacion_id', 'validaciones.id')
        ->where('personas.correo_institucional', auth()->user()->email)
        ->where('tipo_validacion_id',9)->first();

    if(!$info_validacion){

      $validacion = Validacion::select('validaciones.*')
      ->join('personas','personas.id','validaciones.persona_id')
      ->where('personas.correo_institucional','=',auth()->user()->email)
      ->first();
      
        $info_validacione = new InfoValidacion;
        $info_validacione->tipo_validacion_id = 9;
        $info_validacione->validacion_id = $validacion->id;
        if($info_validacione->save()){
          \Log::info("Me guarde");
          $info_validacion = $info_validacione;
        }
    }
    $temp_info_cvs = TempInfoCv::where('info_validacion_id','=',$info_validacion->validacion_id)->first();

    $state_temp = false;
  
    if(!$temp_info_cvs){
        \Log::info("no tiene");
        $info_cv = new TempInfoCv;
        $info_cv->info_validacion_id = $info_validacion->validacion_id;
        //$info_cv->save();
        if($info_cv->save()){
          $state_temp = true;
        }
    }else{
      $state_temp = true;
    }

    if($state_temp){
        //LISTA EXPERIENCIA UNIVERSITARIA
        $info_exp_docencia = TempInfoCv::select('temp_cv_exp_docencias.*')
        ->join('temp_cv_exp_docencias', 'temp_cv_exp_docencias.temp_info_cv_id', '=', 'temp_info_cvs.id')     
        ->where('temp_info_cvs.info_validacion_id', $info_validacion->validacion_id)
        ->orderBy('temp_cv_exp_docencias.id', 'ASC')
        ->get();

        //LISTA CARGO DOCENTE
        $info_cargo = TempInfoCv::select('temp_cv_exp_cargos.*')
        ->join('temp_cv_exp_cargos', 'temp_cv_exp_cargos.temp_info_cv_id', '=', 'temp_info_cvs.id')     
        ->where('temp_info_cvs.info_validacion_id', $info_validacion->validacion_id)
        ->orderBy('temp_cv_exp_cargos.id', 'ASC')
        ->get();

         //LISTA MEMBRESIA DOCENTE
         $info_menbresia = TempInfoCv::select('temp_cv_exp_membresias.*')
         ->join('temp_cv_exp_membresias', 'temp_cv_exp_membresias.temp_info_cv_id', '=', 'temp_info_cvs.id')     
         ->where('temp_info_cvs.info_validacion_id', $info_validacion->validacion_id)
         ->orderBy('temp_cv_exp_membresias.id', 'ASC')
         ->get();

          //LISTA RECONOCIMIENTOS DOCENTE
          $info_reconocimiento = TempInfoCv::select('temp_cv_exp_reconocimientos.*')
          ->join('temp_cv_exp_reconocimientos', 'temp_cv_exp_reconocimientos.temp_info_cv_id', '=', 'temp_info_cvs.id')     
          ->where('temp_info_cvs.info_validacion_id', $info_validacion->validacion_id)
          ->orderBy('temp_cv_exp_reconocimientos.id', 'ASC')
          ->get();

         

            //LISTA ACTIVIDAD SOCIAL
           $info_evento_social = TempInfoCv::select('temp_cv_exp_evento_sociales.*')
           ->join('temp_cv_exp_evento_sociales', 'temp_cv_exp_evento_sociales.temp_info_cv_id', '=', 'temp_info_cvs.id')     
           ->where('temp_info_cvs.info_validacion_id', $info_validacion->validacion_id)
           ->orderBy('temp_cv_exp_evento_sociales.id', 'ASC')
           ->get();

            //LISTA PUBLICACION
      $info_publicacion = TempInfoCv::select('temp_cv_exp_publicaciones.*')
        ->join('temp_cv_exp_publicaciones', 'temp_cv_exp_publicaciones.temp_info_cv_id', '=', 'temp_info_cvs.id')     
        ->where('temp_info_cvs.info_validacion_id', $info_validacion->validacion_id)
        ->orderBy('temp_cv_exp_publicaciones.id', 'ASC')
        ->get();
        
      //LISTA EVENTOS PROFESIONALES
      $info_eventos = TempInfoCv::select('temp_cv_exp_evento_profesionales.*')
      ->join('temp_cv_exp_evento_profesionales', 'temp_cv_exp_evento_profesionales.temp_info_cv_id', '=', 'temp_info_cvs.id')     
      ->where('temp_info_cvs.info_validacion_id', $info_validacion->validacion_id)
      ->orderBy('temp_cv_exp_evento_profesionales.id', 'ASC')
      ->get();

        //LISTA EXPERIENCIA EXTERNA NO ACADEMICAS
      $info_externa = TempInfoCv::select('temp_cv_exp_externas.*')
        ->join('temp_cv_exp_externas', 'temp_cv_exp_externas.temp_info_cv_id', '=', 'temp_info_cvs.id')     
        ->where('temp_info_cvs.info_validacion_id', $info_validacion->validacion_id)
        ->orderBy('temp_cv_exp_externas.id', 'ASC')
        ->get();

      //LISTA ACTIVIDAD DE SERVICIO
      $info_servicio = TempInfoCv::select('temp_cv_exp_actividad_servicios.*')
      ->join('temp_cv_exp_actividad_servicios', 'temp_cv_exp_actividad_servicios.temp_info_cv_id', '=', 'temp_info_cvs.id')     
      ->where('temp_info_cvs.info_validacion_id', $info_validacion->validacion_id)
      ->orderBy('temp_cv_exp_actividad_servicios.id', 'ASC')
      ->get();

      
      //LISTA REGISTRO PROFESIONAL
      $info_registro = TempInfoCv::select('temp_cv_exp_reg_profesionales.*')
      ->join('temp_cv_exp_reg_profesionales', 'temp_cv_exp_reg_profesionales.temp_info_cv_id', '=', 'temp_info_cvs.id')     
      ->where('temp_info_cvs.info_validacion_id', $info_validacion->validacion_id)
      ->orderBy('temp_cv_exp_reg_profesionales.id', 'ASC')
      ->get();
        return Inertia::render('Trabajador/ListarTrabajadorOtros',compact('info_exp_docencia','info_cargo','info_menbresia','info_reconocimiento','info_evento_social','info_publicacion','info_eventos','info_externa','info_servicio','info_registro'));
      }
    }
    
   
    public function store(Request $request)
    {
       
    }

    public function update(Request $request, TempPersona $personal)
    {

       
    }

    public function eliminarNumero(Request $request){
  
           
    }

    public function actualizarNumero(Request $request){

    }

    public function registrarDocumento(Request $request)
    {
   
    }

    public function actualizarDocumento(Request $request, TempDocumentoIdentidad $documento_identidad)
    {
 
    }

    public function registrarDirecciones(Request $request)
    {
     
    }

    public function actualizarDireccion(Request $request, Persona $persona)
    {
   
    }

   
}

