<?php

namespace App\Http\Controllers;

use App\Models\Persona;
use App\Models\InfoNumeros;
use Illuminate\Http\Request;
use App\Models\DocumentoIdentidad;
use App\Models\InfoDireccion;
use App\Models\InfoIdioma;
use App\Models\Estudio;
use App\Models\InfoVacuna;
use App\Models\Familia;
use App\Models\InfoMedica;
use App\Models\InfoDiscapacidad;
use App\Models\InfoValidacion;
use App\Http\Controllers\LoginWithGoogleController;
use App\Models\TempPersona;
use Inertia\Inertia;

class TrabajadorController extends Controller 
{
    //
    public function index(Request $request)
    {
        return Inertia::render('Trabajador/ListarTrabajador');
    }
    public function show(){
        // \Log::info(LoginWithGoogleController::$roles);
        // $valor = new LoginWithGoogleController;
        // $valor::$roles;
        $finduser = Persona::where('correo_institucional',auth()->user()->email)->first();
        \Log::info($finduser);

        $id_persona= InfoValidacion::join('tipo_validaciones', 'info_validaciones.tipo_validacion_id', 'tipo_validaciones.id')
        ->join('validaciones', 'info_validaciones.validacion_id', 'validaciones.id')
        ->select('tipo_validaciones.nombre', 'info_validaciones.id')
        ->where('validaciones.persona_id',  $finduser->id)
        ->get();

        \Log::info($id_persona);

        // $info_validacion= InfoValidacion::join('tipo_validaciones', 'info_validaciones.tipo_validacion_id', 'tipo_validaciones.id')
        //     ->join('validaciones', 'info_validaciones.validacion_id', 'validaciones.id')
        //     ->select('tipo_validaciones.nombre', 'info_validaciones.id')
        //     ->where('validaciones.persona_id', $id_persona)
        //     ->get();

        // \Log::info($info_validacion);

        $correo_personal = auth()->user()->email;

        $personal = Persona::select('id','nombres','apellido_paterno','apellido_materno','nacionalidad','sexo','correo_institucional','correo_principal','estado_civil','grupo_sanguineo','fecha_nacimiento')
        ->where('personas.correo_institucional', $correo_personal)
        ->first();

        // $temp_personas =  new TempPersona();
        // $temp_personas->info_validacion_id = $id_persona[0]->id;
        // $temp_personas->observaciones = "undefined";
        // $temp_personas->estado = "ND";
        // $temp_personas->nombres = $finduser->nombres;
        // $temp_personas->apellido_paterno = $finduser->apellido_paterno;
        // $temp_personas->apellido_materno = $finduser->apellido_materno;
        // $temp_personas->nacionalidad = $finduser->nacionalidad;
        // $temp_personas->fecha_nacimiento = $finduser->fecha_nacimiento;
        // $temp_personas->correo_institucional = $finduser->correo_institucional;
        // $temp_personas->correo_principal = $finduser->correo_principal;
        // $temp_personas->grupo_sanguineo = trim($finduser->grupo_sanguineo);
        // $temp_personas->path = $finduser->path;
        // $temp_personas->sexo = $finduser->sexo;
        // $temp_personas->estado_civil = $finduser->estado_civil;
        // $temp_personas->save();

        // \Log::info($temp_personas);

        // $temp_persona = new TempPersona();
        // $temp_persona->id_validacion = $info_validacion[2]->id;
        // $temp_persona->nombres = $personal->nombres;
        // $temp_persona->apellido_materno = $personal->apellido_materno;
        // $temp_persona->apellido_paterno =$personal->apellido_paterno;
        // $temp_persona->sexo = $personal->sexo;



        // \Log::info(auth()->user()->email);

        $info_documentos = DocumentoIdentidad::join('tipo_documentos as td', 'td.id', 'documento_identidades.tipo_documento_id')
            ->select('documento_identidades.*', 'td.descripcion')
            ->where('documento_identidades.persona_id', $personal->id)
            ->orderBy('documento_identidades.id', 'ASC')
            ->get();

        $ubicaciones = InfoDireccion::join('ubigeos as u', 'u.id', 'info_direcciones.ubigeo_id')
            ->select('info_direcciones.*', 'u.*')
            ->where('info_direcciones.persona_id', $personal->id)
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

        $info_idiomas = InfoIdioma::join('idiomas as i', 'i.id', 'info_idiomas.idioma_id')
            ->select('info_idiomas.*', 'i.descripcion')
            ->where('info_idiomas.persona_id', $personal->id)
            ->orderBy('info_idiomas.id', 'ASC')
            ->get();

        $info_estudios = Estudio::join('grados as g', 'g.id', 'estudios.grado_id')
            ->join('instituciones as i', 'i.id', 'estudios.institucion_id')
            ->select('estudios.*', 'g.descripcion as grado', 'i.descripcion as institucion')
            ->where('estudios.persona_id', $personal->id)
            ->orderBy('estudios.id', 'ASC')
            ->get();

        $info_vacunas = InfoVacuna::join('tipo_vacunas as tv', 'tv.id', 'info_vacunas.tipo_vacuna_id')
            ->select('info_vacunas.*', 'tv.descripcion')
            ->where('info_vacunas.persona_id', $personal->id)
            ->orderBy('info_vacunas.id', 'ASC')
            ->get();

        $info_numeros = InfoNumeros::select('info_numeros.*')
            ->where('info_numeros.persona_id', $personal->id)
            ->orderBy('info_numeros.id', 'ASC')
            ->get();

        $info_datos_medicos = InfoMedica::select('info_medica.*')
            ->where('info_medica.persona_id', $personal->id)
            ->orderBy('info_medica.id', 'ASC')
            ->get();

        $info_familiares = Familia::join('personas as p', 'p.id', 'familiares.familiar_persona_id')
            ->select('familiares.*', 'p.*')
            ->where('familiares.titular_persona_id', $personal->id)
            ->orderBy('familiares.id', 'ASC')
            ->get();

        $direccion_familiares = InfoDireccion::whereIn('persona_id', $info_familiares->pluck('familiar_persona_id'))->get();
    
        foreach( $direccion_familiares as $i => $df ) {
            $info_familiares[$i]->ubigeo_id = $df->ubigeo_id;
            $info_familiares[$i]->direccion = $df->direccion;
            $info_familiares[$i]->referencia =$df->referencia;
            if($df->ubigeo_info->parent_id != null){
                $info_familiares[$i]->distrito = $df->ubigeo_info->id;
                $info_familiares[$i]->provincia = $df->ubigeo_info->ubigeo_parent->id;
                $info_familiares[$i]->departamento = $df->ubigeo_info->ubigeo_parent->ubigeo_parent->id;
                $info_familiares[$i]->pais = $df->ubigeo_info->ubigeo_parent->ubigeo_parent->ubigeo_parent->description;
            } else {
                $info_familiares[$i]->pais = $df->ubigeo_info->description;
            }
        }

        $info_discapacidades = InfoDiscapacidad::join('tipo_discapacidades as td', 'td.id', 'info_discapacidades.tipo_discapacidad_id')
            ->select('info_discapacidades.*', 'td.descripcion')
            ->where('info_discapacidades.persona_id', $personal->id)
            ->orderBy('info_discapacidades.id', 'ASC')
            ->get();
            
        // \Log::info($personal);

        return Inertia::render('Trabajador/ListarTrabajador', compact('personal','info_documentos', 'ubicaciones', 'info_idiomas', 'info_estudios', 'info_familiares', 'info_discapacidades', 'info_vacunas', 'info_numeros', 'info_datos_medicos'));
    }
}
