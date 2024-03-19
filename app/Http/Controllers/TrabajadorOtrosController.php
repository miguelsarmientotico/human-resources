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
use App\Models\TempCvExpCargo;
use App\Models\TempCvExpDocencia;
use App\Models\TempCvExpEventoProfesional;
use App\Models\TempCvExpEventoSocial;
use App\Models\TempCvExpExterna;
use App\Models\TempCvExpMembresia;
use App\Models\TempCvExpPublicacion;
use App\Models\TempCvExpReconocimiento;
use App\Models\TempCvExpRegProfesional;
use Inertia\Inertia;

class TrabajadorOtrosController extends Controller 
{
    //
    public function index(Request $request)
    {
        
    }
    public function show(){

      
    $info_validacion = Persona::select('info_validaciones.*')
        ->join('validaciones', 'validaciones.persona_id', 'personas.id')
        ->join('info_validaciones', 'info_validaciones.validacion_id', 'validaciones.id')
        ->where('personas.correo_institucional', auth()->user()->email)
        ->where('validaciones.formulario_validacion_tipo_id','=',2)
        ->where('tipo_validacion_id',11)->first();

    if(!$info_validacion){

      $validacion = Validacion::select('validaciones.*')
      ->join('personas','personas.id','validaciones.persona_id')
      ->where('personas.correo_institucional','=',auth()->user()->email)
      ->where('formulario_validacion_tipo_id','=',2)
      ->first();

        for($i=0 ; $i < 9 ; $i++){
          $info_validacione = new InfoValidacion;
          $info_validacione->tipo_validacion_id =(10+($i+1));
          $info_validacione->validacion_id = $validacion->id;
          \Log::info($info_validacione);
          if($info_validacione->save()){
            $info_validacion = $info_validacione;
          }
        }
      
    }
    $state_temp = $info_validacion ? true :false;
    
    $info_validacion = Persona::select('info_validaciones.*')
    ->join('validaciones', 'validaciones.persona_id', 'personas.id')
    ->join('info_validaciones', 'info_validaciones.validacion_id', 'validaciones.id')
    ->where('validaciones.formulario_validacion_tipo_id','=',2)
    ->where('personas.correo_institucional', auth()->user()->email)->get();
    
    if($state_temp){
        //LISTA EXPERIENCIA UNIVERSITARIA
        $info_exp_docencia = TempCvExpDocencia::where('info_validacion_id',$info_validacion->where('tipo_validacion_id',11)->first()->id)->get();
        //LISTA CARGO DOCENTE
        $info_cargo = TempCvExpCargo::where('info_validacion_id',$info_validacion->where('tipo_validacion_id',12)->first()->id)->get();
        //LISTA REGISTRO PROFESIONAL
        $info_registro = TempCvExpRegProfesional::where('info_validacion_id',$info_validacion->where('tipo_validacion_id',13)->first()->id)->get();
        //LISTA RECONOCIMIENTOS DOCENTE
        $info_reconocimiento = TempCvExpReconocimiento::where('info_validacion_id',$info_validacion->where('tipo_validacion_id',14)->first()->id)->get();
        //LISTA ACTIVIDAD DE INVESTIGACION
        $info_evento_social = TempCvExpEventoSocial::where('info_validacion_id',$info_validacion->where('tipo_validacion_id',15)->first()->id)->get();
        //LISTA PUBLICACION
        $info_publicacion = TempCvExpPublicacion::where('info_validacion_id',$info_validacion->where('tipo_validacion_id',16)->first()->id)->get();
        //LISTA  MOVILIDAD ACADEMICA
        $info_eventos = TempCvExpEventoProfesional::where('info_validacion_id',$info_validacion->where('tipo_validacion_id',17)->first()->id)->get();
       //LISTA EXPERIENCIA EXTERNA NO ACADEMICAS
        $info_externa = TempCvExpExterna::where('info_validacion_id',$info_validacion->where('tipo_validacion_id',18)->first()->id)->get();
        //LISTA MEMBRESIA DOCENTE
        $info_menbresia = TempCvExpMembresia::where('info_validacion_id',$info_validacion->where('tipo_validacion_id',19)->first()->id)->get();
        $info_servicio = null;


        //////////////////////////////
          $persona_actual = Persona::where('correo_institucional', auth()->user()->email)->first();
          $validacion = Validacion::where('persona_id', $persona_actual->id)
          ->where('formulario_validacion_tipo_id', 2)->first();
        //////////////////////////////

        return Inertia::render('Trabajador/ListarTrabajadorOtros',compact(
          'info_exp_docencia',
          'info_cargo',
          'info_menbresia',
          'info_reconocimiento',
          'info_evento_social',
          'info_publicacion',
          'info_eventos',
          'info_externa',
          'info_servicio',
          'info_registro',
        /////MIKI/////////////////////
          'validacion',
        //////////////////////////////
        ));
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

