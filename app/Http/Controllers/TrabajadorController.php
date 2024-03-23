<?php

namespace App\Http\Controllers;

use App\Models\Persona;
use App\Models\InfoNumeros;
use Illuminate\Http\Request;
use App\Models\DocumentoIdentidad;
use App\Models\TempDocumentoIdentidad;
use App\Models\TempInfoDireccion;
use App\Models\TempInfoIdioma;
use App\Models\TempEstudio;
use App\Models\TempInfoVacuna;
use App\Models\TempInfoNumero;
use App\Models\TempFamiliar;
use App\Models\Institucion;
use App\Models\TempInfoMedico;
use App\Models\TempInfoDiscapacidad;
use App\Models\TipoDocumentoLegajo;
use App\Models\DocumentoLegajo;
use App\Models\TipoDocumento;
use App\Models\Archivo;
use App\Models\Grado;
use App\Models\TipoVacuna;
use App\Models\Idioma;
use App\Models\TipoDiscapacidad;
use App\Models\InfoDireccion;
use App\Models\InfoIdioma;
use App\Models\Estudio;
use App\Models\InfoVacuna;
use App\Models\Familia;
use App\Models\InfoMedica;
use App\Models\InfoDiscapacidad;
use App\Models\InfoValidacion;
use App\Http\Controllers\LoginWithGoogleController;
use App\Http\Controllers\TabDatosUbicacionController;
use App\Models\TempPersona;
use App\Models\TempInfoFamiliar;
use App\Models\ModelRoles;
use App\Models\TempInfoAnexo;
use App\Models\Validacione;
use App\Models\TipoValidacion;
use App\Models\User;
use App\Models\Rol;
use App\Models\GradoAcademico;
use App\Models\TempGradoEstudio;
use App\Models\TempInfoTics;
use App\Models\TempCvDatoPersonal;
use App\Models\HistorialDeclaracionJurada;
use App\Models\TempDocumento;
use App\Models\TipoFamilia;
use App\Models\Validacion;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;

class TrabajadorController extends Controller
{
    //
    public function index(Request $request)
    {
        \Log::info("aaaa");
        return Inertia::render('Trabajador/ListarTrabajador');
    }
    public function show(){


        
        $info_validacion = Persona::select('info_validaciones.*')
        ->join('validaciones', 'validaciones.persona_id', 'personas.id')
        ->join('info_validaciones', 'info_validaciones.validacion_id', 'validaciones.id')
        ->where('personas.correo_institucional', auth()->user()->email)->get()
        ->where('tipo_validacion_id',1)->first();
         $persona_id = Persona::where('correo_institucional', auth()->user()->email)->first();
         $pers_valid= Validacione::where('persona_id',$persona_id->id)->first();

        $finduser = Persona::where('correo_institucional',auth()->user()->email)->first();
        
        $finduser2 = user::where('email',auth()->user()->email)->first();
        
        $validacion = Validacion::where('persona_id', $finduser->id)->first();

        $info_validaciones_list = InfoValidacion::where('validacion_id', $validacion->id);
        $info_validaciones = (object) [
            "info_validacion_vacunaciones" => $info_validaciones_list->where('tipo_validacion_id', 7)->first(),
        ];

        $user_rol= ModelRoles::select("roles.name")
        ->join('roles','model_has_roles.role_id','=','roles.id')
        ->where('model_id',$finduser2->id)->get();

        foreach($user_rol as $ur){
              if($ur->name === "Superadmin" || $ur->name === "Trabajador" || $ur->name === "Escalafon"){
                $rol = 5;
              }
              if($ur->name === "Visitante"){
                $rol = 'visitante';
              }
        }

        $id_persona= InfoValidacion::join('tipo_validaciones', 'info_validaciones.tipo_validacion_id', 'tipo_validaciones.id')
        ->join('validaciones', 'info_validaciones.validacion_id', 'validaciones.id')
        ->select('tipo_validaciones.nombre', 'info_validaciones.id')
        ->where('validaciones.persona_id',  $finduser->id)
        ->get();

        $correo_personal = auth()->user()->email;

        $personal = TempPersona::select(
            'id',
            'info_validacion_id',
            'observaciones',
            'estado',
            'nombres',
            'apellido_paterno',
            'apellido_materno',
            'nacionalidad',
            'fecha_nacimiento',
            'correo_institucional',
            'correo_principal',
            'grupo_sanguineo',
            'path',
            'sexo',
            'estado_civil',
            'resumen_ejecutivo')
        ->where('temp_personas.correo_institucional', $correo_personal)
        ->orderBy('temp_personas.id', 'ASC')
        ->first();

        $info_numeros = TempInfoNumero::select('temp_info_numeros.*')
            ->where('temp_info_numeros.persona_id', $finduser->id)
            ->where('temp_info_numeros.estado_numero', true)
            ->orderBy('temp_info_numeros.id', 'ASC')
            ->get();
        
        $info_documentos = TempDocumentoIdentidad::join('tipo_documentos as td', 'td.id', 'temp_documento_identidades.tipo_documento_id')
            ->select('temp_documento_identidades.*', 'td.descripcion')
            ->where('temp_documento_identidades.persona_id', $finduser->id)
            ->orderBy('temp_documento_identidades.id', 'ASC')
            ->get();

        $doc = $info_documentos->where('tipo_documento_id', 1)->first();
        
        $documentoConDNI = $doc?$doc->numero_documento:null;

        $info_documento_identidad = TempDocumentoIdentidad::join('tipo_documentos as td', 'td.id', 'temp_documento_identidades.tipo_documento_id')
            ->select('temp_documento_identidades.*', 'td.descripcion')
            ->where('temp_documento_identidades.persona_id', $finduser->id)
            ->orderBy('temp_documento_identidades.id', 'ASC')
            ->get();
       

        // $info_tics = TempInfoTics::join('info_validacion_id', 'tv.id', 'temp_info_tics.info_validacion_id')
        //     ->select('temp_info_vacunas.*', 'tv.descripcion')
        //     ->where('temp_info_vacunas.persona_id', $finduser->id)
        //     ->orderBy('temp_info_vacunas.id', 'ASC')
        //     ->get();

        $ubicaciones = TempInfoDireccion::join('ubigeos as u', 'u.id', 'temp_info_direcciones.ubigeo_id')
            ->select('temp_info_direcciones.*', 'u.*')
            ->where('temp_info_direcciones.persona_id', $finduser->id)
            ->get();

        foreach($ubicaciones as $u)
        {
            if($u->ubigeo_info->parent_id != null){
                $u->distrito = $u->ubigeo_info->id;
                $u->provincia = $u->ubigeo_info->ubigeo_parent->id;
                $u->departamento = $u->ubigeo_info->ubigeo_parent->ubigeo_parent->id;
                $u->pais = $u->ubigeo_info->ubigeo_parent->ubigeo_parent->ubigeo_parent->description;
            } else {
                $u->pais = $u->ubigeo_info->description;
            }
        }

        $info_idiomas = TempInfoIdioma::join('idiomas as i', 'i.id', 'temp_info_idiomas.idioma_id')
            ->select('temp_info_idiomas.*', 'i.descripcion')
            ->where('temp_info_idiomas.persona_id', $finduser->id)
            ->orderBy('temp_info_idiomas.id', 'ASC')
            ->get();
        $info_tics = TempInfoTics::select('temp_info_tics.*')
            ->where('temp_info_tics.persona_id', $finduser->id)
            ->orderBy('temp_info_tics.id', 'ASC')
            ->get();
        // \Log::info("Los Tics son:".$info_tics);

        $info_estudios = TempEstudio::join('grados as g', 'g.id', 'temp_info_estudios.grado_id')
            ->join('instituciones as i', 'i.id', 'temp_info_estudios.institucion_id')
            ->select('temp_info_estudios.*', 'g.descripcion as grado', 'i.descripcion as institucion', 'i.ubigeo_id')
            ->where('temp_info_estudios.persona_id', $finduser->id)
            ->orderBy('temp_info_estudios.id', 'ASC')
            ->get();

        $institucion_ubigeos=collect([]);

        foreach($info_estudios as $i => $ie){

            $institucion_ubigeos_temp = Institucion::where('instituciones.id', $ie->institucion_id)
            ->join('temp_info_estudios as e', 'e.institucion_id', 'instituciones.id')
            ->with('ubigeo_info.ubigeo_parent.ubigeo_parent')
            ->orderBy('e.institucion_id', 'ASC')
            ->first();

            // dd($institucion_ubigeos_temp->ubigeo_info->id);
            if($institucion_ubigeos_temp->ubigeo_info == null){
                $x = (object) array( 'id'=>$institucion_ubigeos_temp->id,
                'descripcion'=>$institucion_ubigeos_temp->descripcion,
                //  'ubigeo_id'=>$institucion_ubigeos_temp->ubigeo_id,
                'distrito'=> 'N/D',
                'provincia'=> 'N/D',
                'departamento'=> 'N/D');
            }else{
                $x = (object) array( 'id'=>$institucion_ubigeos_temp->id,
                'descripcion'=>$institucion_ubigeos_temp->descripcion,
                //  'ubigeo_id'=>$institucion_ubigeos_temp->ubigeo_id,
                'distrito'=>$institucion_ubigeos_temp->ubigeo_info->id,
                'provincia'=>$institucion_ubigeos_temp->ubigeo_info->ubigeo_parent->id,
                'departamento'=>$institucion_ubigeos_temp->ubigeo_info->ubigeo_parent->ubigeo_parent->id);
            }
            $institucion_ubigeos->push($x);
        }

        //_______

        $info_grado_estudios = TempGradoEstudio::join('grados as g', 'g.id', 'temp_info_grado_estudios.grado_id')
        ->join('instituciones as i', 'i.id', 'temp_info_grado_estudios.institucion_id')
        ->select('temp_info_grado_estudios.*', 'g.descripcion as grado', 'i.descripcion as institucion', 'i.ubigeo_id')
        ->where('temp_info_grado_estudios.persona_id', $finduser->id)
        ->orderBy('temp_info_grado_estudios.id', 'ASC')
        ->get();

    $institucion_ubigeos_grados_academicos=collect([]);

    foreach($info_grado_estudios as $i => $ie){

        $institucion_ubigeos_temp = Institucion::where('instituciones.id', $ie->institucion_id)
        ->join('temp_info_grado_estudios as e', 'e.institucion_id', 'instituciones.id')
        ->with('ubigeo_info.ubigeo_parent.ubigeo_parent')
        ->orderBy('e.institucion_id', 'ASC')
        ->first();

        // dd($institucion_ubigeos_temp->ubigeo_info->id);
        if($institucion_ubigeos_temp->ubigeo_info == null){
            $x = (object) array( 'id'=>$institucion_ubigeos_temp->id,
            'descripcion'=>$institucion_ubigeos_temp->descripcion,
            //  'ubigeo_id'=>$institucion_ubigeos_temp->ubigeo_id,
            'distrito'=> 'N/D',
            'provincia'=> 'N/D',
            'departamento'=> 'N/D');
        }else{
            $x = (object) array( 'id'=>$institucion_ubigeos_temp->id,
            'descripcion'=>$institucion_ubigeos_temp->descripcion,
            //  'ubigeo_id'=>$institucion_ubigeos_temp->ubigeo_id,
            'distrito'=>$institucion_ubigeos_temp->ubigeo_info->id,
            'provincia'=>$institucion_ubigeos_temp->ubigeo_info->ubigeo_parent->id,
            'departamento'=>$institucion_ubigeos_temp->ubigeo_info->ubigeo_parent->ubigeo_parent->id);
        }
        $institucion_ubigeos_grados_academicos->push($x);
    }
        //____

        $info_vacunas = TempInfoVacuna::join('tipo_vacunas as tv', 'tv.id', 'temp_info_vacunas.tipo_vacuna_id')
            ->select('temp_info_vacunas.*', 'tv.descripcion')
            ->where('temp_info_vacunas.persona_id', $finduser->id)
            ->orderBy('temp_info_vacunas.id', 'ASC')
            ->get();



        $info_datos_medicos = TempInfoMedico::select('temp_info_medicos.*')
            ->where('temp_info_medicos.persona_id', $finduser->id)
            ->orderBy('temp_info_medicos.id', 'ASC')
            ->get();

        // $info_familiares = "";
        $info_familiares = TempInfoFamiliar::join('temp_personas as p', 'p.id', 'temp_info_familiares.familiar_persona_id')
            ->join('tipo_familiares','tipo_familiares.id','temp_info_familiares.tipo_familiar_id')
            ->select('temp_info_familiares.*', 'p.*','tipo_familiares.descripcion as label_familiar')
            
            ->where('temp_info_familiares.titular_persona_id', $finduser->id)
//          ->whereNotIn('temp_info_familiares.tipo_familiar_id', [4])
            ->where('temp_info_familiares.tipo_familiar_id', '!=', 4)
            ->orderBy('temp_info_familiares.id', 'ASC')
            ->get();
        $direccion_familiares = TempInfoDireccion::whereIn('persona_id', $info_familiares->pluck('familiar_persona_id'))->get();
        // dd($direccion_familiares->toArray());
        foreach( $direccion_familiares as $i => $df ) {
            $info_numero_dni = TempDocumentoIdentidad::where('persona_id', $df->persona_id)->first();
            if($info_numero_dni != null && $info_numero_dni->numero_documento!=null ){
                $info_familiares[$i]->numero_documento = $info_numero_dni->numero_documento;
            }

            $numero_familiares = TempInfoNumero::where('persona_id', $df->persona_id)->first();

            $info_familiares[$i]->ubigeo_id = $df->ubigeo_id;
            $info_familiares[$i]->direccion = $df->direccion;
            $info_familiares[$i]->referencia =$df->referencia;
            $info_familiares[$i]->miPais= $df->pais;

            if($numero_familiares != null){
                $info_familiares[$i]->numero_id = $numero_familiares->id;
                $info_familiares[$i]->numero = $numero_familiares->numero;
                $info_familiares[$i]->descripcion = $numero_familiares->descripcion;
                $info_familiares[$i]->estado_numero = $numero_familiares->estado_numero;
            }

            if($df->ubigeo_info->parent_id != null){
                $info_familiares[$i]->distrito = $df->ubigeo_info->id;
                $info_familiares[$i]->provincia = $df->ubigeo_info->ubigeo_parent->id;
                $info_familiares[$i]->departamento = $df->ubigeo_info->ubigeo_parent->ubigeo_parent->id;
                $info_familiares[$i]->pais = $df->ubigeo_info->ubigeo_parent->ubigeo_parent->ubigeo_parent->description;
            } else {
                $info_familiares[$i]->pais = $df->ubigeo_info->description;
            }
        }

        $info_contacto = TempInfoFamiliar::join('temp_personas as p', 'p.id', 'temp_info_familiares.familiar_persona_id')
            ->select('temp_info_familiares.*', 'p.*')
            ->where('temp_info_familiares.titular_persona_id', $finduser->id)
            ->where('temp_info_familiares.tipo_familiar_id', '=', 4)
            ->orderBy('temp_info_familiares.id', 'ASC')
            ->get();

        $direccion_contacto = TempInfoDireccion::whereIn('persona_id', $info_contacto->pluck('familiar_persona_id'))->get();
        foreach( $direccion_contacto as $i => $df ) {
            $numero_contacto = TempInfoNumero::where('persona_id', $df->persona_id)->first();

                $info_contacto[$i]->ubigeo_id = $df->ubigeo_id;
            $info_contacto[$i]->direccion = $df->direccion;
            $info_contacto[$i]->referencia =$df->referencia;
           
            if($numero_contacto != null){
                $info_contacto[$i]->numero_id = $numero_contacto->id;
                $info_contacto[$i]->numero = $numero_contacto->numero;
                $info_contacto[$i]->descripcion = $numero_contacto->descripcion;
                $info_contacto[$i]->estado_numero = $numero_contacto->estado_numero;
            }

            if($df->ubigeo_info->parent_id != null){
                $info_contacto[$i]->distrito = $df->ubigeo_info->id;
                $info_contacto[$i]->provincia = $df->ubigeo_info->ubigeo_parent->id;
                $info_contacto[$i]->departamento = $df->ubigeo_info->ubigeo_parent->ubigeo_parent->id;
                $info_contacto[$i]->pais = $df->ubigeo_info->ubigeo_parent->ubigeo_parent->ubigeo_parent->description;
            } else {
                $info_contacto[$i]->pais = $df->ubigeo_info->description;
            }
        }
        // dd($info_contacto->toArray());
        // $info_discapacidades = TempInfoDiscapacidad::join('tipo_discapacidades as td ', 'td.id', 'temp_info_discapacidades.tipo_discapacidad_id')
        //     ->select('temp_info_discapacidades.*', 'td.descripcion')
        //     ->where('temp_info_discapacidades.persona_id', $finduser->id)
        //     ->orderBy('temp_info_discapacidades.id', 'ASC')
        //     ->get();

        $info_discapacidades = TempInfoDiscapacidad::join('tipo_discapacidades as td', 'td.id', 'temp_info_discapacidades.tipo_discapacidad_id')
            ->select('temp_info_discapacidades.*', 'td.descripcion')
            ->where('temp_info_discapacidades.persona_id', $finduser->id)
            ->orderBy('temp_info_discapacidades.id', 'ASC')
            ->get();

            // $info_discapacidades = TempInfoDiscapacidad::select('temp_info_discapacidades.*')->where('temp_info_discapacidades.persona_id', $finduser->id)
            // ->orderBy('temp_info_discapacidades.id', 'ASC')
            // ->get();

        // \Log::info($personal);
        // $info_cv = Archivo::where('path','ilike','%'.$finduser->id.'/'.'curriculum vitae'.'%')
        //     ->select('archivos.*')
        //     ->first();

        $info_foto = Archivo::where('path','ilike','%'.$finduser->id.'/'.'fotografia'.'%')
            ->select('archivos.*')
            ->first();

        $info_pn = Archivo::where('path','ilike','%'.$finduser->id.'/'.'partida nacimiento'.'%')
            ->select('archivos.*')
            ->first();
        $info_cv = TempInfoAnexo::where('documento_fotografia_id',null)
        ->where('persona_id',$finduser->id)
        ->where('documento_partida_id',null)
        ->where('documento_fotografia_id',null)
        ->first();


        //CV DOCENTE VALIDACION



            // OBSERVACIONES

        if($personal != null)   $personal_obs = InfoValidacion::where('id', $personal->info_validacion_id)->select('observacion')->first(); else $personal_obs = null;
        if($info_documentos->count()!=0)    $info_documentos_obs = InfoValidacion::where('id', $info_documentos[0]->info_validacion_id)->select('observacion')->first(); else $info_documentos_obs = null;
        if($ubicaciones->count()!=0)    $ubicaciones_obs = InfoValidacion::where('id', $ubicaciones[0]->info_validacion_id)->select('observacion')->first(); else $ubicaciones_obs = null;
        if($info_idiomas->count()!=0)    $info_idiomas_obs = InfoValidacion::where('id', $info_idiomas[0]->info_validacion_id)->select('observacion')->first(); else $info_idiomas_obs = null;
        if($info_discapacidades->count()!=0)   $info_discapacidades_obs = InfoValidacion::where('id', $info_discapacidades[0]->info_validacion_id)->select('observacion')->first(); else $info_discapacidades_obs = null;
        if($info_estudios->count()!=0)    $info_estudios_obs = InfoValidacion::where('id', $info_estudios[0]->info_validacion_id)->select('observacion')->first(); else $info_estudios_obs = null;
        if($info_grado_estudios->count()!=0)    $info_grado_estudios_obs = InfoValidacion::where('id', $info_grado_estudios[0]->info_validacion_id)->select('observacion')->first(); else $info_grado_estudios_obs = null;
        if($info_familiares->count()!=0)    $info_familiares_obs = InfoValidacion::where('id', $info_familiares[0]->info_validacion_id)->select('observacion')->first(); else $info_familiares_obs = null;
        if($info_contacto->count()!=0)    $info_contacto_obs = InfoValidacion::where('id', $info_contacto[0]->info_validacion_id)->select('observacion')->first(); else $info_contacto_obs = null;
        if($info_vacunas->count()!=0)    $info_vacunas_obs = InfoValidacion::where('id', $info_vacunas[0]->info_validacion_id)->select('observacion')->first(); else $info_vacunas_obs = null;

        // $personal_obs = ($personal_obs != null) ? $personal_obs : null;
        // $info_documentos_obs = ($info_documentos_obs != null) ? $info_documentos_obs : null;
        // $ubicaciones_obs = ($ubicaciones_obs != null) ? $ubicaciones_obs : null;
        // $info_idiomas_obs = ($info_idiomas_obs != null) ? $info_idiomas_obs : null;
        // $info_estudios_obs = ($info_estudios_obs != null) ? $info_estudios_obs : null;
        // $info_grado_estudios_obs = ($info_grado_estudios_obs != null) ? $info_grado_estudios_obs : null;
        // $info_familiares_obs = ($info_familiares_obs != null) ? $info_familiares_obs : null;
        // $info_contacto_obs = ($info_contacto_obs != null) ? $info_contacto_obs : null;
        // $info_discapacidades_obs = ($info_discapacidades_obs != null) ? $info_discapacidades_obs : null;
        // $info_vacunas_obs = ($info_vacunas_obs != null) ? $info_vacunas_obs : null;

        $personal = ($personal != null) ? $personal : null;
        $info_documentos = ($info_documentos->count()!=0) ? $info_documentos : [];
        $ubicaciones = ($ubicaciones->count()!=0) ? $ubicaciones : [];
        $info_idiomas = ($info_idiomas->count()!=0) ? $info_idiomas : [];
        $info_tics = ($info_tics->count()!=0) ? $info_tics : [];
        $info_estudios = ($info_estudios->count()!=0) ? $info_estudios : [];
        $info_grado_estudios = ($info_grado_estudios->count()!=0) ? $info_grado_estudios : [];
        $info_familiares = ($info_familiares->count()!=0) ? $info_familiares : [];
        $info_contacto = ($info_contacto->count()!=0) ? $info_contacto : [];
        $info_discapacidades = ($info_discapacidades->count()!=0) ? $info_discapacidades : [];
        $info_vacunas = ($info_vacunas->count()!=0) ? $info_vacunas : [];
        $info_numeros = ($info_numeros->count()!=0) ? $info_numeros : [];
        $info_cv = ($info_cv != null) ? $info_cv : null;
        $info_foto = ($info_foto != null) ? $info_foto : null;
        $info_pn = ($info_pn != null) ? $info_pn : null;
        $institucion_ubigeos = ($institucion_ubigeos->count()!=0) ? $institucion_ubigeos : [];


        if($rol!='visitante')
            return Inertia::render('Trabajador/ListarTrabajador', compact('personal','info_documentos', 'ubicaciones', 'info_idiomas', 'info_estudios', 'info_familiares', 'info_discapacidades', 'info_vacunas', 'info_numeros', 'info_datos_medicos','rol','info_cv','info_foto','info_pn','info_contacto','institucion_ubigeos','info_grado_estudios','institucion_ubigeos_grados_academicos',
            'personal_obs',
            'info_documentos_obs',
            'ubicaciones_obs',
            'info_idiomas_obs',
            'info_discapacidades_obs',
            'info_estudios_obs',
            'info_grado_estudios_obs',
            'info_familiares_obs',
            'info_contacto_obs',
            'info_vacunas_obs',
            'info_tics',
            'info_documento_identidad',
            'documentoConDNI',
            'info_validaciones'

        ));
    }
    public function actualizarDocumentos()
    {

        $finduser = Persona::where('correo_institucional',auth()->user()->email)->first();
        $info_documentos = TempDocumentoIdentidad::join('tipo_documentos as td', 'td.id', 'temp_documento_identidades.tipo_documento_id')
        ->select('temp_documento_identidades.*', 'td.descripcion')
        ->where('temp_documento_identidades.persona_id', $finduser->id)
        ->orderBy('temp_documento_identidades.id', 'ASC')
        ->get();
        return $info_documentos;
    }
    public function actualizarIdiomas()
    {
        $finduser = Persona::where('correo_institucional',auth()->user()->email)->first();
        $info_idiomas = TempInfoIdioma::join('idiomas as i', 'i.id', 'temp_info_idiomas.idioma_id')
            ->select('temp_info_idiomas.*', 'i.descripcion')
            ->where('temp_info_idiomas.persona_id', $finduser->id)
            ->orderBy('temp_info_idiomas.id', 'ASC')
            ->get();
        return $info_idiomas;
    }

    public function actualizarDiscapacidades()
    {
        $finduser = Persona::where('correo_institucional',auth()->user()->email)->first();
        $info_discapacidades = TempInfoDiscapacidad::join('tipo_discapacidades as td', 'td.id', 'temp_info_discapacidades.tipo_discapacidad_id')
            ->select('temp_info_discapacidades.*', 'td.descripcion')
            ->where('temp_info_discapacidades.persona_id', $finduser->id)
            ->orderBy('temp_info_discapacidades.id', 'ASC')
            ->get();
        return $info_discapacidades;
    }

    public function actualizarEstudios()
    {
        $finduser = Persona::where('correo_institucional',auth()->user()->email)->first();
        $info_estudios = TempEstudio::join('grados as g', 'g.id', 'temp_info_estudios.grado_id')
        ->join('instituciones as i', 'i.id', 'temp_info_estudios.institucion_id')
        ->select('temp_info_estudios.*', 'g.descripcion as grado', 'i.descripcion as institucion')
        ->where('temp_info_estudios.persona_id', $finduser->id)
        ->orderBy('temp_info_estudios.id', 'ASC')
        ->get();
        return $info_estudios;
    }
    public function actualizarGradoEstudios()
    {
        $finduser = Persona::where('correo_institucional',auth()->user()->email)->first();
        $info_estudios = TempGradoEstudio::join('grado_academicos as g', 'g.id', 'temp_info_grado_estudios.grado_id')
        ->join('instituciones as i', 'i.id', 'temp_info_grado_estudios.institucion_id')
        ->select('temp_info_grado_estudios.*', 'g.descripcion as grado', 'i.descripcion as institucion')
        ->where('temp_info_grado_estudios.persona_id', $finduser->id)
        ->orderBy('temp_info_grado_estudios.id', 'ASC')
        ->get();
        return $info_estudios;
    }

    public function actualizarFamiliares()
    {
        $finduser = Persona::where('correo_institucional',auth()->user()->email)->first();
        $info_familiares = TempInfoFamiliar::join('temp_personas as p', 'p.id', 'temp_info_familiares.familiar_persona_id')
        ->select('temp_info_familiares.*', 'p.*')
        ->where('temp_info_familiares.titular_persona_id', $finduser->id)
        ->orderBy('temp_info_familiares.id', 'ASC')
        ->get();
        $direccion_familiares = TempInfoDireccion::whereIn('persona_id', $info_familiares->pluck('familiar_persona_id'))->get();
    // dd($direccion_familiares->toArray());
        foreach( $direccion_familiares as $i => $df ) {
            $numero_familiares = TempInfoNumero::where('persona_id', $df->persona_id)->first();

            $info_familiares[$i]->ubigeo_id = $df->ubigeo_id;
            $info_familiares[$i]->direccion = $df->direccion;
            $info_familiares[$i]->referencia =$df->referencia;

            if($numero_familiares != null){
                $info_familiares[$i]->numero_id = $numero_familiares->id;
                $info_familiares[$i]->numero = $numero_familiares->numero;
                $info_familiares[$i]->descripcion = $numero_familiares->descripcion;
                $info_familiares[$i]->estado_numero = $numero_familiares->estado_numero;
            }


            if($df->ubigeo_info->parent_id != null){
                $info_familiares[$i]->distrito = $df->ubigeo_info->id;
                $info_familiares[$i]->provincia = $df->ubigeo_info->ubigeo_parent->id;
                $info_familiares[$i]->departamento = $df->ubigeo_info->ubigeo_parent->ubigeo_parent->id;
                $info_familiares[$i]->pais = $df->ubigeo_info->ubigeo_parent->ubigeo_parent->ubigeo_parent->description;
            } else {
                $info_familiares[$i]->pais = $df->ubigeo_info->description;
            }
        }
        return $info_familiares;
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'legajoForm' => 'required',
            'numeroForm' => 'required',
        ]);
        $newData = $request->all();
        $form_legajo = json_decode($newData['legajoForm']);
        $form_numero = json_decode($newData['numeroForm']);
        // dd($form_legajo);
        // $persona_id = Persona::where('correo_institucional', auth()->user()->email)->first();
        // $pers_valid= InfoValidacion::where('persona_id',$persona_id->id)->first();
        // $finduser = User::where('email', auth()->user()->email)->first();
        // $automatizacion = new AutomatizacionController;
        // $info_validaciones = $automatizacion->AutomaticAditionValidation($finduser);

        $info_validacion = InfoValidacion::select('info_validaciones.*')
        ->join('validaciones', 'validaciones.id', '=', 'info_validaciones.validacion_id')
        ->join('personas', 'validaciones.persona_id', '=', 'personas.id')
        ->where('personas.correo_institucional', auth()->user()->email)
        ->where('info_validaciones.tipo_validacion_id', 1)
        ->first();

        // \Log::info("info validacion = ".$info_validacion);

        $person = Persona::where('correo_institucional', auth()->user()->email)->first();


        try {
            \DB::beginTransaction();

            $persona = new TempPersona;

            $persona->info_validacion_id = $info_validacion->id;
            $persona->observaciones = 'undefined';
            $persona->estado = 'ND';
            $persona->resumen_ejecutivo;
            $persona->nombres = $form_legajo->nombres;
            $persona->apellido_paterno = $form_legajo->apellido_paterno;
            $persona->apellido_materno = $form_legajo->apellido_materno;
            $persona->nacionalidad = $form_legajo->nacionalidad;
            $persona->sexo = $form_legajo->sexo;
            $persona->fecha_nacimiento = $form_legajo->fecha_nacimiento;
            $persona->correo_institucional = $form_legajo->correo_institucional;
            $persona->correo_principal = $form_legajo->correo_principal;
            $persona->estado_civil = $form_legajo->estado_civil;
            $persona->grupo_sanguineo = $form_legajo->grupo_sanguineo;
            $year = now()->year;
            $persona->path = $year.'/';
            $persona->save();

            $persona->path = $persona->path . $persona->id;
            $persona->update();

            if($form_numero[0]->id == null){
                foreach($form_numero as $data){
                    $registro_numero = new TempInfoNumero;
                    $registro_numero->info_validacion_id =  $info_validacion->id;
                    $registro_numero->observaciones = "undefined";
                    $registro_numero->estado = "ND";

                    $registro_numero->persona_id = $person->id;
                    $registro_numero->numero = $data->numero;
                    $registro_numero->descripcion = $data->descripcion;
                    $registro_numero->estado_numero = $data->estado;
                    $registro_numero->temp_persona_id = $persona->id;
                    $registro_numero->save();
                }
                //app()->call("App\Http\Controllers\\TabDatosPersonalesController@finalizar", ['info_validacion'=>$info_validacion]);
            }            
            \DB::commit();
            $msg = "Datos personales registrados exitosamente!";
            return response()->json(['status' => true, 'mensaje' => $msg, 'persona_id' => $persona->id]);

        } catch (\Exception $e) {
            \DB::rollBack();
            \Log::warning('TempPersonalController@store, Detalle: "' . $e->getMessage() . '" on file ' . $e->getFile() . ':' . $e->getLine());
            $msg = "No se pudo registrar los Datos Personales.";
            return response()->json(['status' => false, 'mensaje' => $msg, 'persona_id' => null]);
        }
    }

    public function update(Request $request, TempPersona $personal)
    {

            // $this->validate($request, [
            //     'legajoForm' => 'required',
            //     'numeroForm' => 'required',
            // ]);

            $person = Persona::where('correo_institucional', auth()->user()->email)->first();
            $validacion = Validacione::where('persona_id',$person->id)->first();
            // $validacion->estado_validacion_id=1;
            $validacion->update();

            $info_validacion = InfoValidacion::where('validacion_id',$validacion->id)
            ->where('tipo_validacion_id',1)
            ->first();
            $info_validacion->estado_id=2;
            $info_validacion->update();

        try {
            \DB::beginTransaction();
            // $personal->info_validacion_id = $info_validaciones[0]->info_validacion_id;
            // $personal->observaciones = 'undefined';
            // $personal->estado = 'ND';
            
            $personal->nombres = $request->nombres;
            $personal->apellido_paterno = $request->apellido_paterno;
            $personal->apellido_materno = $request->apellido_materno;
            $personal->nacionalidad = $request->nacionalidad;
            $personal->resumen_ejecutivo =$request->resumen_ejecutivo;
            $personal->sexo = $request->sexo;
            $personal->fecha_nacimiento = $request->fecha_nacimiento;
            $personal->correo_institucional = strtolower($request->correo_institucional);
            $personal->correo_principal = strtolower($request->correo_principal);
            $personal->estado_civil = $request->estado_civil;
            $personal->grupo_sanguineo = $request->grupo_sanguineo;
            
            // dd($personal);
            \Log::info("Se va actualizar".$personal);
            $personal->update();
            \Log::info( $personal);
           
            \DB::commit();
            $msg = "Datos Personales actualizados exitosamente!";
            return response()->json(['status' => true, 'mensaje' => $msg]);
        } catch (\Exception $e) {
            \DB::rollBack();
            \Log::warning('TempPersonalController@store, Detalle: "' . $e->getMessage() . '" on file ' . $e->getFile() . ':' . $e->getLine());
            $msg = "No se pudo actualizar los Datos Personales";
            return response()->json(['status' => false, 'mensaje' => $msg]);
        }
    }

    public function eliminarNumero(Request $request){
        $this->validate($request, [
            'numeroForm' => 'required',
        ]);
        $newData = $request->all();
        $form = json_decode($newData['numeroForm']);
        try{
            \DB::beginTransaction();
            $registro_numero = TempInfoNumero::find($form->id);
            $registro_numero->estado_numero = false;
            $registro_numero->update();
            \DB::commit();
            $msg = "Número eliminado exitosamente!";
            return response()->json(['status' => true, 'mensaje' => $msg]);
        } catch (\Exception $e) {
            \DB::rollBack();
            \Log::warning('eliminarNumeros, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());
            $msg = "No se pudo eliminar el número.";
            return response()->json(['status' => false, 'mensaje' => $msg]);
        }
    }
    public function eliminarFamiliarNuevo(Request $request){
        try{
            \DB::beginTransaction();
            $datos_familiar = TempInfoFamiliar::where('familiar_persona_id',$request->id)->first();
            $datos_familiar->delete();
            
            $documento_familliar = TempDocumentoIdentidad::where('persona_id',$request->id)->first();
            $documento_familliar->delete();

            $direccion_familiar = TempInfoDireccion::where('persona_id',$request->id)->first();
            $direccion_familiar->delete();

            $numero_familiar = TempInfoNumero::where('persona_id',$request->id)->first();
            $numero_familiar->delete();

            $familiar_persona = TempPersona::where('id',$request->id)->first();
            $familiar_persona->delete();
            \DB::commit();
            $msg = "Familiar eliminado exitosamente!";
            return response()->json(['status' => true, 'mensaje' => $msg]);
        } catch (\Exception $e) {
            \DB::rollBack();
            \Log::warning('eliminarNumeros, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());
            $msg = "No se pudo eliminar el número.";
            return response()->json(['status' => false, 'mensaje' => $msg]);
        }

    }
    public function eliminarEstudio(Request $request){
        try{
            \DB::beginTransaction();
            $datos_estudio = TempEstudio::where('id',$request->id)->first();
            $datos_estudio->delete();
            \DB::commit();
            $msg = "Estudio eliminado exitosamente!";
            return response()->json(['status' => true, 'mensaje' => $msg]);
        } catch (\Exception $e) {
            \DB::rollBack();
            \Log::warning('eliminarEstudio, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());
            $msg = "No se pudo eliminar el número.";
            return response()->json(['status' => false, 'mensaje' => $msg]);
        }

    }
    public function eliminarGradoEstudios(Request $request){
        try{
            \DB::beginTransaction();
            $datos_grado_estudio = TempGradoEstudio::where('id',$request->id)->first();
            $datos_grado_estudio->delete();
            \DB::commit();
            $msg = "Grado Estudio eliminado exitosamente!";
            return response()->json(['status' => true, 'mensaje' => $msg]);
        } catch (\Exception $e) {
            \DB::rollBack();
            \Log::warning('eliminarGradoEstudios, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());
            $msg = "No se pudo eliminar el número.";
            return response()->json(['status' => false, 'mensaje' => $msg]);
        }

    }

    

    public function actualizarNumero(Request $request){

        // \Log::info($request);
        $this->validate($request, [
            'numeroForm' => 'required',
        ]);
        $newData = $request->all();
        $form = json_decode($newData['numeroForm']);

        // $finduser = User::where('email', auth()->user()->email)->first();
        // $automatizacion = new AutomatizacionController;
        // $info_validaciones = $automatizacion->AutomaticAditionValidation($finduser);


        // VALIDACIONES
        // $person = Persona::where('correo_institucional', auth()->user()->email)->first();
        // $validacion = Validacione::where('persona_id',$person->id)->first();
        // $validacion->estado_validacion_id=1;
        // $validacion->update();

        // $info_validacion = InfoValidacion::where('validacion_id',$validacion->id)
        // ->where('tipo_validacion_id',1)
        // ->first();
        // $info_validacion->estado_id=2;
        // $info_validacion->update();

        //
        $info_validacion = InfoValidacion::select('info_validaciones.*')
        ->join('validaciones', 'validaciones.id', '=', 'info_validaciones.validacion_id')
        ->join('personas', 'validaciones.persona_id', '=', 'personas.id')
        ->where('personas.correo_institucional', auth()->user()->email)
        ->where('info_validaciones.tipo_validacion_id', 1)
        ->first();

        // $info_validacion = Persona::select('info_validaciones.*')
        // ->join('validaciones', 'validaciones.persona_id', 'personas.id')
        // ->join('info_validaciones', 'info_validaciones.validacion_id', 'validaciones.id')
        // ->where('personas.correo_institucional', auth()->user()->email)->get()
        // ->where('tipo_validacion_id',1)->first();

        $person = Persona::where('correo_institucional', auth()->user()->email)->first();
        $temp_person = TempPersona::where('correo_institucional', auth()->user()->email)->first();

        try{
            \DB::beginTransaction();
            // dd($form);
            \Log::info($form);
            foreach($form as $data){

                if($data->id != null){
                    $registro_numero = TempInfoNumero::find($data->id);

                    // \Log::info($registro_numero);
                    // $registro_numero = new InfoNumeros;
                    // $registro_numero->persona_id = $person->id;
                    $registro_numero->numero = $data->numero;
                    $registro_numero->descripcion = $data->descripcion;
                    $registro_numero->estado_numero = $data->estado;
                    $registro_numero->update();
                }
                if($data->id == null){
                    // dd($data);

                    $registro_numero = new TempInfoNumero;
                    $registro_numero->info_validacion_id =  $info_validacion->id;
                    $registro_numero->observaciones = "undefined";
                    $registro_numero->estado = "ND";
                    $registro_numero->persona_id = $person->id;
                    $registro_numero->numero = $data->numero;
                    $registro_numero->descripcion = $data->descripcion;
                    $registro_numero->estado_numero = $data->estado;
                    $registro_numero->temp_persona_id = $temp_person->id;
                    $registro_numero->save();
                }
                // dd($request->id);
                // if($form->id == null){
                // }else{
                // }
            }
            // dd($registro_numero);
            // \Log::info('Actualizado Numero');
            app()->call("App\Http\Controllers\\TabDatosPersonalesController@finalizar", ['info_validacion'=>$info_validacion]);
            \DB::commit();
            $msg = "Numeros actualizados exitosamente!";
            return response()->json(['status' => true, 'mensaje' => $msg]);
        } catch (\Exception $e) {
            \DB::rollBack();
            \Log::warning('actualizarNumeros, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());
            $msg = "No se pudo actualizar el numero.";
            return response()->json(['status' => false, 'mensaje' => $msg]);
        }
    }

    public function registrarDocumento(Request $request)
    {
        $this->validate($request, [
            'documentoForm' => 'required',
        ]);
        $newData = $request->all();
        $form = json_decode($newData['documentoForm']);

        // $finduser = User::where('email', auth()->user()->email)->first();
        // $automatizacion = new AutomatizacionController;
        // $info_validaciones = $automatizacion->AutomaticAditionValidation($finduser);

        $info_validacion = Persona::select('info_validaciones.*')
        ->join('validaciones', 'validaciones.persona_id', 'personas.id')
        ->join('info_validaciones', 'info_validaciones.validacion_id', 'validaciones.id')
        ->where('personas.correo_institucional', auth()->user()->email)->get()
        ->where('tipo_validacion_id',2)->first();

        $person = Persona::where('correo_institucional', auth()->user()->email)->first();
        $temp_person = TempPersona::where('correo_institucional', auth()->user()->email)->first();

        try {
            \DB::beginTransaction();
            $documento_legajo = null;

            if($request->hasfile('documento')){
                $this->validate($request, [
                    'documento' => 'file|mimes:pdf|max:10048',
                ]);

                $tipo_documento_legajo = TipoDocumentoLegajo::find($form->tipo_documento_legajo_id);
                $tipo_documento = TipoDocumento::find($form->tipo_documento_id);

                $file = $request->file('documento');
                $name = $this->getNombreArchivo($tipo_documento_legajo->nombre, $tipo_documento->descripcion, $form->persona_id);
                $persona = Persona::find($person->id);
                $file->move(\Storage::path($persona->path), $name);

                $archivo= new Archivo();
                $archivo->path = $persona->path .'/'. $name;
                $archivo->nombre = $name;
                $archivo->extension = $tipo_documento_legajo->extension;
                $archivo->mime = $tipo_documento_legajo->mime;
                $archivo->estado = true;
                $archivo->uploaded_at = now();
                $archivo->user_id = auth()->user()->id;
                $archivo->save();

                $documento_legajo = new DocumentoLegajo();
                $documento_legajo->archivo_id = $archivo->id;
                $documento_legajo->tipo_documento_legajo_id = $tipo_documento_legajo->id;
                $documento_legajo->save();
            }

            $documento_identidad = new TempDocumentoIdentidad;

            $documento_identidad->info_validacion_id =  $info_validacion->id;
            $documento_identidad->observaciones = "undefined";
            $documento_identidad->estado = "ND";

            $documento_identidad->tipo_documento_id = $form->tipo_documento_id;
            $documento_identidad->documento_legajo_id = $documento_legajo ? $documento_legajo->id : null;
            $documento_identidad->numero_documento = $form->numero_documento;
            $documento_identidad->persona_id = $person->id;
            $documento_identidad->fecha_vencimiento = $form->fecha_vencimiento;
            $documento_identidad->es_principal = $form->es_principal;
            $documento_identidad->servicio_militar = $form ? $form->servicio_militar : null;
            $documento_identidad->arma_militar = $form ? $form->arma_militar : null;
            $documento_identidad->clase_militar = $form ? $form->clase_militar : null;
            $documento_identidad->grado_militar = $form ? $form->grado_militar : null;
            $documento_identidad->categoria_licencia = $form ? $form->categoria_licencia : null;
            $documento_identidad->temp_persona_id = $temp_person->id;
            $documento_identidad->save();
               // Actualizacion de validaciones
            //    $person = Persona::where('correo_institucional', auth()->user()->email)->first();
            //    $validacion = Validacione::where('persona_id',$person->id)->first();
            //    $validacion->estado_validacion_id=1;
            //    $validacion->update();

            //    $info_validacion = InfoValidacion::where('validacion_id',$validacion->id)
            //    ->where('tipo_validacion_id',2)
            //    ->first();
            //    $info_validacion->estado_id=2;
            //    $info_validacion->update();
               // end
            \DB::commit();
            $msg = "Documento de identidad registrado exitosamente!";
            return response()->json(['status' => true, 'mensaje' => $msg, 'documento_id' => $documento_identidad->id]);
        } catch (\Exception $e) {
            \DB::rollBack();
            \Log::warning('registrarDocumento, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());
            $msg = "No se pudo registrar el Documento de identidad.";
            return response()->json(['status' => false, 'mensaje' => $msg, 'documento_id' => null]);
        }
    }

    public function actualizarDocumento(Request $request, TempDocumentoIdentidad $documento_identidad)
    {
        $this->validate($request, [
            'documentoForm' => 'required',
        ]);
        $newData = $request->all();
        $form = json_decode($newData['documentoForm']);

        $person = Persona::where('correo_institucional', auth()->user()->email)->first();
        $temp_person = TempPersona::where('correo_institucional', auth()->user()->email)->first();

        try {
            \DB::beginTransaction();
            $documento_legajo = null;
        if($form->actualizar_archivo){
           
            if($request->hasfile('documento')){
                $this->validate($request, [
                    'documento' => 'file|mimes:pdf|max:10048',
                ]);

                $tipo_documento_legajo = TipoDocumentoLegajo::find($form->tipo_documento_legajo_id);
                $tipo_documento = TipoDocumento::find($form->tipo_documento_id);

                $file = $request->file('documento');
                $name = $this->getNombreArchivo($tipo_documento_legajo->nombre, $tipo_documento->descripcion, $form->persona_id);
                $persona = Persona::find($form->persona_id);
                $file->move(\Storage::path($persona->path), $name);

                $documento_legajo = DocumentoLegajo::where('tipo_documento_legajo_id', $tipo_documento_legajo->id)->first();

                $archivo = new Archivo();
                $archivo->path = $persona->path .'/'. $name;
                $archivo->nombre = $name;
                $archivo->extension = $tipo_documento_legajo->extension;
                $archivo->mime = $tipo_documento_legajo->mime;
                $archivo->estado = true;
                $archivo->uploaded_at = now();
                $archivo->user_id = auth()->user()->id;
                $archivo->save();



                // if($documento_legajo){
                //     // $archivo_anterior = Archivo::find($documento_legajo->archivo_id);
                //     // $archivo_anterior->estado = false;
                //     // $archivo_anterior->update();

                //     // $documento_legajo->archivo_id = $archivo->id;
                //     // $documento_legajo->update();
                //     \Log::info("actualizado y creado");
                //     $documento_legajo = new DocumentoLegajo();
                //     $documento_legajo->archivo_id = $archivo->id;
                //     $documento_legajo->tipo_documento_legajo_id = $tipo_documento_legajo->id;
                //     $documento_legajo->save();
                //     \Log::info("creado".$documento_legajo);



                // } else {
                    $documento_legajo = new DocumentoLegajo();
                    $documento_legajo->archivo_id = $archivo->id;
                    $documento_legajo->tipo_documento_legajo_id = $tipo_documento_legajo->id;
                    $documento_legajo->save();
                //}
            }
        }   

            $documento_identidad->tipo_documento_id = $form->tipo_documento_id;
            // $documento_identidad->documento_legajo_id = $documento_legajo ? $documento_legajo->id : null;
            $documento_identidad->documento_legajo_id = $form->actualizar_archivo ? $documento_legajo->id : $form->documento_legajo_id;
            $documento_identidad->numero_documento = $form->numero_documento;
            $documento_identidad->persona_id = $person->id;
            $documento_identidad->fecha_vencimiento = $form->fecha_vencimiento;
            $documento_identidad->es_principal = $form->es_principal;
            $documento_identidad->servicio_militar = $form ? $form->servicio_militar : null;
            $documento_identidad->arma_militar = $form ? $form->arma_militar : null;
            $documento_identidad->clase_militar = $form ? $form->clase_militar : null;
            $documento_identidad->grado_militar = $form ? $form->grado_militar : null;
            $documento_identidad->categoria_licencia = $form ? $form->categoria_licencia : null;
            $documento_identidad->temp_persona_id = $temp_person->id;
              // Actualizacion de validaciones
              $person = Persona::where('correo_institucional', auth()->user()->email)->first();
              \Log::info("Las personas ".$person);
              $listaValidaciones = Validacione::where('persona_id',$person->id)->get();
              foreach($listaValidaciones as $validacion){
                // $validacion->estado_validacion_id=1;
                \Log::info("Actualizado".$validacion);
                $validacion->update();
              }
              $info_validacion = InfoValidacion::where('validacion_id',$validacion->id)
              ->where('tipo_validacion_id',2)
              ->first();
              $info_validacion->estado_id=2;
              $info_validacion->update();
              // end

            // dd($documento_identidad->toArray());
            $documento_identidad->update();

            \DB::commit();
            $msg = "Documento de identidad actualizado exitosamente!";
            return response()->json(['status' => true, 'mensaje' => $msg]);
        } catch (\Exception $e) {
            \DB::rollBack();
            \Log::warning('actualizarTempDocumento, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());
            $msg = "No se pudo actualizar el Documento de identidad.";
            return response()->json(['status' => false, 'mensaje' => $msg]);
        }
    }

    public function registrarDirecciones(Request $request)
    {
        // $finduser = User::where('email', auth()->user()->email)->first();
        // $automatizacion = new AutomatizacionController;
        // $info_validaciones = $automatizacion->AutomaticAditionValidation($finduser);

        $info_validacion = InfoValidacion::select('info_validaciones.*')
        ->join('validaciones', 'validaciones.id', '=', 'info_validaciones.validacion_id')
        ->join('personas', 'validaciones.persona_id', '=', 'personas.id')
        ->where('personas.correo_institucional', auth()->user()->email)
        ->where('info_validaciones.tipo_validacion_id', 3)
        ->first();
        $person = Persona::where('correo_institucional', auth()->user()->email)->first();
        $temp_person = TempPersona::where('correo_institucional', auth()->user()->email)->first();

        $this->validate($request, [
            "form_nacimiento.ubigeo_id" => 'required',
            "form_nacimiento.direccion" => 'max:250',
            "form_nacimiento.referencia" => 'max:250',
            "form_direccion.ubigeo_id" => 'required',
            "form_direccion.direccion" => 'required|max:250',
            "form_direccion.referencia" => 'required|max:250',
            "form_dni.ubigeo_id" => 'required',
            "form_dni.direccion" => 'required|max:250',
            "form_dni.referencia" => 'required|max:250',
        ]);

        try {
            \DB::beginTransaction();

            $info_direccion_nacimiento = new TempInfoDireccion;
            $info_direccion_nacimiento->info_validacion_id = $info_validacion->id;
            $info_direccion_nacimiento->observaciones="undefined";
            $info_direccion_nacimiento->estado = "ND";
            $info_direccion_nacimiento->ubigeo_id = $request->form_nacimiento["ubigeo_id"];
            // $info_direccion_nacimiento->direccion = $request->form_nacimiento["direccion"];
            // $info_direccion_nacimiento->referencia = $request->form_nacimiento["referencia"];
            $info_direccion_nacimiento->direccion = "ND";
            $info_direccion_nacimiento->referencia = "ND";
            $info_direccion_nacimiento->tipo = $request->form_nacimiento["tipo"];
            $info_direccion_nacimiento->persona_id = $person->id;
            $info_direccion_nacimiento->temp_persona_id = $temp_person->id;
            $info_direccion_nacimiento->save();

            $info_direccion_actual = new TempInfoDireccion;
            $info_direccion_actual->info_validacion_id = $info_validacion->id;
            $info_direccion_actual->observaciones="undefined";
            $info_direccion_actual->estado = "ND";
            $info_direccion_actual->ubigeo_id = $request->form_direccion["ubigeo_id"];
            $info_direccion_actual->direccion = $request->form_direccion["direccion"];
            $info_direccion_actual->referencia = $request->form_direccion["referencia"];
            $info_direccion_actual->tipo = $request->form_direccion["tipo"];
            $info_direccion_actual->persona_id = $person->id;
            $info_direccion_actual->temp_persona_id = $temp_person->id;
            $info_direccion_actual->save();

            $info_direccion_dni = new TempInfoDireccion;
            $info_direccion_dni->info_validacion_id = $info_validacion->id;
            $info_direccion_dni->observaciones="undefined";
            $info_direccion_dni->estado = "ND";
            $info_direccion_dni->ubigeo_id = $request->form_dni["ubigeo_id"];
            $info_direccion_dni->direccion = $request->form_dni["direccion"];
            $info_direccion_dni->referencia = $request->form_dni["referencia"];
            $info_direccion_dni->tipo = $request->form_dni["tipo"];
            $info_direccion_dni->persona_id = $person->id;
            $info_direccion_dni->temp_persona_id = $temp_person->id;
            $info_direccion_dni->save();

           // Actualizacion de validaciones
        //    $person = Persona::where('correo_institucional', auth()->user()->email)->first();
        //    $validacion = Validacione::where('persona_id',$person->id)->first();
        //    $validacion->estado_validacion_id=1;
        //    $validacion->update();

        //    $info_validacion = InfoValidacion::where('validacion_id',$validacion->id)
        //    ->where('tipo_validacion_id',3)
        //    ->first();
        //    $info_validacion->estado_id=2;
        //    $info_validacion->update();
           // end

        //    $validar = new TabDatosUbicacionController;
      
        //    $validar->finalizar($info_validacion);
            app()->call("App\Http\Controllers\\TabDatosUbicacionController@finalizar", ['info_validacion'=>$info_validacion]);
            \DB::commit();
            $msg = "Direcciones registradas exitosamente!";
            return response()->json(['status' => true, 'mensaje' => $msg, 'direcciones_id' => [$info_direccion_nacimiento->id, $info_direccion_actual->id, $info_direccion_dni->id]]);
        } catch (\Exception $e) {
            \DB::rollBack();
            \Log::warning('registrarDirecciones, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());
            $msg = "No se pudo registrar las direcciones.";
            return response()->json(['status' => false, 'mensaje' => $msg, 'direcciones_id' => [null, null, null]]);
        }
    }

    public function actualizarDireccion(Request $request, Persona $persona)
    {
        $person = Persona::where('correo_institucional', auth()->user()->email)->first();
        $temp_person = TempPersona::where('correo_institucional', auth()->user()->email)->first();
        $this->validate($request, [
            "form_nacimiento.ubigeo_id" => 'required',
            "form_nacimiento.direccion" => 'max:250',
            "form_nacimiento.referencia" => 'max:250',
            "form_direccion.ubigeo_id" => 'required',
            "form_direccion.direccion" => 'required|max:250',
            "form_direccion.referencia" => 'required|max:250',
            "form_dni.ubigeo_id" => 'required',
            "form_dni.direccion" => 'required|max:250',
            "form_dni.referencia" => 'required|max:250',
        ]);

        try {
            \DB::beginTransaction();

            $info_direccion_nacimiento = TempInfoDireccion::where('persona_id', $person->id)->where('tipo', "N")->first();
            $info_direccion_nacimiento->ubigeo_id = $request->form_nacimiento["ubigeo_id"];
            // $info_direccion_nacimiento->direccion = $request->form_nacimiento["direccion"];
            // $info_direccion_nacimiento->referencia = $request->form_nacimiento["referencia"];
            $info_direccion_nacimiento->direccion = "ND";
            $info_direccion_nacimiento->referencia = "ND";
            $info_direccion_nacimiento->tipo = $request->form_nacimiento["tipo"];
            // $info_direccion_nacimiento->persona_id = $person->id;
            // $info_direccion_nacimiento->temp_persona_id = $temp_person->id;
            $info_direccion_nacimiento->update();

            $info_direccion_actual = TempInfoDireccion::where('persona_id', $person->id)->where('tipo', "U")->first();
            $info_direccion_actual->ubigeo_id = $request->form_direccion["ubigeo_id"];
            $info_direccion_actual->direccion = $request->form_direccion["direccion"];
            $info_direccion_actual->referencia = $request->form_direccion["referencia"];
            $info_direccion_actual->tipo = $request->form_direccion["tipo"];
            // $info_direccion_actual->persona_id = $person->id;
            // $info_direccion_actual->temp_persona_id = $temp_person->id;
            $info_direccion_actual->update();

            $info_direccion_dni = TempInfoDireccion::where('persona_id', $person->id)->where('tipo', "D")->first();
            $info_direccion_dni->ubigeo_id = $request->form_dni["ubigeo_id"];
            $info_direccion_dni->direccion = $request->form_dni["direccion"];
            $info_direccion_dni->referencia = $request->form_dni["referencia"];
            $info_direccion_dni->tipo = $request->form_dni["tipo"];
            // $info_direccion_dni->persona_id = $person->id;
            // $info_direccion_dni->temp_persona_id = $temp_person->id;
            $info_direccion_dni->update();
              //Actualizacion de validaciones
              $person = Persona::where('correo_institucional', auth()->user()->email)->first();
            //   $validacion = Validacione::where('persona_id',$person->id)->first();
            //   $validacion->estado_validacion_id=1;
            //   $validacion->update();

              $listaValidaciones = Validacione::where('persona_id',$person->id)->get();
              foreach($listaValidaciones as $validacion){
                // $validacion->estado_validacion_id=1;
                \Log::info("Actualizado".$validacion);
                $validacion->update();
              }

              $info_validacion = InfoValidacion::where('validacion_id',$validacion->id)
              ->where('tipo_validacion_id',3)
              ->first();
              $info_validacion->estado_id=2;
              $info_validacion->update();
              //end
             
            \DB::commit();
            app()->call("App\Http\Controllers\\TabDatosUbicacionController@finalizar", ['info_validacion'=>$info_validacion]);
            $msg = "Direcciones actualizadas exitosamente!";
            return response()->json(['status' => true, 'mensaje' => $msg]);
        } catch (\Exception $e) {
            \DB::rollBack();
            \Log::warning('actualizarDirecciones, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());
            $msg = "No se pudo actualizar las direcciones.";
        }
    }
    public function actualizarTics(Request $request, TempInfoTics $registro_tics)
    {
        
        $this->validate($request, [
            'ticsForm' => 'required',
        ]);
        $newData = $request->all();
        $form = json_decode($newData['ticsForm']);
        \Log::info( "Actualizandoo TICS".$form->tipo_documento_legajo_id);
        $person = Persona::where('correo_institucional', auth()->user()->email)->first();
        $temp_person = TempPersona::where('correo_institucional', auth()->user()->email)->first();

        try {
            \DB::beginTransaction();
            $documento_legajo = null;
            if($form->actualizar_archivo){
                
                if($request->hasfile('documento')){
                    $this->validate($request, [
                        'documento' => 'file|mimes:pdf|max:10048',
                    ]);
                    \Log::info("listo para registrar un Archivo");
                    $tipo_documento_legajo = TipoDocumentoLegajo::find($form->tipo_documento_legajo_id);
                    // $idioma = Idioma::find($form->idioma_id);
    
                    $file = $request->file('documento');
                    $name = $this->getNombreArchivo($tipo_documento_legajo->nombre, $form->tipo_tics, $form->persona_id);
                    $persona = Persona::find($form->persona_id);
                    $file->move(\Storage::path($persona->path), $name);
    
                    $documento_legajo = DocumentoLegajo::where('tipo_documento_legajo_id', $tipo_documento_legajo->id)->first();
    
                    $archivo= new Archivo();
                    $archivo->path = $persona->path .'/'. $name;
                    $archivo->nombre = $name;
                    $archivo->extension = $tipo_documento_legajo->extension;
                    $archivo->mime = $tipo_documento_legajo->mime;
                    $archivo->estado = true;
                    $archivo->uploaded_at = now();
                    $archivo->user_id = auth()->user()->id;
                    $archivo->save();
                    // if($documento_legajo){
                    //     $archivo_anterior = Archivo::find($documento_legajo->archivo_id);
                    //     $archivo_anterior->estado = false;
                    //     $archivo_anterior->update();
    
                    //     $documento_legajo->archivo_id = $archivo->id;
                    //     $documento_legajo->update();
                    // } else {
                    $documento_legajo = new DocumentoLegajo();
                    $documento_legajo->archivo_id = $archivo->id;
                    $documento_legajo->tipo_documento_legajo_id = $tipo_documento_legajo->id;
                    $documento_legajo->save();
                    //}
                }
            }
      

            $registro_tics->observaciones="undefined";
            $registro_tics->documento_legajo_id = $form->actualizar_archivo ? $documento_legajo->id : $form->documento_legajo_id;
            $registro_tics->persona_id = $person->id;
            $registro_tics->temp_persona_id = $temp_person->id;
            $registro_tics->denominacion = "";
            $registro_tics->tipo_tics = $form->tipo_tics;
            $registro_tics->nivel_tics = $form->nivel_tics;
            $registro_tics->certificado = $form->certificado;
            $registro_tics->centro_estudio_id = $form->centro_estudio_id;
            $registro_tics->pais_estudio_id = $form->pais_estudio_id;
            $registro_tics->creditos = $form->creditos;
            $registro_tics->nro_horas = $form->nro_horas;
            $registro_tics->fecha_inicio = $form->fecha_inicio;
            $registro_tics->fecha_fin = $form->fecha_fin;
            $registro_tics->estado ="N/D";

            $registro_tics->update();
              // Actualizacion de validaciones
              $person = Persona::where('correo_institucional', auth()->user()->email)->first();
            //   $validacion = Validacione::where('persona_id',$person->id)->first();
            //   $validacion->estado_validacion_id=1;
            //   $validacion->update();
            //   $listaValidaciones = Validacione::where('persona_id',$person->id)->get();
            //   foreach($listaValidaciones as $validacion){
            //     $validacion->estado_validacion_id=1;

            //     $validacion->update();
            //   }

            //   $info_validacion = InfoValidacion::where('validacion_id',$validacion->id)
            //   ->where('tipo_validacion_id',4)
            //   ->first();
            //   $info_validacion->estado_id=2;
            //   $info_validacion->update();
              // end
            \DB::commit();
            $msg = "Tics actualizados exitosamente!";
            return response()->json(['status' => true, 'mensaje' => $msg]);
        } catch (\Exception $e) {
            \DB::rollBack();
            \Log::warning('actualizarTics, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());
            $msg = "No se pudo actualizar el Tics.";
            return response()->json(['status' => false, 'mensaje' => $msg]);
        }
    }

    public function actualizarIdioma(Request $request, TempInfoIdioma $registro_idioma)
    {
        $this->validate($request, [
            'idiomaForm' => 'required',
        ]);
        $newData = $request->all();
        $form = json_decode($newData['idiomaForm']);

        $person = Persona::where('correo_institucional', auth()->user()->email)->first();
        $temp_person = TempPersona::where('correo_institucional', auth()->user()->email)->first();

        try {
            \DB::beginTransaction();
            $documento_legajo = null;
        if($form->actualizar_archivo){
            if($request->hasfile('documento')){
                $this->validate($request, [
                    'documento' => 'file|mimes:pdf|max:10048',
                ]);

                $tipo_documento_legajo = TipoDocumentoLegajo::find($form->tipo_documento_legajo_id);
                $idioma = Idioma::find($form->idioma_id);

                $file = $request->file('documento');
                $name = $this->getNombreArchivo($tipo_documento_legajo->nombre, $idioma->descripcion, $form->persona_id);
                $persona = Persona::find($form->persona_id);
                $file->move(\Storage::path($persona->path), $name);

                $documento_legajo = DocumentoLegajo::where('tipo_documento_legajo_id', $tipo_documento_legajo->id)->first();

                $archivo= new Archivo();
                $archivo->path = $persona->path .'/'. $name;
                $archivo->nombre = $name;
                $archivo->extension = $tipo_documento_legajo->extension;
                $archivo->mime = $tipo_documento_legajo->mime;
                $archivo->estado = true;
                $archivo->uploaded_at = now();
                $archivo->user_id = auth()->user()->id;
                $archivo->save();

                // if($documento_legajo){
                //     $archivo_anterior = Archivo::find($documento_legajo->archivo_id);
                //     $archivo_anterior->estado = false;
                //     $archivo_anterior->update();

                //     $documento_legajo->archivo_id = $archivo->id;
                //     $documento_legajo->update();
                // } else {
                    $documento_legajo = new DocumentoLegajo();
                    $documento_legajo->archivo_id = $archivo->id;
                    $documento_legajo->tipo_documento_legajo_id = $tipo_documento_legajo->id;
                    $documento_legajo->save();
                //}
            }
        }
            $registro_idioma->idioma_id = $form->idioma_id;
            $registro_idioma->documento_legajo_id = $form->actualizar_archivo ? $documento_legajo->id : $form->documento_legajo_id;
            // $registro_idioma->documento_legajo_id = $documento_legajo ? $documento_legajo->id : null;
            $registro_idioma->es_principal = $form->es_principal;
            $registro_idioma->nivel_conversacion = $form->nivel_conversacion;
            $registro_idioma->nivel_escritura = $form->nivel_escritura;
            $registro_idioma->persona_id = $person->id;
            $registro_idioma->temp_persona_id = $temp_person->id;

            $registro_idioma->update();
              // Actualizacion de validaciones
              $person = Persona::where('correo_institucional', auth()->user()->email)->first();
            //   $validacion = Validacione::where('persona_id',$person->id)->first();
            //   $validacion->estado_validacion_id=1;
            //   $validacion->update();
              $listaValidaciones = Validacione::where('persona_id',$person->id)->get();
              foreach($listaValidaciones as $validacion){
                // $validacion->estado_validacion_id=1;

                $validacion->update();
              }

              $info_validacion = InfoValidacion::where('validacion_id',$validacion->id)
              ->where('tipo_validacion_id',4)
              ->first();
              $info_validacion->estado_id=2;
              $info_validacion->update();
              // end
            \DB::commit();
            $msg = "Idiomas actualizados exitosamente!";
            return response()->json(['status' => true, 'mensaje' => $msg]);
        } catch (\Exception $e) {
            \DB::rollBack();
            \Log::warning('actualizarTempIdioma, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());
            $msg = "No se pudo actualizar el Idioma.";
            return response()->json(['status' => false, 'mensaje' => $msg]);
        }
    }

    public function registrarDiscapacidad(Request $request)
    {
        \Log::info("Listo Ingrese gg");
        $this->validate($request, [
            'discapacidadForm' => 'required',
        ]);
        $newData = $request->all();
        $form = json_decode($newData['discapacidadForm']);

        $info_validacion = Persona::select('info_validaciones.*')
        ->join('validaciones', 'validaciones.persona_id', 'personas.id')
        ->join('info_validaciones', 'info_validaciones.validacion_id', 'validaciones.id')
        ->where('personas.correo_institucional', auth()->user()->email)->get()
        ->where('tipo_validacion_id',4)->first();
        // $finduser = User::where('email', auth()->user()->email)->first();
        // $automatizacion = new AutomatizacionController;
        // $info_validaciones = $automatizacion->AutomaticAditionValidation($finduser);
        $person = Persona::where('correo_institucional', auth()->user()->email)->first();
        $temp_person = TempPersona::where('correo_institucional', auth()->user()->email)->first();

        try {
            \DB::beginTransaction();
            $documento_legajo = null;

            if($request->hasfile('documento')){
                // $this->validate($request, [
                //     'documento' => 'file|mimes:pdf|max:10048',
                // ]);

                $tipo_documento_legajo = TipoDocumentoLegajo::find($form->tipo_documento_legajo_id);
                $discapacidad = TipoDiscapacidad::find($form->tipo_discapacidad_id);

                $file = $request->file('documento');
                $name = $this->getNombreArchivo($tipo_documento_legajo->nombre, $discapacidad->descripcion, $form->persona_id);
                $persona = Persona::find($temp_person->id);
                $file->move(\Storage::path($persona->path), $name);

                $archivo= new Archivo();
                $archivo->path = $persona->path .'/'. $name;
                $archivo->nombre = $name;
                $archivo->extension = $tipo_documento_legajo->extension;
                $archivo->mime = $tipo_documento_legajo->mime;
                $archivo->estado = true;
                $archivo->uploaded_at = now();
                $archivo->user_id = auth()->user()->id;
                $archivo->save();

                $documento_legajo = new DocumentoLegajo();
                $documento_legajo->archivo_id = $archivo->id;
                $documento_legajo->tipo_documento_legajo_id = $tipo_documento_legajo->id;
                $documento_legajo->save();
            }

            $registro_discapacidad = new TempInfoDiscapacidad;

            $registro_discapacidad->info_validacion_id = $info_validacion->id;
            $registro_discapacidad->observaciones="undefined";
            $registro_discapacidad->estado = "ND";

            $registro_discapacidad->tipo_discapacidad_id = $form->tipo_discapacidad_id;
            $registro_discapacidad->documento_legajo_id = $documento_legajo ? $documento_legajo->id : null;
            $registro_discapacidad->persona_id = $person->id;
            $registro_discapacidad->temp_persona_id = $temp_person->id;
            $registro_discapacidad->save();
             // Actualizacion de validaciones
            //  $person = Persona::where('correo_institucional', auth()->user()->email)->first();
            // //  $validacion = Validacione::where('persona_id',$person->id)->first();
            // //  $validacion->estado_validacion_id=1;
            // //  $validacion->update();

             $listaValidaciones = Validacione::where('persona_id',$person->id)->get();
             foreach($listaValidaciones as $validacion){
            //    $validacion->estado_validacion_id=1;
               \Log::info("Actualizado".$validacion);
               $validacion->update();
             }

             $info_validacion = InfoValidacion::where('validacion_id',$validacion->id)
             ->where('tipo_validacion_id',4)
             ->first();
             $info_validacion->estado_id=2;
             $info_validacion->update();
             // end

            \DB::commit();
            $msg = "Discapacidad registrada exitosamente!";
            return response()->json(['status' => true, 'mensaje' => $msg, 'discapacidad_id' => $registro_discapacidad->id]);
        } catch (\Exception $e) {
            \DB::rollBack();
            \Log::warning('registrarDiscapacidad, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());
            $msg = "No se pudo registrar la discapacidad.";
            return response()->json(['status' => false, 'mensaje' => $msg, 'discapacidad_id' => null]);
        }
    }

    public function actualizarDiscapacidad(Request $request, TempInfoDiscapacidad $registro_discapacidad)
    {
        $this->validate($request, [
            'discapacidadForm' => 'required',
        ]);
        $newData = $request->all();
        $form = json_decode($newData['discapacidadForm']);

        $person = Persona::where('correo_institucional', auth()->user()->email)->first();
        $temp_person = TempPersona::where('correo_institucional', auth()->user()->email)->first();
        try {
            \DB::beginTransaction();
            $documento_legajo = null;
            if($form->actualizar_archivo){
                if($request->hasfile('documento')){
                    // $this->validate($request, [
                    //     'documento' => 'file|mimes:pdf|max:10048',
                    // ]);

                    $tipo_documento_legajo = TipoDocumentoLegajo::find($form->tipo_documento_legajo_id);
                    $discapacidad = TipoDiscapacidad::find($form->tipo_discapacidad_id);

                    $file = $request->file('documento');
                    $name = $this->getNombreArchivo($tipo_documento_legajo->nombre, $discapacidad->descripcion, $form->persona_id);
                    $persona = Persona::find($form->persona_id);
                    $file->move(\Storage::path($persona->path), $name);

                    $documento_legajo = DocumentoLegajo::where('tipo_documento_legajo_id', $tipo_documento_legajo->id)->first();

                    $archivo= new Archivo();
                    $archivo->path = $persona->path .'/'. $name;
                    $archivo->nombre = $name;
                    $archivo->extension = $tipo_documento_legajo->extension;
                    $archivo->mime = $tipo_documento_legajo->mime;
                    $archivo->estado = true;
                    $archivo->uploaded_at = now();
                    $archivo->user_id = auth()->user()->id;
                    $archivo->save();

                    // if($documento_legajo){
                    //     $archivo_anterior = Archivo::find($documento_legajo->archivo_id);
                    //     $archivo_anterior->estado = false;
                    //     $archivo_anterior->update();

                    //     $documento_legajo->archivo_id = $archivo->id;
                    //     $documento_legajo->update();
                    // } else {
                        $documento_legajo = new DocumentoLegajo();
                        $documento_legajo->archivo_id = $archivo->id;
                        $documento_legajo->tipo_documento_legajo_id = $tipo_documento_legajo->id;
                        $documento_legajo->save();
                    // }
                }
            }
            $registro_discapacidad->tipo_discapacidad_id = $form->tipo_discapacidad_id;
            //$registro_discapacidad->documento_legajo_id = $documento_legajo ? $documento_legajo->id : null;
            $registro_discapacidad->documento_legajo_id = $form->actualizar_archivo ? $documento_legajo->id : $form->documento_legajo_id;
            $registro_discapacidad->persona_id = $person->id;
            $registro_discapacidad->temp_persona_id = $temp_person->id;
            $registro_discapacidad->update();
              // Actualizacion de validaciones
              $person = Persona::where('correo_institucional', auth()->user()->email)->first();
            //   $validacion = Validacione::where('persona_id',$person->id)->first();
            //   $validacion->estado_validacion_id=1;
            //   $validacion->update();

              $listaValidaciones = Validacione::where('persona_id',$person->id)->get();
              foreach($listaValidaciones as $validacion){
                // $validacion->estado_validacion_id=1;
                \Log::info("Actualizado".$validacion);
                $validacion->update();
              }

              $info_validacion = InfoValidacion::where('validacion_id',$validacion->id)
              ->where('tipo_validacion_id',4)
              ->first();
              $info_validacion->estado_id=2;
              $info_validacion->update();
              // end

            \DB::commit();
            $msg = "Discapacidades actualizadas exitosamente!";
            return response()->json(['status' => true, 'mensaje' => $msg]);
        } catch (\Exception $e) {
            \DB::rollBack();
            \Log::warning('actualizarTempDiscapacidad, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());
            $msg = "No se pudo actualizar la Discapacidad.";
            return response()->json(['status' => false, 'mensaje' => $msg]);
        }
    }

    public function registrarVacunas(Request $request)
    {
        $this->validate($request, [
            'vacunaForm' => 'required',
        ]);
        $newData = $request->all();
        $form = json_decode($newData['vacunaForm']);

        // $finduser = User::where('email', auth()->user()->email)->first();
        // $automatizacion = new AutomatizacionController;
        // $info_validaciones = $automatizacion->AutomaticAditionValidation($finduser);
        $info_validacion = Persona::select('info_validaciones.*')
        ->join('validaciones', 'validaciones.persona_id', 'personas.id')
        ->join('info_validaciones', 'info_validaciones.validacion_id', 'validaciones.id')
        ->where('personas.correo_institucional', auth()->user()->email)->get()
        ->where('tipo_validacion_id',7)->first();
         \Log::info("validaciones".$info_validacion);
        $person = Persona::where('correo_institucional', auth()->user()->email)->first();
        $temp_person = TempPersona::where('correo_institucional', auth()->user()->email)->first();

        try{
            \DB::beginTransaction();
            $documento_legajo = null;

            if($request->hasFile('documento')){
                $this->validate($request, [
                    'documento' => 'file|mimes:pdf|max:10048',
                ]);

                $tipo_documento_legajo = TipoDocumentoLegajo::find($form[0]->tipo_documento_legajo_id);
                $vacuna = TipoVacuna::find($form[0]->tipo_vacuna_id);

                $file = $request->file('documento');
                $name = $this->getNombreArchivo($tipo_documento_legajo->nombre, $vacuna->descripcion, $form[0]->persona_id);
                $persona = Persona::find($form[0]->persona_id);
                $file->move(\Storage::path($persona->path), $name);

                $archivo= new Archivo();
                $archivo->path = $persona->path .'/'. $name;
                $archivo->nombre = $name;
                $archivo->extension = $tipo_documento_legajo->extension;
                $archivo->mime = $tipo_documento_legajo->mime;
                $archivo->estado = true;
                $archivo->uploaded_at = now();
                $archivo->user_id = auth()->user()->id;
                $archivo->save();

                $documento_legajo = new DocumentoLegajo();
                $documento_legajo->archivo_id = $archivo->id;
                $documento_legajo->tipo_documento_legajo_id = $tipo_documento_legajo->id;
                $documento_legajo->save();
            }
            // dd($info_validacion->id);
            foreach($form as $data){
                // dd($form);
                $infoVacuna = new TempInfoVacuna();

                $infoVacuna->info_validacion_id = $info_validacion->id;
                $infoVacuna->observaciones="undefined";
                $infoVacuna->estado = "ND";

                $infoVacuna->tipo_vacuna_id = $data->tipo_vacuna_id;
                $infoVacuna->persona_id = $person->id;
                $infoVacuna->fecha_vacuna = $data->fecha_vacuna;
                $infoVacuna->numero_dosis = $data->numero_dosis;
                $infoVacuna->fabricante_lote = $data->fabricante_lote;
                $infoVacuna->lugar_direccion = $data->lugar_direccion;
                $infoVacuna->documento_legajo_id = $documento_legajo ? $documento_legajo->id : null;
                $infoVacuna->temp_persona_id = $temp_person->id;
                $infoVacuna->save();
            }
               // Actualizacion de validaciones
            //    $person = Persona::where('correo_institucional', auth()->user()->email)->first();
            //    $validacion = Validacione::where('persona_id',$person->id)->first();
            //    $validacion->estado_validacion_id=1;
            //    $validacion->update();

            //    $info_validacion = InfoValidacion::where('validacion_id',$validacion->id)
            //    ->where('tipo_validacion_id',7)
            //    ->first();
            //    $info_validacion->estado_id=2;
            //    $info_validacion->update();
               // end
            \DB::commit();
            $msg = "Registro de vacunación exitosa!";
            return response()->json(['status' => true, 'mensaje' => $msg]);
        } catch (\Exception $e) {
            \DB::rollBack();
            \Log::warning('registrarVacuna, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());
            $msg = "No se pudo registrar la vacuna.";
            return response()->json(['status' => false, 'mensaje' => $msg]);
        }
    }

    public function actualizarVacuna(Request $request){
        $this->validate($request, [
            "vacunaForm" => 'required'
        ]);
        $newData = $request->all();
        $form = json_decode($newData['vacunaForm']);
        $info_validacion = Persona::select('info_validaciones.*')
        ->join('validaciones', 'validaciones.persona_id', 'personas.id')
        ->join('info_validaciones', 'info_validaciones.validacion_id', 'validaciones.id')
        ->where('personas.correo_institucional', auth()->user()->email)->get()
        ->where('tipo_validacion_id',7)->first();

        // $finduser = User::where('email', auth()->user()->email)->first();
        // $automatizacion = new AutomatizacionController;
        // $info_validaciones = $automatizacion->AutomaticAditionValidation($finduser);

        $person = Persona::where('correo_institucional', auth()->user()->email)->first();
        $temp_person = TempPersona::where('correo_institucional', auth()->user()->email)->first();


        try {
            \DB::beginTransaction();
            $documento_legajo = null;

            if($request->hasfile('documento')){
                $this->validate($request, [
                    'documento' => 'file|mimes:pdf|max:10048'
                ]);
                // dd($form[0]);
                $tipo_documento_legajo = TipoDocumentoLegajo::find($form[0]->tipo_documento_legajo_id);
                $vacuna = TipoVacuna::find($form[0]->tipo_vacuna_id);

                $file = $request->file('documento');
                $name = $this->getNombreArchivo($tipo_documento_legajo->nombre, $vacuna->descripcion, $form[0]->persona_id);
                $persona = Persona::find($form[0]->persona_id);
                $file->move(\Storage::path($persona->path), $name);

                $documento_legajo = DocumentoLegajo::where('tipo_documento_legajo_id', $tipo_documento_legajo->id)->first();
                //dd($documento_legajo->toArray());

                $archivo= new Archivo();
                $archivo->path = $persona->path .'/'. $name;
                $archivo->nombre = $name;
                $archivo->extension = $tipo_documento_legajo->extension;
                $archivo->mime = $tipo_documento_legajo->mime;
                $archivo->estado = true;
                $archivo->uploaded_at = now();
                $archivo->user_id = auth()->user()->id;
                $archivo->save();

                if($documento_legajo){
                    // $archivo_anterior = Archivo::find($documento_legajo->archivo_id);
                    // $archivo_anterior->estado = false;
                    // $archivo_anterior->update();

                    // $documento_legajo->archivo_id = $archivo->id;
                    // $documento_legajo->update();
                    $documento_legajo = new DocumentoLegajo();
                    $documento_legajo->archivo_id = $archivo->id;
                    $documento_legajo->tipo_documento_legajo_id = $tipo_documento_legajo->id;
                    $documento_legajo->save();
                } else {
                    $documento_legajo = new DocumentoLegajo();
                    $documento_legajo->archivo_id = $archivo->id;
                    $documento_legajo->tipo_documento_legajo_id = $tipo_documento_legajo->id;
                    $documento_legajo->save();
                }
            }

            foreach($form as $data){
                if($data->id != null){
                    $infoVacuna = TempInfoVacuna::find($data->id);
                    $infoVacuna->tipo_vacuna_id = $data->tipo_vacuna_id;
                    $infoVacuna->persona_id = $person->id;
                    $infoVacuna->fecha_vacuna = $data->fecha_vacuna;
                    $infoVacuna->numero_dosis = $data->numero_dosis;
                    $infoVacuna->fabricante_lote = $data->fabricante_lote;
                    $infoVacuna->lugar_direccion = $data->lugar_direccion;
                    $infoVacuna->documento_legajo_id = $documento_legajo ? $documento_legajo->id : null;
                    $infoVacuna->update();
                }
                if($data->id == null){
                    $infoVacuna = new TempInfoVacuna;
                    $infoVacuna->info_validacion_id =  $info_validacion->id;
                    $infoVacuna->observaciones = "undefined";
                    $infoVacuna->estado = "ND";

                    $infoVacuna->tipo_vacuna_id = $data->tipo_vacuna_id;
                    $infoVacuna->persona_id = $person->id;
                    $infoVacuna->fecha_vacuna = $data->fecha_vacuna;
                    $infoVacuna->numero_dosis = $data->numero_dosis;
                    $infoVacuna->fabricante_lote = $data->fabricante_lote;
                    $infoVacuna->lugar_direccion = $data->lugar_direccion;
                    $infoVacuna->documento_legajo_id = $documento_legajo ? $documento_legajo->id : null;
                    $infoVacuna->temp_persona_id = $temp_person->id;
                    $infoVacuna->save();
                }
            }
              // Actualizacion de validaciones
              $person = Persona::where('correo_institucional', auth()->user()->email)->first();
            //   $validacion = Validacione::where('persona_id',$person->id)->first();
            //   $validacion->estado_validacion_id=1;
            //   $validacion->update();
              $listaValidaciones = Validacione::where('persona_id',$person->id)->get();
              foreach($listaValidaciones as $validacion){
                // $validacion->estado_validacion_id=1;
                \Log::info("Actualizado".$validacion);
                $validacion->update();
              }

              $info_validacion = InfoValidacion::where('validacion_id',$validacion->id)
              ->where('tipo_validacion_id',7)
              ->first();
              $info_validacion->estado_id=2;
              $info_validacion->update();
              // end
            \DB::commit();
            $msg = "Vacunas actualizadas exitosamente!";
            return response()->json(['status' => true, 'mensaje' => $msg]);
        } catch (\Exception $e) {
            \DB::rollBack();
            \Log::warning('actualizarTempVacunas, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());
            $msg = "No se pudo actualizar la vacuna.";
            return response()->json(['status' => false, 'mensaje' => $msg]);
        }
    }

    public function registrarTics(Request $request)
    {
        \Log::Info("Ingrese a TICs");
        $this->validate($request, [
            'ticsForm' => 'required',
        ]);
        $newData = $request->all();
        $form = json_decode($newData['ticsForm']);


        $info_validacion = Persona::select('info_validaciones.*')
        ->join('validaciones', 'validaciones.persona_id', 'personas.id')
        ->join('info_validaciones', 'info_validaciones.validacion_id', 'validaciones.id')
        ->where('personas.correo_institucional', auth()->user()->email)
        ->where('validaciones.formulario_validacion_tipo_id','=',1)
        ->where('tipo_validacion_id',20)->first();
        

        $person = Persona::where('correo_institucional', auth()->user()->email)->first();
        $temp_person = TempPersona::where('correo_institucional', auth()->user()->email)->first();


        try {
            \DB::beginTransaction();
            $documento_legajo = null;

            if($request->hasfile('documento')){
                $this->validate($request, [
                    'documento' => 'file|mimes:pdf|max:10048',
                ]);

                $tipo_documento_legajo = TipoDocumentoLegajo::find($form->tipo_documento_legajo_id);
                // $idioma = TempInfoTics::find($form->tipo_tics);

                $file = $request->file('documento');
                $name = $this->getNombreArchivo($tipo_documento_legajo->nombre, $form->tipo_tics, $form->persona_id);
                $persona = Persona::find($temp_person->id);
                $file->move(\Storage::path($persona->path), $name);

                $archivo= new Archivo();
                $archivo->path = $persona->path .'/'. $name;
                $archivo->nombre = $name;
                $archivo->extension = $tipo_documento_legajo->extension;
                $archivo->mime = $tipo_documento_legajo->mime;
                $archivo->estado = true;
                $archivo->uploaded_at = now();
                $archivo->user_id = auth()->user()->id;
                $archivo->save();

                $documento_legajo = new DocumentoLegajo();
                $documento_legajo->archivo_id = $archivo->id;
                $documento_legajo->tipo_documento_legajo_id = $tipo_documento_legajo->id;
                $documento_legajo->save();
            }

            $registro_tics = new TempInfoTics();
            $registro_tics->observaciones="undefined";
            $registro_tics->info_validacion_id = $info_validacion->id;
            $registro_tics->documento_legajo_id = $documento_legajo ? $documento_legajo->id : null;
            $registro_tics->persona_id = $person->id;
            $registro_tics->temp_persona_id = $temp_person->id;
            $registro_tics->denominacion = "";
            $registro_tics->tipo_tics = $form->tipo_tics;
            $registro_tics->nivel_tics = $form->nivel_tics;
            $registro_tics->certificado = $form->certificado;
            $registro_tics->centro_estudio_id = $form->centro_estudio_id;
            $registro_tics->pais_estudio_id = $form->pais_estudio_id;
            $registro_tics->creditos = $form->creditos;
            $registro_tics->nro_horas = $form->nro_horas;
            $registro_tics->fecha_inicio = $form->fecha_inicio;
            $registro_tics->fecha_fin = $form->fecha_fin;
            $registro_tics->estado ="N/D";
            $registro_tics->save();
               // Actualizacion de validaciones
            //    $person = Persona::where('correo_institucional', auth()->user()->email)->first();
            //    $validacion = Validacione::where('persona_id',$person->id)->first();
            //    $validacion->estado_validacion_id=1;
            //    $validacion->update();

            //    $info_validacion = InfoValidacion::where('validacion_id',$validacion->id)
            //    ->where('tipo_validacion_id',4)
            //    ->first();
            //    $info_validacion->estado_id=2;
            //    $info_validacion->update();
               // end

            \DB::commit();
            $msg = "Tics registrado exitosamente!";
            return response()->json(['status' => true, 'mensaje' => $msg, 'tipo_tics' => $registro_tics->id]);
        } catch (\Exception $e) {
            \DB::rollBack();
            \Log::warning('registrarTics, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());
            $msg = "No se pudo registrar el Tics.";
            return response()->json(['status' => false, 'mensaje' => $msg, 'tipo_tics' => null]);
        }
    }
    

    public function registrarIdioma(Request $request)
    {
        $this->validate($request, [
            'idiomaForm' => 'required',
        ]);
        $newData = $request->all();
        $form = json_decode($newData['idiomaForm']);

        $info_validacion = Persona::select('info_validaciones.*')
        ->join('validaciones', 'validaciones.persona_id', 'personas.id')
        ->join('info_validaciones', 'info_validaciones.validacion_id', 'validaciones.id')
        ->where('personas.correo_institucional', auth()->user()->email)->get()
        ->where('tipo_validacion_id',4)->first();

        $person = Persona::where('correo_institucional', auth()->user()->email)->first();
        $temp_person = TempPersona::where('correo_institucional', auth()->user()->email)->first();


        try {
            \DB::beginTransaction();
            $documento_legajo = null;

            if($request->hasfile('documento')){
                $this->validate($request, [
                    'documento' => 'file|mimes:pdf|max:10048',
                ]);

                $tipo_documento_legajo = TipoDocumentoLegajo::find($form->tipo_documento_legajo_id);
                $idioma = Idioma::find($form->idioma_id);

                $file = $request->file('documento');
                $name = $this->getNombreArchivo($tipo_documento_legajo->nombre, $idioma->descripcion, $form->persona_id);
                $persona = Persona::find($temp_person->id);
                $file->move(\Storage::path($persona->path), $name);

                $archivo= new Archivo();
                $archivo->path = $persona->path .'/'. $name;
                $archivo->nombre = $name;
                $archivo->extension = $tipo_documento_legajo->extension;
                $archivo->mime = $tipo_documento_legajo->mime;
                $archivo->estado = true;
                $archivo->uploaded_at = now();
                $archivo->user_id = auth()->user()->id;
                $archivo->save();

                $documento_legajo = new DocumentoLegajo();
                $documento_legajo->archivo_id = $archivo->id;
                $documento_legajo->tipo_documento_legajo_id = $tipo_documento_legajo->id;
                $documento_legajo->save();
            }

            $registro_idioma = new TempInfoIdioma();

            $registro_idioma->info_validacion_id = $info_validacion->id;
            $registro_idioma->observaciones="undefined";
            $registro_idioma->estado = "ND";

            $registro_idioma->idioma_id = $form->idioma_id;
            $registro_idioma->documento_legajo_id = $documento_legajo ? $documento_legajo->id : null;
            $registro_idioma->es_principal = $form->es_principal;
            $registro_idioma->nivel_conversacion = $form->nivel_conversacion;
            $registro_idioma->nivel_escritura = $form->nivel_escritura;
            $registro_idioma->persona_id = $person->id;
            $registro_idioma->temp_persona_id = $temp_person->id;
            $registro_idioma->save();
               // Actualizacion de validaciones
            //    $person = Persona::where('correo_institucional', auth()->user()->email)->first();
            //    $validacion = Validacione::where('persona_id',$person->id)->first();
            //    $validacion->estado_validacion_id=1;
            //    $validacion->update();

            //    $info_validacion = InfoValidacion::where('validacion_id',$validacion->id)
            //    ->where('tipo_validacion_id',4)
            //    ->first();
            //    $info_validacion->estado_id=2;
            //    $info_validacion->update();
               // end

            \DB::commit();
            $msg = "Idioma registrado exitosamente!";
            return response()->json(['status' => true, 'mensaje' => $msg, 'idioma_id' => $registro_idioma->id]);
        } catch (\Exception $e) {
            \DB::rollBack();
            \Log::warning('registrarIdioma, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());
            $msg = "No se pudo registrar el Idioma.";
            return response()->json(['status' => false, 'mensaje' => $msg, 'idioma_id' => null]);
        }
    }

    public function eliminarTics(Request $request, TempInfoTics $tic)
    {
        \Log::info("A Eliminar");
        if ($tic->delete()) {
           $result = ['successMessage' => 'Tic eliminado con éxito'];
       } else {
           $result = ['errorMessage' => 'No se pudo eliminar el Tic'];
       }

       $result = "Tic eliminado exitosamente!";
       return response()->json(['status' => true, 'mensaje' => $result]);

    }
    public function eliminarDocumento(Request $request, TempDocumentoIdentidad $doc)
    {
        if ($doc->delete()) {
           $result = ['successMessage' => 'Documento eliminado con éxito'];
       } else {
           $result = ['errorMessage' => 'No se pudo eliminar el Documento'];
       }

       $result = "Documento eliminado exitosamente!";
       return response()->json(['status' => true, 'mensaje' => $result]);

    }
    public function eliminarIdioma(Request $request, TempInfoIdioma $idioma)
    {
        if ($idioma->delete()) {
           $result = ['successMessage' => 'Idioma eliminado con éxito'];
       } else {
           $result = ['errorMessage' => 'No se pudo eliminar el Idioma'];
       }

       $result = "Idioma eliminado exitosamente!";
       return response()->json(['status' => true, 'mensaje' => $result]);

    }
    public function eliminarDiscapacidad(Request $request, TempInfoDiscapacidad $discapacidad)
    {
        if ($discapacidad->delete()) {
           $result = ['successMessage' => 'Dispcacidad eliminado con éxito'];
       } else {
           $result = ['errorMessage' => 'No se pudo eliminar la Discapacidad'];
       }

       $result = "Discapacidad eliminado exitosamente!";
       return response()->json(['status' => true, 'mensaje' => $result]);

    }



    public function registrarEstudio(Request $request)
    {

        $this->validate($request, [
            'estudioForm' => 'required',
        ]);

        $newData = $request->all();
        $form = json_decode($newData['estudioForm']);

        $info_validacion = Persona::select('info_validaciones.*')
        ->join('validaciones', 'validaciones.persona_id', 'personas.id')
        ->join('info_validaciones', 'info_validaciones.validacion_id', 'validaciones.id')
        ->where('personas.correo_institucional', auth()->user()->email)->get()
        ->where('tipo_validacion_id',5)->first();
        // $finduser = User::where('email', auth()->user()->email)->first();
        // $automatizacion = new AutomatizacionController;
        // $info_validaciones = $automatizacion->AutomaticAditionValidation($finduser);

        $person = Persona::where('correo_institucional', auth()->user()->email)->first();
        $temp_person = TempPersona::where('correo_institucional', auth()->user()->email)->first();
        try {
            \DB::beginTransaction();
            $documento_legajo = null;

            if($request->hasfile('documento')){
                // $this->validate($request, [
                //     'documento' => 'file|mimes:pdf|max:2048',
                // ]);

                $tipo_documento_legajo = TipoDocumentoLegajo::find($form->tipo_documento_legajo_id);
                $grado = Grado::find($form->grado_id);

                $file = $request->file('documento');
                $name = $this->getNombreArchivo($tipo_documento_legajo->nombre, $grado->descripcion, $form->persona_id);
                $persona = Persona::find($person->id);
                $file->move(\Storage::path($persona->path), $name);

                $archivo= new Archivo();
                $archivo->path = $persona->path .'/'. $name;
                $archivo->nombre = $name;
                $archivo->extension = $tipo_documento_legajo->extension;
                $archivo->mime = $tipo_documento_legajo->mime;
                $archivo->estado = true;
                $archivo->uploaded_at = now();
                $archivo->user_id = auth()->user()->id;
                $archivo->save();

                $documento_legajo = new DocumentoLegajo();
                $documento_legajo->archivo_id = $archivo->id;
                $documento_legajo->tipo_documento_legajo_id = $tipo_documento_legajo->id;
                $documento_legajo->save();
            }

            $registro_estudio = new TempEstudio;
            $registro_estudio->info_validacion_id = $info_validacion->id;
            $registro_estudio->observaciones="undefined";
            $registro_estudio->estado = "ND";
            $registro_estudio->grado_id = $form->grado_id;
            $registro_estudio->documento_legajo_id = $documento_legajo ? $documento_legajo->id : null;
            $registro_estudio->escuela_grado = $form->escuela_grado;
            $registro_estudio->institucion_id = $form->institucion_id;
            $registro_estudio->fecha_obtencion = $form->fecha_obtencion;
            // $registro_estudio->validado_sunedu = $form->validado_sunedu;
            $registro_estudio->validado_sunedu = ($form->validado_sunedu == null) ? null : $form->validado_sunedu;
            $registro_estudio->persona_id = $person->id;
            $registro_estudio->temp_persona_id = $temp_person->id;
            $registro_estudio->save();
               // Actualizacion de validaciones
            //    $person = Persona::where('correo_institucional', auth()->user()->email)->first();
            //    $validacion = Validacione::where('persona_id',$person->id)->first();
            //    $validacion->estado_validacion_id=1;
            //    $validacion->update();

            //    $info_validacion = InfoValidacion::where('validacion_id',$validacion->id)
            //    ->where('tipo_validacion_id',5)
            //    ->first();
            //    $info_validacion->estado_id=2;
            //    $info_validacion->update();
               // end

            \DB::commit();
            $msg = "Estudio registrado exitosamente!";
            return response()->json(['status' => true, 'mensaje' => $msg, 'estudio_id' => $registro_estudio->id]);
        } catch (\Exception $e) {
            \DB::rollBack();
            \Log::warning('registrarEstudio, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());
            $msg = "No se pudo registrar el Estudio.";
            return response()->json(['status' => false, 'mensaje' => $msg, 'estudio_id' => $registro_estudio->id]);
        }
    }


    public function registrarGradosEstudio(Request $request)
    {
        // \Log::info("Ingrese Robert");
        $this->validate($request, [
            'estudioForm' => 'required',
        ]);
        \Log::info("ingrese".$request);
        $newData = $request->all();
        $form = json_decode($newData['estudioForm']);
        // dd($newData);
        $info_validacion = Persona::select('info_validaciones.*')
        ->join('validaciones', 'validaciones.persona_id', 'personas.id')
        ->join('info_validaciones', 'info_validaciones.validacion_id', 'validaciones.id')
        ->where('personas.correo_institucional', auth()->user()->email)->get()
        ->where('tipo_validacion_id',8)->first();
        // $finduser = User::where('email', auth()->user()->email)->first();
        // $automatizacion = new AutomatizacionController;
        // $info_validaciones = $automatizacion->AutomaticAditionValidation($finduser);

        $person = Persona::where('correo_institucional', auth()->user()->email)->first();
        $temp_person = TempPersona::where('correo_institucional', auth()->user()->email)->first();
        \Log::info("ingrese".json_encode($form));
        // dd($form);
        try {
            \Log::info("ingrese2");
            // \DB::beginTransaction();
            $documento_legajo = null;

            if($request->hasfile('documento')){
                // $this->validate($request, [
                //     'documento' => 'file|mimes:pdf|max:2048',
                // ]);

                $tipo_documento_legajo = TipoDocumentoLegajo::find($form->tipo_documento_legajo_id);
                $grado = GradoAcademico::find($form->grado_id);

                $file = $request->file('documento');
                $name = $this->getNombreArchivo($tipo_documento_legajo->nombre, $grado->descripcion, $form->persona_id);
                $persona = Persona::find($person->id);
                $file->move(\Storage::path($persona->path), $name);

                $archivo= new Archivo();
                $archivo->path = $persona->path .'/'. $name;
                $archivo->nombre = $name;
                $archivo->extension = $tipo_documento_legajo->extension;
                $archivo->mime = $tipo_documento_legajo->mime;
                $archivo->estado = true;
                $archivo->uploaded_at = now();
                $archivo->user_id = auth()->user()->id;
                $archivo->save();

                $documento_legajo = new DocumentoLegajo();
                $documento_legajo->archivo_id = $archivo->id;
                $documento_legajo->tipo_documento_legajo_id = $tipo_documento_legajo->id;
                $documento_legajo->save();
            }
            // \Log::info("formulario activo ". $form);

            $registro_estudio = new TempGradoEstudio;
            $registro_estudio->info_validacion_id = $info_validacion->id;
            $registro_estudio->observaciones="undefined";
            $registro_estudio->estado = "ND";
            $registro_estudio->grado_id = $form->grado_id;
            //$registro_estudio->grado_id = 1;
            $registro_estudio->documento_legajo_id = $documento_legajo ? $documento_legajo->id : null;
            $registro_estudio->escuela_grado = $form->escuela_grado;
            $registro_estudio->institucion_id = $form->institucion_id;
            $registro_estudio->fecha_obtencion = $form->fecha_obtencion;
            // $registro_estudio->validado_sunedu = $form->validado_sunedu;
            $registro_estudio->validado_sunedu = ($form->validado_sunedu == null) ? null : $form->validado_sunedu;
            $registro_estudio->persona_id = $person->id;
            $registro_estudio->temp_persona_id = $temp_person->id;
            $registro_estudio->save();
               //::::::::::::::::::::::::::::: Actualizacion de validaciones
            //    $person = Persona::where('correo_institucional', auth()->user()->email)->first();
            //    $validacion = Validacione::where('persona_id',$person->id)->first();
            //    $validacion->estado_validacion_id=1;
            //    $validacion->update();

            //    $info_validacion = InfoValidacion::where('validacion_id',$validacion->id)
            //    ->where('tipo_validacion_id',5)
            //    ->first();
            //    $info_validacion->estado_id=2;
            //    $info_validacion->update();
               // :::::::::::::::::::::::::::::end

            \DB::commit();
            $msg = "Estudio Academicos registrado exitosamente!";
            return response()->json(['status' => true, 'mensaje' => $msg, 'estudio_id' => $registro_estudio->id]);
        } catch (\Exception $e) {
            \DB::rollBack();
            \Log::warning('registrarGradosEstudio, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());
            $msg = "No se pude registrar el Grado Academico.";
            return response()->json(['status' => false, 'mensaje' => $msg, 'estudio_id' => $registro_estudio->id]);
        }
    }




    public function actualizarEstudio(Request $request, TempEstudio $registro_estudio)
    {
        $this->validate($request, [
            'estudioForm' => 'required',
        ]);

        $newData = $request->all();
        $form = json_decode($newData['estudioForm']);
        $person = Persona::where('correo_institucional', auth()->user()->email)->first();
        $temp_person = TempPersona::where('correo_institucional', auth()->user()->email)->first();

       
        try {
            \DB::beginTransaction();

            $documento_legajo = null;
            //if($form->actualizar_archivo){
                if($request->hasfile('documento')){
                    // $this->validate($request, [
                    //     'documento' => 'file|mimes:pdf|max:2048',
                    // ]);

                    $tipo_documento_legajo = TipoDocumentoLegajo::find($form->tipo_documento_legajo_id);
                    $grado = GradoAcademico::find($form->grado_id);
    
                    $file = $request->file('documento');
                    $name = $this->getNombreArchivo($tipo_documento_legajo->nombre, $grado->descripcion, $form->persona_id);
                    $persona = Persona::find($person->id);
                    $file->move(\Storage::path($persona->path), $name);
    
                    $documento_legajo = DocumentoLegajo::where('tipo_documento_legajo_id', $tipo_documento_legajo->id)->first();

                    $archivo= new Archivo();
                    $archivo->path = $persona->path .'/'. $name;
                    $archivo->nombre = $name;
                    $archivo->extension = $tipo_documento_legajo->extension;
                    $archivo->mime = $tipo_documento_legajo->mime;
                    $archivo->estado = true;
                    $archivo->uploaded_at = now();
                    $archivo->user_id = auth()->user()->id;
                    $archivo->save();

                    // if($documento_legajo){
                    //     // $archivo_anterior = Archivo::find($documento_legajo->archivo_id);
                    //     // $archivo_anterior->estado = false;
                    //     // $archivo_anterior->update();

                    //     // $documento_legajo->archivo_id = $archivo->id;
                    //     // $documento_legajo->update();
                    //     $documento_legajo = new DocumentoLegajo();
                    //     $documento_legajo->archivo_id = $archivo->id;
                    //     $documento_legajo->tipo_documento_legajo_id = $tipo_documento_legajo->id;
                    //     $documento_legajo->save();
                    // } else {
                        $documento_legajo = new DocumentoLegajo();
                        $documento_legajo->archivo_id = $archivo->id;
                        $documento_legajo->tipo_documento_legajo_id = $tipo_documento_legajo->id;
                        $documento_legajo->save();
                    //}
                }
            //}

            $registro_estudio->grado_id = $form->grado_id;
            //$registro_estudio->documento_legajo_id = $documento_legajo ? $documento_legajo->id : null;
            $registro_estudio->documento_legajo_id = $form->documento_legajo_id ? $form->documento_legajo_id : $documento_legajo->id;
            $registro_estudio->escuela_grado = $form->escuela_grado;
            $registro_estudio->institucion_id = $form->institucion_id;
            $registro_estudio->fecha_obtencion = $form->fecha_obtencion;
            // $registro_estudio->validado_sunedu = $form->validado_sunedu;
            $registro_estudio->validado_sunedu = ($form->validado_sunedu == null) ? null : $form->validado_sunedu;
            $registro_estudio->persona_id = $person->id;
            $registro_estudio->temp_persona_id = $temp_person->id;
            $registro_estudio->update();
              // Actualizacion de validaciones
              $person = Persona::where('correo_institucional', auth()->user()->email)->first();
            //   $validacion = Validacione::where('persona_id',$person->id)->first();
            //   $validacion->estado_validacion_id=1;
            //   $validacion->update();
              $listaValidaciones = Validacione::where('persona_id',$person->id)->get();
              foreach($listaValidaciones as $validacion){
                // $validacion->estado_validacion_id=1;
                \Log::info("Actualizado".$validacion);
                $validacion->update();
              }

              $info_validacion = InfoValidacion::where('validacion_id',$validacion->id)
              ->where('tipo_validacion_id',5)
              ->first();
              $info_validacion->estado_id=2;
              $info_validacion->update();
              // end

            \DB::commit();
            $msg = "Estudio actualizado exitosamente!";
            return response()->json(['status' => true, 'mensaje' => $msg]);
        } catch (\Exception $e) {
            \DB::rollBack();
            \Log::warning('actualizarEstudio, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());
            $msg = "No se pudo actualizar el Estudio.";
            return response()->json(['status' => false, 'mensaje' => $msg]);
        }
    }

    public function actualizarGradoEstudio(Request $request, TempGradoEstudio $registro_estudio)
    {
        $this->validate($request, [
            'estudioForm' => 'required',
        ]);

        $newData = $request->all();
        $form = json_decode($newData['estudioForm']);
        $person = Persona::where('correo_institucional', auth()->user()->email)->first();
        $temp_person = TempPersona::where('correo_institucional', auth()->user()->email)->first();
        try {
            \DB::beginTransaction();
            $documento_legajo = null;

            if($request->hasfile('documento')){
                // $this->validate($request, [
                //     'documento' => 'file|mimes:pdf|max:2048',
                // ]);

                $tipo_documento_legajo = TipoDocumentoLegajo::find($form->tipo_documento_legajo_id);
                $grado = GradoAcademico::find($form->grado_id);

                $file = $request->file('documento');
                $name = $this->getNombreArchivo($tipo_documento_legajo->nombre, $grado->descripcion, $form->persona_id);
                $persona = Persona::find($person->id);
                $file->move(\Storage::path($persona->path), $name);

                $documento_legajo = DocumentoLegajo::where('tipo_documento_legajo_id', $tipo_documento_legajo->id)->first();

                $archivo= new Archivo();
                $archivo->path = $persona->path .'/'. $name;
                $archivo->nombre = $name;
                $archivo->extension = $tipo_documento_legajo->extension;
                $archivo->mime = $tipo_documento_legajo->mime;
                $archivo->estado = true;
                $archivo->uploaded_at = now();
                $archivo->user_id = auth()->user()->id;
                $archivo->save();

                // if($documento_legajo){
                //     // $archivo_anterior = Archivo::find($documento_legajo->archivo_id);
                //     // $archivo_anterior->estado = false;
                //     // $archivo_anterior->update();

                //     // $documento_legajo->archivo_id = $archivo->id;
                //     // $documento_legajo->update();
                //     $documento_legajo = new DocumentoLegajo();
                //     $documento_legajo->archivo_id = $archivo->id;
                //     $documento_legajo->tipo_documento_legajo_id = $tipo_documento_legajo->id;
                //     $documento_legajo->save();
                // } else {
                    $documento_legajo = new DocumentoLegajo();
                    $documento_legajo->archivo_id = $archivo->id;
                    $documento_legajo->tipo_documento_legajo_id = $tipo_documento_legajo->id;
                    $documento_legajo->save();
                //}
            }

            $registro_estudio->grado_id = $form->grado_id;
            //$registro_estudio->documento_legajo_id = $documento_legajo ? $documento_legajo->id : null;documento_legajo_id
            $registro_estudio->documento_legajo_id = $form->documento_legajo_id ? $form->documento_legajo_id : $documento_legajo->id ;
            $registro_estudio->escuela_grado = $form->escuela_grado;
            $registro_estudio->institucion_id = $form->institucion_id;
            $registro_estudio->fecha_obtencion = $form->fecha_obtencion;
            // $registro_estudio->validado_sunedu = $form->validado_sunedu;
            $registro_estudio->validado_sunedu = ($form->validado_sunedu == null) ? null : $form->validado_sunedu;
            $registro_estudio->persona_id = $person->id;
            $registro_estudio->temp_persona_id = $temp_person->id;
            $registro_estudio->update();
              // Actualizacion de validaciones
              $person = Persona::where('correo_institucional', auth()->user()->email)->first();
            //   $validacion = Validacione::where('persona_id',$person->id)->first();
            //   $validacion->estado_validacion_id=1;
            //   $validacion->update();

              $listaValidaciones = Validacione::where('persona_id',$person->id)->get();
              foreach($listaValidaciones as $validacion){
                // $validacion->estado_validacion_id=1;
                \Log::info("Actualizado".$validacion);
                $validacion->update();
              }

              $info_validacion = InfoValidacion::where('validacion_id',$validacion->id)
              ->where('tipo_validacion_id',8)
              ->first();
              $info_validacion->estado_id=2;
              $info_validacion->update();
              // end

            \DB::commit();
            $msg = "Grados de estudios actualizado exitosamente!";
            return response()->json(['status' => true, 'mensaje' => $msg]);
        } catch (\Exception $e) {
            \DB::rollBack();
            \Log::warning('actualizarEstudio, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());
            $msg = "No se pudo actualizar el grado de estudio.";
            return response()->json(['status' => false, 'mensaje' => $msg]);
        }
    }

    public function actualizarFamiliar(Request $request, TempPersona $familiar){
        $newData = $request->all();
        $form = json_decode($newData['farmiliarForm']);
        $info_validacion = Persona::select('info_validaciones.*')
        ->join('validaciones', 'validaciones.persona_id', 'personas.id')
        ->join('info_validaciones', 'info_validaciones.validacion_id', 'validaciones.id')
        ->where('personas.correo_institucional', auth()->user()->email)->get()
        ->where('tipo_validacion_id',6)->first();
    

        $person = Persona::where('correo_institucional', auth()->user()->email)->first();
        $temp_person = TempPersona::where('correo_institucional', auth()->user()->email)->first();
        \Log::info("ingrese".json_encode($form));
        // dd($form);
        try {
            \Log::info("ingrese2");
            \DB::beginTransaction();
            $documento_legajo = null;
            if($form->actualizar_archivo){
                if($request->hasfile('documento')){

                    $tipo_documento_legajo = TipoDocumentoLegajo::find(15);
                    $familia = TipoFamilia::find($form->tipo_familiar_id);

                    $file = $request->file('documento');
                    $name = $this->getNombreArchivo($tipo_documento_legajo->nombre, $familia->descripcion, $person->id);
                    $persona = Persona::find($person->id);
                    $file->move(\Storage::path($persona->path), $name);

                    $archivo= new Archivo();
                    $archivo->path = $persona->path .'/'. $name;
                    $archivo->nombre = $name;
                    $archivo->extension = $tipo_documento_legajo->extension;
                    $archivo->mime = $tipo_documento_legajo->mime;
                    $archivo->estado = true;
                    $archivo->uploaded_at = now();
                    $archivo->user_id = auth()->user()->id;
                    $archivo->save();

                    $documento_legajo = new DocumentoLegajo();
                    $documento_legajo->archivo_id = $archivo->id;
                    $documento_legajo->tipo_documento_legajo_id = $tipo_documento_legajo->id;
                    $documento_legajo->save();
                }
            }

            $familiar->info_validacion_id =$info_validacion->id;
            $familiar->observaciones = 'undefined';
            $familiar->estado = 'ND';
            $familiar->nombres = $form->nombres;
            $familiar->apellido_paterno = $form->apellido_paterno;
            $familiar->apellido_materno = $form->apellido_materno;
            $familiar->nacionalidad = $form->nacionalidad;
            $familiar->fecha_nacimiento =$form->fecha_nacimiento;
            $familiar->correo_principal = $form->correo_principal;
            $familiar->grupo_sanguineo = $form->grupo_sanguineo;
            $familiar->sexo = $form->sexo;
            $familiar->update();

            
            $datos_familiar = TempInfoFamiliar::where('familiar_persona_id',$familiar->id)->first();
            $datos_familiar->tipo_familiar_id = $form->tipo_familiar_id;
            $datos_familiar->trabajador_unsa = $form->trabajador_unsa;
            $datos_familiar->documento_legajo_id = $form->actualizar_archivo ? $documento_legajo->id : $form->documento_legajo_id;
            $datos_familiar->update();


            $documento_familliar = TempDocumentoIdentidad::where('persona_id',$familiar->id)->first();
            $documento_familliar->estado = 1;
            $documento_familliar->numero_documento =$form->numero_documento;
            $documento_familliar->servicio_militar=false;
            $documento_familliar->es_principal = true;
            $documento_familliar->update();

            $direccion_familiar = TempInfoDireccion::where('persona_id',$familiar->id)->first();
            $direccion_familiar->ubigeo_id = ($form->ubigeo->pais=='PERU')?$form->ubigeo->distrito:252;
            $direccion_familiar->tipo = 'N';
            $direccion_familiar->pais =$form->ubigeo->pais;
            $direccion_familiar->update();

            $numero_familiar = TempInfoNumero::where('persona_id',$familiar->id)->first();
            $numero_familiar->numero = $form->numero_personal->numero;
            $numero_familiar->descripcion = $form->numero_personal->descripcion;
            $numero_familiar->estado_numero = $form->numero_personal->estado_numero;
            $numero_familiar->update();
               //::::::::::::::::::::::::::::: Actualizacion de validaciones
            //    $person = Persona::where('correo_institucional', auth()->user()->email)->first();
            //    $validacion = Validacione::where('persona_id',$person->id)->first();
            //    $validacion->estado_validacion_id=1;
            //    $validacion->update();

            //    $info_validacion = InfoValidacion::where('validacion_id',$validacion->id)
            //    ->where('tipo_validacion_id',5)
            //    ->first();
            //    $info_validacion->estado_id=2;
            //    $info_validacion->update();
               // :::::::::::::::::::::::::::::end

               \DB::commit();
               $msg = "Familiar actualizado exitosamente!";
               return response()->json(['status' => true, 'mensaje' => $msg]);
           } catch (\Exception $e) {
               \DB::rollBack();
               \Log::warning('actualizarFamiliar, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());
               $msg = "No se pudo actualizar el Familiar.";
               return response()->json(['status' => false, 'mensaje' => $msg]);
           }
        
    }


    public function registrarFamiliar(Request $request){


        $newData = $request->all();
        $form = json_decode($newData['farmiliarForm']);
        $info_validacion = Persona::select('info_validaciones.*')
        ->join('validaciones', 'validaciones.persona_id', 'personas.id')
        ->join('info_validaciones', 'info_validaciones.validacion_id', 'validaciones.id')
        ->where('personas.correo_institucional', auth()->user()->email)->get()
        ->where('tipo_validacion_id',6)->first();
    

        $person = Persona::where('correo_institucional', auth()->user()->email)->first();
        $temp_person = TempPersona::where('correo_institucional', auth()->user()->email)->first();
        \Log::info("ingrese".json_encode($form));
        // dd($form);
        try {
            \Log::info("ingrese2");
            \DB::beginTransaction();
            $documento_legajo = null;

            if($request->hasfile('documento')){

                $tipo_documento_legajo = TipoDocumentoLegajo::find(14);
                $familia = TipoFamilia::find($form->tipo_familiar_id);

                $file = $request->file('documento');
                $name = $this->getNombreArchivo($tipo_documento_legajo->nombre, $familia->descripcion, $person->id);
                $persona = Persona::find($person->id);
                $file->move(\Storage::path($persona->path), $name);

                $archivo= new Archivo();
                $archivo->path = $persona->path .'/'. $name;
                $archivo->nombre = $name;
                $archivo->extension = $tipo_documento_legajo->extension;
                $archivo->mime = $tipo_documento_legajo->mime;
                $archivo->estado = true;
                $archivo->uploaded_at = now();
                $archivo->user_id = auth()->user()->id;
                $archivo->save();

                $documento_legajo = new DocumentoLegajo();
                $documento_legajo->archivo_id = $archivo->id;
                $documento_legajo->tipo_documento_legajo_id = $tipo_documento_legajo->id;
                $documento_legajo->save();
            }

            $persona_familiar = new TempPersona();
            $persona_familiar->info_validacion_id =$info_validacion->id;
            $persona_familiar->observaciones = 'undefined';
            $persona_familiar->estado = 'ND';
            $persona_familiar->nombres = $form->nombres;
            $persona_familiar->apellido_paterno = $form->apellido_paterno;
            $persona_familiar->apellido_materno = $form->apellido_materno;
            $persona_familiar->nacionalidad = $form->nacionalidad;
            $persona_familiar->fecha_nacimiento =$form->fecha_nacimiento;
            $persona_familiar->correo_principal = $form->correo_principal;
            $persona_familiar->grupo_sanguineo = $form->grupo_sanguineo;
            $persona_familiar->sexo = $form->sexo;
            $persona_familiar->save();


            $datos_familiar = new TempInfoFamiliar();
            $datos_familiar->info_validacion_id = $info_validacion->id;
            $datos_familiar->observaciones="undefined";
            $datos_familiar->estado = "ND";
            $datos_familiar->titular_persona_id = $person->id;
            $datos_familiar->familiar_persona_id = $persona_familiar->id;
            $datos_familiar->tipo_familiar_id = $form->tipo_familiar_id;
            $datos_familiar->temp_persona_id = $temp_person->id;
            $datos_familiar->trabajador_unsa = $form->trabajador_unsa;
            $datos_familiar->documento_legajo_id = $documento_legajo ? $documento_legajo->id : null;
            $datos_familiar->save();


            $documento_familliar = new TempDocumentoIdentidad();
            $documento_familliar->info_validacion_id = $info_validacion->id;
            $documento_familliar->estado = 1;
            $documento_familliar->tipo_documento_id = 1;
            $documento_familliar->numero_documento =$form->numero_documento;
            $documento_familliar->servicio_militar=false;
            $documento_familliar->persona_id = $persona_familiar->id;
            $documento_familliar->es_principal = true;
            $documento_familliar->temp_persona_id = $temp_person->id;
            $documento_familliar->save();

            $direccion_familiar = new TempInfoDireccion();
            $direccion_familiar->info_validacion_id = $info_validacion->id;
            $direccion_familiar->ubigeo_id = ($form->ubigeo->pais=='PERU')?$form->ubigeo->distrito:252;
            $direccion_familiar->tipo = 'N';
            $direccion_familiar->persona_id = $persona_familiar->id;
            $direccion_familiar->temp_persona_id = $temp_person->id;
            $direccion_familiar->pais =$form->ubigeo->pais;
            $direccion_familiar->save();

            $numero_familiar = new TempInfoNumero();
            $numero_familiar->info_validacion_id = $info_validacion->id;
            $numero_familiar->observaciones = 'undefined';
            $numero_familiar->estado = 'ND';
            $numero_familiar->persona_id = $persona_familiar->id;
            $numero_familiar->numero = $form->numero_personal->numero;
            $numero_familiar->descripcion = $form->numero_personal->descripcion;
            $numero_familiar->estado_numero = $form->numero_personal->estado_numero;
            $numero_familiar->temp_persona_id = $temp_person->id;
            $numero_familiar->save();
               //::::::::::::::::::::::::::::: Actualizacion de validaciones
            //    $person = Persona::where('correo_institucional', auth()->user()->email)->first();
            //    $validacion = Validacione::where('persona_id',$person->id)->first();
            //    $validacion->estado_validacion_id=1;
            //    $validacion->update();

            //    $info_validacion = InfoValidacion::where('validacion_id',$validacion->id)
            //    ->where('tipo_validacion_id',5)
            //    ->first();
            //    $info_validacion->estado_id=2;
            //    $info_validacion->update();
               // :::::::::::::::::::::::::::::end

            \DB::commit();
            $msg = "Familiar registrado exitosamente!";
            return response()->json(['status' => true, 'mensaje' => $msg, 'familiar_id' => $persona_familiar->id]);
        } catch (\Exception $e) {
            \DB::rollBack();
            \Log::warning('registrarFamiliar, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());
            $msg = "No se pude registrar el Grado Academico.";
            return response()->json(['status' => false, 'mensaje' => $msg, 'familiar_id' => $persona_familiar->id]);
        }
    }

    public function registrarContactoEmergencia(Request $request){

        $this->validate($request, [
            "form_nacimiento.ubigeo_id" => 'required',
            "form_nacimiento.direccion" => 'required|max:250',
            "form_nacimiento.referencia" => 'max:250',
            // "numeroForm" => "required",
        ]);
        try {
            \DB::beginTransaction();
            // dd($request->numeroForm[0]);
            $info_validacion = Persona::select('info_validaciones.*')
            ->join('validaciones', 'validaciones.persona_id', 'personas.id')
            ->join('info_validaciones', 'info_validaciones.validacion_id', 'validaciones.id')
            ->where('personas.correo_institucional', auth()->user()->email)->get()
            ->where('tipo_validacion_id',6)->first();

            $person = Persona::where('correo_institucional', auth()->user()->email)->first();
            $temp_person = TempPersona::where('correo_institucional', auth()->user()->email)->first();

            $familiar = new TempPersona;
            $familiar->info_validacion_id = $info_validacion->id;
            $familiar->observaciones = "undefined";
            $familiar->estado = "ND";

            $familiar->nombres = $request->form_familiar["nombres"];
            $familiar->apellido_paterno = $request->form_familiar["apellido_paterno"];
            $familiar->apellido_materno = $request->form_familiar["apellido_materno"];
            $familiar->nacionalidad = "ND";
            $familiar->sexo = "ND";
            $familiar->fecha_nacimiento = null;
            $familiar->correo_principal = "ND";
            // $familiar->telefono = $request->form_familiar["telefono"];
            // $familiar->celular = $request->form_familiar["celular"];
            $familiar->estado_civil = "ND";
            $familiar->grupo_sanguineo = "ND";
            $familiar->save();
            \Log::info("Contacto Creado".$familiar);
            if($request->numeroForm["id"] == null){
                $registro_numero = new TempInfoNumero;
                $registro_numero->info_validacion_id = $info_validacion->id;
                $registro_numero->observaciones = "undefined";
                $registro_numero->estado = "ND";

                $registro_numero->persona_id = $familiar->id;
                $registro_numero->numero = $request->numeroForm["numero"];
                $registro_numero->descripcion = $request->numeroForm["descripcion"];
                $registro_numero->estado_numero = $request->numeroForm["estado"];
                $registro_numero->temp_persona_id = $temp_person->id;
                $registro_numero->save();
                \Log::info("Contacto Telefono Creado".$registro_numero);
            }

            $info_direccion_nacimiento = new TempInfoDireccion;
            $info_direccion_nacimiento->info_validacion_id =  $info_validacion->id;
            $info_direccion_nacimiento->observaciones ="undefined";
            $info_direccion_nacimiento->estado ="ND";
            $info_direccion_nacimiento->ubigeo_id = $request->form_nacimiento["ubigeo_id"];
            $info_direccion_nacimiento->direccion = $request->form_nacimiento["direccion"];
            $info_direccion_nacimiento->referencia = $request->form_nacimiento["referencia"];
            $info_direccion_nacimiento->tipo = $request->form_nacimiento["tipo"];
            $info_direccion_nacimiento->persona_id = $familiar->id;
            $info_direccion_nacimiento->temp_persona_id = $temp_person->id;

            $info_direccion_nacimiento->save();
            \Log::info("Contacto Direccion Creado".$info_direccion_nacimiento);

            $tipo_familiar = new TempInfoFamiliar;
            $tipo_familiar->info_validacion_id = $info_validacion->id;
            $tipo_familiar->observaciones = "undefined";
            $tipo_familiar->estado = "ND";

            $tipo_familiar->titular_persona_id = $person->id;
            $tipo_familiar->familiar_persona_id = $familiar->id;
            $tipo_familiar->tipo_familiar_id = 4;
            // $tipo_familiar->trabajador_unsa = $request->form_familiar["es_unsa"];
            // dd($tipo_familiar->toArray());
            $tipo_familiar->temp_persona_id = $temp_person->id;
            $tipo_familiar->relacion_trabajador = $request->form_familiar["relacion_trabajador"];
            $tipo_familiar->save();
            \Log::info("Relacion Contacto Creada".$tipo_familiar);

            \DB::commit();
            $msg = "Contacto registrado exitosamente!";
            return response()->json(['status' => true, 'mensaje' => $msg, 'familia_id' => $familiar->id]);
        } catch (\Exception $e) {
            \DB::rollBack();
            \Log::warning('registrarContacto, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());
            $msg = "No se pudo registrar el Contacto.";
            return response()->json(['status' => false, 'mensaje' => $msg, 'familia_id' => null]);
        }
    }

    public function actualizarContactoEmergencia(Request $request, TempPersona $familiar){

        $this->validate($request, [
            "form_nacimiento.ubigeo_id" => 'required',
            "form_nacimiento.direccion" => 'max:250',
            "form_nacimiento.referencia" => 'max:250',
        ]);

        $person = Persona::where('correo_institucional', auth()->user()->email)->first();
        $temp_person = TempPersona::where('correo_institucional', auth()->user()->email)->first();

        // dd($request->toArray());

        try {
            \DB::beginTransaction();

            $familiar->nombres = $request->form_familiar["nombres"];
            $familiar->apellido_paterno = $request->form_familiar["apellido_paterno"];
            $familiar->apellido_materno = $request->form_familiar["apellido_materno"];
            $familiar->nacionalidad = "ND";
            $familiar->sexo = "ND";
            $familiar->fecha_nacimiento = null;
            $familiar->correo_principal = "ND";
            // $familiar->telefono = $request->form_familiar["telefono"];
            // $familiar->celular = $request->form_familiar["celular"];
            $familiar->estado_civil = "ND";
            $familiar->grupo_sanguineo = "ND";
            $familiar->update();

            if($request->numeroForm["id"] != null){
                $registro_numero = TempInfoNumero::find($request->numeroForm["id"]);
                $registro_numero->persona_id = $familiar->id;
                $registro_numero->numero = $request->numeroForm["numero"];
                $registro_numero->descripcion = $request->numeroForm["descripcion"];
                $registro_numero->estado_numero = $request->numeroForm["estado"];
                $registro_numero->update();
                \Log::info("Contacto Telefono Actualizado".$registro_numero);
            }

            if($request->numeroForm["id"] == null){
                $registro_numero = new TempInfoNumero;
                $registro_numero->persona_id = $familiar->id;
                $registro_numero->numero = $request->numeroForm["numero"];
                $registro_numero->descripcion = $request->numeroForm["descripcion"];
                $registro_numero->estado_numero = $request->numeroForm["estado"];
                $registro_numero->save();
                \Log::info("Contacto Telefono Creado".$registro_numero);
            }

            $info_direccion_nacimiento = TempInfoDireccion::where('persona_id', $familiar->id)->first();
            $info_direccion_nacimiento->ubigeo_id = $request->form_nacimiento["ubigeo_id"];
            $info_direccion_nacimiento->direccion = $request->form_nacimiento["direccion"];
            $info_direccion_nacimiento->referencia = $request->form_nacimiento["referencia"];
            $info_direccion_nacimiento->tipo = $request->form_nacimiento["tipo"];
            $info_direccion_nacimiento->persona_id = $familiar->id;
            $info_direccion_nacimiento->temp_persona_id = $temp_person->id;
            $info_direccion_nacimiento->update();

            $tipo_familiar = TempInfoFamiliar::where('familiar_persona_id', $familiar->id)->first();
            $tipo_familiar->relacion_trabajador = $request->form_familiar["relacion_trabajador"];
            $tipo_familiar->update();

            //   // Actualizacion de validaciones
            //   $person = Persona::where('correo_institucional', auth()->user()->email)->first();

            //   $listaValidaciones = Validacione::where('persona_id',$person->id)->get();
            //   foreach($listaValidaciones as $validacion){
            //     $validacion->estado_validacion_id=1;
            //     $validacion->update();
            //   }

            //   $info_validacion = InfoValidacion::where('validacion_id',$validacion->id)
            //   ->where('tipo_validacion_id',6)
            //   ->first();
            //   $info_validacion->estado_id=2;
            //   $info_validacion->update();
            //   // end

            \DB::commit();
            $msg = "Contacto actualizado exitosamente!";
            return response()->json(['status' => true, 'mensaje' => $msg]);
        } catch (\Exception $e) {
            \DB::rollBack();
            \Log::warning('actualizarContacto, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());
            $msg = "No se pudo actualizar el Contacto.";
            return response()->json(['status' => false, 'mensaje' => $msg]);
        }
    }
    public function registrarCv(Request $request){

        $this->validate($request, [
            'infoDocAneCV' => 'required',
        ]);

        $newData = $request->all();
        $form = json_decode($newData['infoDocAneCV']);
        $info_validacion = Persona::select('info_validaciones.*')
        ->join('validaciones', 'validaciones.persona_id', 'personas.id')
        ->join('info_validaciones', 'info_validaciones.validacion_id', 'validaciones.id')        
        ->where('personas.correo_institucional', auth()->user()->email)
        ->where('validaciones.formulario_validacion_tipo_id','=',1)
        ->where('tipo_validacion_id',10)->first();

        $person = Persona::where('correo_institucional', auth()->user()->email)->first();
        $temp_person = TempPersona::where('correo_institucional', auth()->user()->email)->first();
        try{
            \DB::beginTransaction();
            $documento_legajo = null;
            if($request->hasfile('documento')){
                $this->validate($request, [
                    'documento' => 'file|mimes:pdf|max:10048',
                ]);

                $tipo_documento_legajo = TipoDocumentoLegajo::find(7);
                $file = $request->file('documento');
                $persona = Persona::find($person->id);
                // dd($form->toArray());
                $name = $this->getNombreArchivo($tipo_documento_legajo->nombre, $persona->apellido_paterno."_".$persona->apellido_materno."_".$persona->nombres, $form);
                $file->move(\Storage::path($persona->path), $name);

                $archivo= new Archivo();
                $archivo->path = $persona->path .'/'. $name;
                $archivo->nombre = $name;
                $archivo->extension = $tipo_documento_legajo->extension;
                $archivo->mime = $tipo_documento_legajo->mime;
                $archivo->estado = true;
                $archivo->uploaded_at = now();
                $archivo->user_id = auth()->user()->id;
                $archivo->save();

                $documento_legajo = new DocumentoLegajo();
                $documento_legajo->archivo_id = $archivo->id;
                $documento_legajo->tipo_documento_legajo_id = $tipo_documento_legajo->id;
                $documento_legajo->save();
            }
            $temp_info = new TempInfoAnexo();
            $temp_info->observaciones = "";
            $temp_info->estado = true;
            $temp_info->info_validacion_id = $info_validacion->id;
            $temp_info->documento_cv_id =$documento_legajo->id;
            $temp_info->persona_id =$person->id;
            $temp_info->temp_persona_id =$temp_person->id;
            $temp_info->save();
            \DB::commit();
            $msg = "CV registrado exitosamente!";
            return response()->json(['status' => true, 'mensaje' => $msg, 'cv_id' => $temp_info->id]);
        } catch (\Exception $e) {
            \DB::rollBack();
            \Log::warning('registrarCv, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());
            $msg = "No se pudo actualizar el CV.";
            return response()->json(['status' => false, 'mensaje' => $msg]);
        }
    }

    public function actualizarCv(Request $request){
        
        $this->validate($request, [
            'infoDocAneCV' => 'required',
        ]);
        $newData = $request->all();
        $form = json_decode($newData['infoDocAneCV']);
        $id_anexo = json_decode($newData['idAnexo']);
        
        
        
        // dd($form);
        $person = Persona::where('correo_institucional', auth()->user()->email)->first();
        // $info_validacion = Persona::select('info_validaciones.*')
        // ->join('validaciones', 'validaciones.persona_id', 'personas.id')
        // ->join('info_validaciones', 'info_validaciones.validacion_id', 'validaciones.id')
        // ->where('personas.correo_institucional', auth()->user()->email)->get()
        // ->where('tipo_validacion_id',10)->first();

        try{
            \DB::beginTransaction();
            $anexo = TempInfoAnexo::where('id',$id_anexo)->first();
            $documento_legajo = null;
            if($request->hasfile('documento')){
                $this->validate($request, [
                    'documento' => 'file|mimes:pdf|max:20048',
                ]);
                $tipo_documento_legajo = TipoDocumentoLegajo::find(7);;
                $file = $request->file('documento');
                $persona = Persona::find($person->id);
                // dd($form);
                $name = $this->getNombreArchivo($tipo_documento_legajo->nombre, $persona->apellido_paterno."_".$persona->apellido_materno."_".$persona->nombres, $form);
                $file->move(\Storage::path($persona->path), $name);

                $documento_legajo = DocumentoLegajo::where('tipo_documento_legajo_id', $tipo_documento_legajo->id)->first();

                $archivo= new Archivo();
                $archivo->path = $persona->path .'/'. $name;
                $archivo->nombre = $name;
                $archivo->extension = $tipo_documento_legajo->extension;
                $archivo->mime = $tipo_documento_legajo->mime;
                $archivo->estado = true;
                $archivo->uploaded_at = now();
                $archivo->user_id = auth()->user()->id;
                $archivo->save();

                if($documento_legajo){
                    $documento_legajo = new DocumentoLegajo();
                    $documento_legajo->archivo_id = $archivo->id;
                    $documento_legajo->tipo_documento_legajo_id = $tipo_documento_legajo->id;
                    $documento_legajo->save();
                }
                 // Actualizacion de validaciones
              $person = Persona::where('correo_institucional', auth()->user()->email)->first();
              
              $anexo->documento_cv_id = $documento_legajo->id;
              $anexo->update();

                \DB::commit();
                $msg = "CV actualizado exitosamente!";
                return response()->json(['status' => true, 'mensaje' => $msg]);
            };
        } catch (\Exception $e) {
            \DB::rollBack();
            \Log::warning('actualizarCV, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());
            $msg = "No se pudo actualizar CV.";
            return response()->json(['status' => false, 'mensaje' => $msg]);
        }
    }

    public function registrarFoto(Request $request){

        $this->validate($request, [
            'infoDocAneFoto' => 'required',
        ]);

        $newData = $request->all();
        $form = json_decode($newData['infoDocAneFoto']);

        $person = Persona::where('correo_institucional', auth()->user()->email)->first();
        try{
            \DB::beginTransaction();
            $documento_legajo = null;
            if($request->hasfile('documento')){
                $this->validate($request, [
                    'documento' => 'file|mimes:pdf,png,jpg,jpeg|max:10048',
                ]);

                $tipo_documento_legajo = TipoDocumentoLegajo::find(8);;
                $file = $request->file('documento');
                $persona = Persona::find($person->id);
                $name = $this->getNombreArchivo($tipo_documento_legajo->nombre, $persona->apellido_paterno."_".$persona->apellido_materno."_".$persona->nombres, $form);
                $file->move(\Storage::path($persona->path), $name);

                $archivo= new Archivo();
                $archivo->path = $persona->path .'/'. $name;
                $archivo->nombre = $name;
                $archivo->extension = $tipo_documento_legajo->extension;
                $archivo->mime = $tipo_documento_legajo->mime;
                $archivo->estado = true;
                $archivo->uploaded_at = now();
                $archivo->user_id = auth()->user()->id;
                $archivo->save();

                $documento_legajo = new DocumentoLegajo();
                $documento_legajo->archivo_id = $archivo->id;
                $documento_legajo->tipo_documento_legajo_id = $tipo_documento_legajo->id;
                $documento_legajo->save();
            }
            \DB::commit();
            $msg = "Foto registrado exitosamente!";
            return response()->json(['status' => true, 'mensaje' => $msg, 'foto_id' => $documento_legajo->id]);
        } catch (\Exception $e) {
            \DB::rollBack();
            \Log::warning('registrarFoto, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());
            $msg = "No se pudo actualizar la Foto.";
            return response()->json(['status' => false, 'mensaje' => $msg]);
        }
    }

    public function actualizarFoto(Request $request){
        $this->validate($request, [
            'infoDocAneFoto' => 'required',
        ]);
        $newData = $request->all();
        $form = json_decode($newData['infoDocAneFoto']);
        $person = Persona::where('correo_institucional', auth()->user()->email)->first();

        try{
            \DB::beginTransaction();
            $documento_legajo = null;
            if($request->hasfile('documento')){
                $this->validate($request, [
                    'documento' => 'file|mimes:pdf,png,jpg,jpeg|max:10048',
                ]);
                $tipo_documento_legajo = TipoDocumentoLegajo::find(8);;

                \Log::info("tipo_documento_legajo".$tipo_documento_legajo);

                $file = $request->file('documento');
                $persona = Persona::find($person->id);
                $name = $this->getNombreArchivo($tipo_documento_legajo->nombre, $persona->apellido_paterno."_".$persona->apellido_materno."_".$persona->nombres, $form);
                $file->move(\Storage::path($persona->path), $name);

                $documento_legajo = DocumentoLegajo::where('tipo_documento_legajo_id', $tipo_documento_legajo->id)->first();

                $archivo= new Archivo();
                $archivo->path = $persona->path .'/'. $name;
                $archivo->nombre = $name;
                $archivo->extension = $tipo_documento_legajo->extension;
                $archivo->mime = $tipo_documento_legajo->mime;
                $archivo->estado = true;
                $archivo->uploaded_at = now();
                $archivo->user_id = auth()->user()->id;
                $archivo->save();

                if($documento_legajo){
                    // $archivo_anterior = Archivo::find($documento_legajo->archivo_id);
                    // $archivo_anterior->estado = false;
                    // $archivo_anterior->update();

                    // $documento_legajo->archivo_id = $archivo->id;
                    // $documento_legajo->update();
                    $documento_legajo = new DocumentoLegajo();
                    $documento_legajo->archivo_id = $archivo->id;
                    $documento_legajo->tipo_documento_legajo_id = $tipo_documento_legajo->id;
                    $documento_legajo->save();
                } else {
                    $documento_legajo = new DocumentoLegajo();
                    $documento_legajo->archivo_id = $archivo->id;
                    $documento_legajo->tipo_documento_legajo_id = $tipo_documento_legajo->id;
                    $documento_legajo->save();
                }
                \DB::commit();
                $msg = "CV actualizado exitosamente!";
                return response()->json(['status' => true, 'mensaje' => $msg]);
            };
        } catch (\Exception $e) {
            \DB::rollBack();
            \Log::warning('actualizarCV, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());
            $msg = "No se pudo actualizar CV.";
            return response()->json(['status' => false, 'mensaje' => $msg]);
        }
    }

    public function registrarPn(Request $request){

        $this->validate($request, [
            'infoDocAnePn' => 'required',
        ]);

        $newData = $request->all();
        $form = json_decode($newData['infoDocAnePn']);

        $person = Persona::where('correo_institucional', auth()->user()->email)->first();
        try{
            \DB::beginTransaction();
            $documento_legajo = null;
            if($request->hasfile('documento')){
                $this->validate($request, [
                    'documento' => 'file|mimes:pdf|max:10048',
                ]);

                $tipo_documento_legajo = TipoDocumentoLegajo::find(9);;
                $file = $request->file('documento');
                $persona = Persona::find($person->id);
                $name = $this->getNombreArchivo($tipo_documento_legajo->nombre, $persona->apellido_paterno."_".$persona->apellido_materno."_".$persona->nombres, $form);
                $file->move(\Storage::path($persona->path), $name);

                $archivo= new Archivo();
                $archivo->path = $persona->path .'/'. $name;
                $archivo->nombre = $name;
                $archivo->extension = $tipo_documento_legajo->extension;
                $archivo->mime = $tipo_documento_legajo->mime;
                $archivo->estado = true;
                $archivo->uploaded_at = now();
                $archivo->user_id = auth()->user()->id;
                $archivo->save();

                $documento_legajo = new DocumentoLegajo();
                $documento_legajo->archivo_id = $archivo->id;
                $documento_legajo->tipo_documento_legajo_id = $tipo_documento_legajo->id;
                $documento_legajo->save();
            }
            \DB::commit();
            $msg = "Partida de Nacimiento registrado exitosamente!";
            return response()->json(['status' => true, 'mensaje' => $msg, 'pn_id' => $documento_legajo->id]);
        } catch (\Exception $e) {
            \DB::rollBack();
            \Log::warning('registrarPartidaNacimiento, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());
            $msg = "No se pudo actualizar el PN.";
            return response()->json(['status' => false, 'mensaje' => $msg]);
        }
    }

    public function actualizarPn(Request $request){
        $this->validate($request, [
            'infoDocAnePn' => 'required',
        ]);
        $newData = $request->all();
        $form = json_decode($newData['infoDocAnePn']);
        // dd($form);
        $person = Persona::where('correo_institucional', auth()->user()->email)->first();

        try{
            \DB::beginTransaction();
            $documento_legajo = null;
            if($request->hasfile('documento')){
                $this->validate($request, [
                    'documento' => 'file|mimes:pdf|max:10048',
                ]);
                $tipo_documento_legajo = TipoDocumentoLegajo::find(9);;
                $file = $request->file('documento');
                $persona = Persona::find($person->id);
                // dd($form);
                $name = $this->getNombreArchivo($tipo_documento_legajo->nombre, $persona->apellido_paterno."_".$persona->apellido_materno."_".$persona->nombres, $form);
                $file->move(\Storage::path($persona->path), $name);

                $documento_legajo = DocumentoLegajo::where('tipo_documento_legajo_id', $tipo_documento_legajo->id)->first();

                $archivo= new Archivo();
                $archivo->path = $persona->path .'/'. $name;
                $archivo->nombre = $name;
                $archivo->extension = $tipo_documento_legajo->extension;
                $archivo->mime = $tipo_documento_legajo->mime;
                $archivo->estado = true;
                $archivo->uploaded_at = now();
                $archivo->user_id = auth()->user()->id;
                $archivo->save();

                if($documento_legajo){
                    // $archivo_anterior = Archivo::find($documento_legajo->archivo_id);
                    // $archivo_anterior->estado = false;
                    // $archivo_anterior->update();

                    // $documento_legajo->archivo_id = $archivo->id;
                    // $documento_legajo->update();
                    $documento_legajo = new DocumentoLegajo();
                    $documento_legajo->archivo_id = $archivo->id;
                    $documento_legajo->tipo_documento_legajo_id = $tipo_documento_legajo->id;
                    $documento_legajo->save();
                } else {
                    $documento_legajo = new DocumentoLegajo();
                    $documento_legajo->archivo_id = $archivo->id;
                    $documento_legajo->tipo_documento_legajo_id = $tipo_documento_legajo->id;
                    $documento_legajo->save();
                }
                \DB::commit();
                $msg = "PN actualizado exitosamente!";
                return response()->json(['status' => true, 'mensaje' => $msg]);
            };
        } catch (\Exception $e) {
            \DB::rollBack();
            \Log::warning('actualizarPN, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());
            $msg = "No se pudo actualizar PN.";
            return response()->json(['status' => false, 'mensaje' => $msg]);
        }
    }

    public function verInfo_Pn($id)
    {
        try {
            // dd($id);
            $info_cv = Archivo::where('path','ilike','%partida nacimiento_%'.'%_'.$id.'_%')
            ->select('archivos.*')
            ->orderBy('archivos.id', 'DESC')
            ->first();
            // dd($info_cv->toArray());
            // $archivo =  $info_cv->documento_legajo->archivo;
            $path = \Storage::path($info_cv->path);
            // dd($path);
            $content = file_get_contents($path, true);
            return response($content)->withHeaders([
                'Content-Type' => mime_content_type($path)
            ]);
        } catch (\Exception $e) {
            \Log::warning('verInfo_Pn, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());
            $msg = "Ocurrió un error al descargar el documento";
            return response()->json(['status' => false, 'mensaje' => $msg]);
        }
    }

    public function verInfo_Cv($id)
    {
        try {
            // dd($id);
            \Log::info('Listo');
            $info_cv = TempInfoAnexo::where('temp_persona_id',$id)->first();
            dd($info_cv);
            $info_cv = Archivo::where('path','ilike','%curriculum vitae_%'.'%_'.$id.'_%')
            ->select('archivos.*')
            ->orderBy('archivos.id', 'DESC')
            ->first();
            // dd($info_cv->toArray());
            // $archivo =  $info_cv->documento_legajo->archivo;
            $path = \Storage::path($info_cv->path);
            // dd($path);
            $content = file_get_contents($path, true);
            return response($content)->withHeaders([
                'Content-Type' => mime_content_type($path)
            ]);
        } catch (\Exception $e) {
            \Log::warning('verInfo_Cv, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());
            $msg = "Ocurrió un error al descargar el documento";
            return response()->json(['status' => false, 'mensaje' => $msg]);
        }
    }
    public function verInfo_Cv_Docente($valor)
    {
        try {

            $info_cv = Archivo::where('id',$valor)
            ->select('archivos.*')
            ->orderBy('archivos.id', 'DESC')
            ->first();

            // $archivo =  $info_cv->documento_legajo->archivo;
            $path = \Storage::path($info_cv->path);
            // dd($path);
            $content = file_get_contents($path, true);
            return response($content)->withHeaders([
                'Content-Type' => mime_content_type($path)
            ]);
        } catch (\Exception $e) {
            \Log::warning('verInfo_Cv, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());
            $msg = "Ocurrió un error al descargar el documento";
            return response()->json(['status' => false, 'mensaje' => $msg]);
        }
    }

    public function verInfo_Foto($id)
    {
        try {
            // dd($id);
            $info_cv = Archivo::where('path','ilike','%fotografia_%'.'%_'.$id.'_%')
            ->select('archivos.*')
            ->orderBy('archivos.id', 'DESC')
            ->first();
            // dd($info_cv->toArray());
            // $archivo =  $info_cv->documento_legajo->archivo;
            $path = \Storage::path($info_cv->path);
            // dd($path);
            $content = file_get_contents($path, true);
            return response($content)->withHeaders([
                'Content-Type' => mime_content_type($path)
            ]);
        } catch (\Exception $e) {
            \Log::warning('verInfo_Cv, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());
            $msg = "Ocurrió un error al descargar el documento";
            return response()->json(['status' => false, 'mensaje' => $msg]);
        }
    }

    public function verInfo_Pm($id)
    {
        try {
            $info_pm = Archivo::where('path','ilike','%partida matrimonio_%'.'%_'.$id.'_%')
            ->select('archivos.*')
            ->orderBy('archivos.id', 'DESC')
            ->first();
            $path = \Storage::path($info_pm->path);
            $content = file_get_contents($path, true);
            return response($content)->withHeaders([
                'Content-Type' => mime_content_type($path)
            ]);
        } catch (\Exception $e) {
            \Log::warning('verInfo_Pm, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());
            $msg = "Ocurrió un error al descargar el documento";
            return response()->json(['status' => false, 'mensaje' => $msg]);
        }
    }

    public function verDocumento_DocumentoIdentidad($id)
    {
        try {

            $documento_identidad = TempDocumentoIdentidad::find($id);
                \Log::warning($id);
            if($documento_identidad->documento_legajo_id===null) {
                \Log::warning('existe documento+identidad');
                $path = \Storage::path('2022/test.pdf');
                $content = file_get_contents($path, true);
                return response($content)->withHeaders([
                'Content-Type' => mime_content_type($path)
            ]);
            }

            //\Log::info("aaa".$documento_identidad);
            $archivo =  $documento_identidad->documento_legajo->archivo;

            $path = \Storage::path($archivo->path);
            $content = file_get_contents($path, true);
            return response($content)->withHeaders([
                'Content-Type' => mime_content_type($path)
            ]);
        } catch (\Exception $e) {
            \Log::warning('verDocumento_DocumentoIdentidad, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());
            $msg = "Ocurrió un error al descargar el documento";
            return response()->json(['status' => false, 'mensaje' => $msg]);
        }
    }

    public function verInfo_Idioma($id)
    {
        try {
            $info_idioma = TempInfoIdioma::find($id);
            $archivo =  $info_idioma->documento_legajo->archivo;

            $path = \Storage::path($archivo->path);
            $content = file_get_contents($path, true);
            return response($content)->withHeaders([
                'Content-Type' => mime_content_type($path)
            ]);
        } catch (\Exception $e) {
            \Log::warning('ververInfo_Idioma, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());
            $msg = "Ocurrió un error al descargar el documento";
            return response()->json(['status' => false, 'mensaje' => $msg]);
        }
    }

    public function verInfo_Tics($id)
    {
        // \Log::info("Archivo Tics");
        try {
            $info_tics = TempInfoTics::find($id);
            $archivo =  $info_tics->documento_legajo->archivo;

            $path = \Storage::path($archivo->path);
            $content = file_get_contents($path, true);
            return response($content)->withHeaders([
                'Content-Type' => mime_content_type($path)
            ]);
        } catch (\Exception $e) {
            \Log::warning('ververInfo_Idioma, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());
            $msg = "Ocurrió un error al descargar el documento";
            return response()->json(['status' => false, 'mensaje' => $msg]);
        }
    }

    public function verInfo_Discapacidad($id)
    {
        try {
            $info_discapacidad = TempInfoDiscapacidad::find($id);
            $archivo =  $info_discapacidad->documento_legajo->archivo;

            $path = \Storage::path($archivo->path);
            $content = file_get_contents($path, true);
            return response($content)->withHeaders([
                'Content-Type' => mime_content_type($path)
            ]);
        } catch (\Exception $e) {
            \Log::warning('verInfo_Discapacidad, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());
            $msg = "Ocurrió un error al descargar el documento";
            return response()->json(['status' => false, 'mensaje' => $msg]);
        }
    }

    public function verInfo_Estudio($id)
    {
        try {
            $estudio = TempEstudio::find($id);
            $archivo =  $estudio->documento_legajo->archivo;

            $path = \Storage::path($archivo->path);
            $content = file_get_contents($path);
             \Log::info($path);
          //  return response($content);
            return response($content)->withHeaders([
                'Content-Type' => mime_content_type("/var/www/html/rrhh_test/storage/app/2022/1/estudios_primaria completa_87_2022-nov-wed_08:11:45.pdf")
            ]);
            // return $archivo->path;
        } catch (\Exception $e) {
            \Log::warning('verInfo_Estudio, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());
            $msg = "Ocurrió un error al descargar el documento";
            return response()->json(['status' => false, 'mensaje' => $msg]);
        }
    }
    public function verInfo_Grado($id)
    {
        try {
            $estudio = TempGradoEstudio::find($id);
            $archivo =  $estudio->documento_legajo->archivo;

            $path = \Storage::path($archivo->path);
            $content = file_get_contents($path);
             \Log::info("estudio".$estudio);
          //  return response($content);
            return response($content)->withHeaders([
                'Content-Type' => mime_content_type("/var/www/html/rrhh_test/storage/app/2022/1/estudios_primaria completa_87_2022-nov-wed_08:11:45.pdf")
            ]);
            // return $archivo->path;
        } catch (\Exception $e) {
            \Log::warning('verInfo_Estudio, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());
            $msg = "Ocurrió un error al descargar el documento";
            return response()->json(['status' => false, 'mensaje' => $msg]);
        }
    }
    public function verInfo_Familiar($id)
    {
        \Log::info("Entre a mirar el documento");
        try {
            $familiar = TempInfoFamiliar::where('familiar_persona_id',$id)->first();
            \Log::info("Familiar".$familiar);
            $archivo =  $familiar->documento_legajo->archivo;

            $path = \Storage::path($archivo->path);
            $content = file_get_contents($path);
            
          //  return response($content);
            return response($content)->withHeaders([
                'Content-Type' => mime_content_type("/var/www/html/rrhh_test/storage/app/2022/1/estudios_primaria completa_87_2022-nov-wed_08:11:45.pdf")
            ]);
            // return $archivo->path;
        } catch (\Exception $e) {
            \Log::warning('verInfo_Estudio, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());
            $msg = "Ocurrió un error al descargar el documento";
            return response()->json(['status' => false, 'mensaje' => $msg]);
        }
    }

    public function verInfo_Vacuna($id){
        try{
            $persona = TempPersona::find($id);
            \Log::info("mi persona es " .$persona);

            // dd($id);
            $info_vacuna = TempInfoVacuna::where('persona_id', $id)->first();
            \Log::info("info_vacuna".$info_vacuna);
            $archivo =  $info_vacuna->documento_legajo->archivo;
            \Log::info("archivos".$archivo);

            $path = \Storage::path($archivo->path);
            $content = file_get_contents($path, true);
            return response($content)->withHeaders([
                'Content-Type' => mime_content_type($path)
            ]);
        }
        catch (\Exception $e) {
            \Log::warning('verInfo_Vacuna, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());
            $msg = "Ocurrió un error al descargar el documento";
            return response()->json(['status' => false, 'mensaje' => $msg]);
        }
    }

    public function getNombreArchivo($documento_legajo, $descripcion, $num_doc){
        return strtolower($this->eliminar_acentos($documento_legajo.'_'.$descripcion.'_'.$num_doc.'_'.now()->format('Y-M-D_H:m:s').'.pdf'));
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
    public function cargarDeclaracionJurada(Request $request){
        try{
            $newData = $request->all();
            $form = json_decode($newData['declaracion']);

            $valida = Persona::select('validaciones.id')
            ->join("validaciones","validaciones.persona_id","personas.id")
            ->where('personas.correo_institucional',auth()->user()->email)->first();
            // \Log::info("Valor: " . json_encode($value));
            $declaracion_jurada = new  HistorialDeclaracionJurada();
            $declaracion_jurada->validacion_id = $valida->id;
            $declaracion_jurada->session = $request->session()->get('_token');;
            $declaracion_jurada->declaracion_jurada = $form->declaracion_jurada;
            $declaracion_jurada->save();
            \Log::info($declaracion_jurada);
            $msg = "Declaración Jurada Guardada";
            return response()->json(['status' => true, 'mensaje' => $msg,]);
        }
        catch (\Exception $e) {
            $msg = "Error en guardar la Declaración Jurada";
            return response()->json(['status' => false, 'mensaje' => $msg]);
        }

    }

}

