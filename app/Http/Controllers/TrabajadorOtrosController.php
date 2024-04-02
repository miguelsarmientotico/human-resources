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


        //////// OBSERVACIONES //////
        
        if($info_exp_docencia->count() > 0)   $exp_docencia_obs = InfoValidacion::where('id', $info_exp_docencia[0]->info_validacion_id)->select('observacion')->first(); else $exp_docencia_obs = null;
        if($info_cargo->count() > 0)   $cargo_obs = InfoValidacion::where('id', $info_cargo[0]->info_validacion_id)->select('observacion')->first(); else $cargo_obs = null;
        if($info_registro->count() > 0)   $registro_obs = InfoValidacion::where('id', $info_registro[0]->info_validacion_id)->select('observacion')->first(); else $registro_obs = null;
        if($info_reconocimiento->count() > 0)   $reconocimiento_obs = InfoValidacion::where('id', $info_reconocimiento[0]->info_validacion_id)->select('observacion')->first(); else $reconocimiento_obs = null;
        if($info_evento_social->count() > 0)   $evento_obs = InfoValidacion::where('id', $info_evento_social[0]->info_validacion_id)->select('observacion')->first(); else $evento_obs = null;
        if($info_publicacion->count() > 0)   $publicacion_obs = InfoValidacion::where('id', $info_publicacion[0]->info_validacion_id)->select('observacion')->first(); else $publicacion_obs = null;
        if($info_eventos->count() > 0)   $eve_obs = InfoValidacion::where('id', $info_eventos[0]->info_validacion_id)->select('observacion')->first(); else $eve_obs = null;
        if($info_externa->count() > 0)   $ext_obs = InfoValidacion::where('id', $info_externa[0]->info_validacion_id)->select('observacion')->first(); else $ext_obs = null;
        if($info_menbresia->count() > 0)   $men_obs = InfoValidacion::where('id', $info_menbresia[0]->info_validacion_id)->select('observacion')->first(); else $men_obs = null;
        
        // if($info_documentos->count()!=0)    $info_documentos_obs = InfoValidacion::where('id', $info_documentos[0]->info_validacion_id)->select('observacion')->first(); else $info_documentos_obs = null;
        // if($ubicaciones->count()!=0)    $ubicaciones_obs = InfoValidacion::where('id', $ubicaciones[0]->info_validacion_id)->select('observacion')->first(); else $ubicaciones_obs = null;
        // if($info_idiomas->count()!=0)    $info_idiomas_obs = InfoValidacion::where('id', $info_idiomas[0]->info_validacion_id)->select('observacion')->first(); else $info_idiomas_obs = null;
        // if($info_discapacidades->count()!=0)   $info_discapacidades_obs = InfoValidacion::where('id', $info_discapacidades[0]->info_validacion_id)->select('observacion')->first(); else $info_discapacidades_obs = null;
        // if($info_estudios->count()!=0)    $info_estudios_obs = InfoValidacion::where('id', $info_estudios[0]->info_validacion_id)->select('observacion')->first(); else $info_estudios_obs = null;
        // if($info_grado_estudios->count()!=0)    $info_grado_estudios_obs = InfoValidacion::where('id', $info_grado_estudios[0]->info_validacion_id)->select('observacion')->first(); else $info_grado_estudios_obs = null;
        // if($info_familiares->count()!=0)    $info_familiares_obs = InfoValidacion::where('id', $info_familiares[0]->info_validacion_id)->select('observacion')->first(); else $info_familiares_obs = null;
        // if($info_contacto->count()!=0)    $info_contacto_obs = InfoValidacion::where('id', $info_contacto[0]->info_validacion_id)->select('observacion')->first(); else $info_contacto_obs = null;
        // if($info_vacunas->count()!=0)    $info_vacunas_obs = InfoValidacion::where('id', $info_vacunas[0]->info_validacion_id)->select('observacion')->first(); else $info_vacunas_obs = null;
        // if($info_tics->count()!=0)    $info_tics_obs = InfoValidacion::where('id', $info_tics[0]->info_validacion_id)->select('observacion')->first(); else $info_tics_obs = null;
          ///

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
          'validacion',
          //OBSERVACIONES
          'exp_docencia_obs',
          'cargo_obs',
          'registro_obs',
          'reconocimiento_obs',
          'evento_obs',
          'publicacion_obs',
          'eve_obs',
          'ext_obs',
          'men_obs'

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

