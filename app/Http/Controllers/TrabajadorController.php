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



use Inertia\Inertia;

class TrabajadorController extends Controller
{
    //
    public function index(Request $request)
    {
        // if(!$request->has('page')){
        //     return Inertia::render('Trabajador/ListarTrabajador');
        // }
        return Inertia::render('Trabajador/ListarTrabajador');
    }
    public function show(){

        $correo_personal = auth()->user()->email;
        $personal = Persona::select('id','nombres','apellido_paterno','apellido_materno','nacionalidad','sexo','correo_institucional','correo_principal','estado_civil','grupo_sanguineo','fecha_nacimiento')
        ->where('personas.correo_institucional', $correo_personal)
        ->first();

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
