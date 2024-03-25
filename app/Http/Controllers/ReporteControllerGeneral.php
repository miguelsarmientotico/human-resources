<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;

use Inertia\Inertia;
use Carbon\Carbon;
use App\Models\User;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\RrhhRelacionadosExport;
use App\Exports\RrhhPersonasVarones;
use App\Exports\RrhhPersonasMujeres;
use App\Exports\RrhhCargoLaboralExport;
use App\Exports\RrhhPersonaSoltero;
use App\Exports\RrhhPersonaFamiliarContador;
use App\Exports\RrhhPersonaCasados;
use App\Exports\RrhhGrupoSanguineoB;
use App\Exports\RrrhhGradosBachiller;
use App\Exports\RrhhDependenciaGeneral;
use App\Exports\RrhhGerencialGrupoSanguineo;
use App\Exports\RrhhGeneralPersona;
use App\Exports\RrhhPersonasExport;
use App\Exports\RrhhGeneralGrados;
use App\Exports\RrhhPersonaContador;
use App\Models\Grado;
use App\Models\Institucion;
use App\Models\TipoInstitucion;
use App\Models\Idioma;
use App\Models\Dependencia;
use App\Models\Ubicacion;
use App\Models\TipoTrabajador;
use App\Models\CondicionTrabajador;
use App\Models\CategoriaTrabajador;
use App\Models\TemporalPersona;
use App\Models\Persona;
use App\Models\DocumentoIdentidad;
use App\Models\DataInfo;
use App\Models\RolInformacionDocumentoLegajo;
use App\Models\PatrimonioConceptoInformacionRol;
use App\Models\TempDocumento;
use App\Models\InformacionRol;
use App\Models\Validacion;
use Illuminate\Support\Facades\Http;
use Illuminate\Database\Eloquent\Relations\Pivot;
use Illuminate\Support\Facades\DB;

class ReporteControllerGeneral extends Controller
{
    public function showReportes()
    {
        \Log::info("entreee");
    }

    public function index()
    {



        $grados = Grado::select('descripcion as value', 'descripcion as text')->orderBy('descripcion', 'ASC')->get();

        $institucion = Institucion::select('descripcion as value', 'descripcion as text')->orderBy('descripcion', 'ASC')->get();

        $tipo_institucion = TipoInstitucion::select('descripcion as value', 'descripcion as text')->orderBy('descripcion', 'ASC')->get();

        $tipo_idioma = Idioma::select('descripcion as value', 'descripcion as text')->orderBy('descripcion', 'ASC')->get();

        $tipo_dependencia = Dependencia::select('nombre as value', 'nombre as text')->orderBy('nombre', 'ASC')->get();
        $tipo_ubicacion_dependencia = Ubicacion::select('nombre as value', 'nombre as text')->orderBy('nombre', 'ASC')->get();
        $tipo_trabajadores = TipoTrabajador::select('nombre as value', 'nombre as text')->orderBy('nombre', 'ASC')->get();
        $condicion_trabajadores = CondicionTrabajador::select('nombre as value', 'nombre as text')->orderBy('nombre', 'ASC')->get();
        $categoria_trabajador = CategoriaTrabajador::select('nombre as value', 'nombre as text')->orderBy('nombre', 'ASC')->get();
        $persona_titular = \DB::table('personas as p1')
            ->join('familiares as f', 'p1.id', '=', 'f.titular_persona_id')
            ->join('personas as p2', 'f.familiar_persona_id', '=', 'p2.id')
            ->select(\DB::raw("CONCAT(p1.nombres, ' ', p1.apellido_paterno, ' ', p1.apellido_materno) AS text"), "p1.id as value")
            ->distinct()
            ->get();
        \Log::info("Mi Lista de personas es " . $persona_titular);
        // ->orderBy('nombres','ASC')->get();




        $convenios_dataset = 2;
        return Inertia::render('Escalafon/Reportes/ListaReportes', [
            'grados' => $grados,
            'institucion' => $institucion,
            'tipo_instituciones' => $tipo_institucion,
            'idiomas' => $tipo_idioma,
            'dependencias' => $tipo_dependencia,
            'ubicacion_dependencia' => $tipo_ubicacion_dependencia,
            'tipo_trabajadores' => $tipo_trabajadores,
            'condicion_trabajadores' => $condicion_trabajadores,
            'categoria_trabajador' => $categoria_trabajador,
            'persona_titular' => $persona_titular,
        ]);
    }

    public function getReporteRecursosHumanosRelacionados()
    {

        $local_datetime = Carbon::now('America/Lima');
        $local_datetime = $local_datetime->format('Y-m-d H:i:s');
        return Excel::download(new RrhhRelacionadosExport(), 'Rrhh_' . $local_datetime . '.xlsx');
    }

    public function getReporteVarones()
    {
        \Log::info("adasdasdasdas");
        $local_datetime = Carbon::now('America/Lima');
        $local_datetime = $local_datetime->format('Y-m-d H:i:s');
        return Excel::download(new RrhhPersonasVarones(), 'Rrhh_' . $local_datetime . '.xlsx');
    }
    public function getReportePersonas(Request $request)
    {
        \Log::info($request->id);
        \Log::info("adasdasdasdas");
        $local_datetime = Carbon::now('America/Lima');
        $local_datetime = $local_datetime->format('Y-m-d H:i:s');
        return Excel::download(new RrhhPersonasExport($request->id), 'Rrhh_' . $local_datetime . '.xlsx');
    }

    public function getReporteMujeres()
    {

        $local_datetime = Carbon::now('America/Lima');
        $local_datetime = $local_datetime->format('Y-m-d H:i:s');
        return Excel::download(new RrhhPersonasMujeres(), 'Rrhh_' . $local_datetime . '.xlsx');
    }
    //RrhhCargoLaboralExport

    public function getReporteCargoLaboral()
    {

        $local_datetime = Carbon::now('America/Lima');
        $local_datetime = $local_datetime->format('Y-m-d H:i:s');
        return Excel::download(new RrhhCargoLaboralExport(), 'Rrhh_' . $local_datetime . '.xlsx');
    }

    public function getReporteSoltero()
    {
        $local_datetime = Carbon::now('America/Lima');
        $local_datetime = $local_datetime->format('Y-m-d H:i:s');
        return Excel::download(new RrhhPersonaSoltero(), 'Rrhh_' . $local_datetime . '.xlsx');
    }

    public function getReporteCasados()
    {
        $local_datetime = Carbon::now('America/Lima');
        $local_datetime = $local_datetime->format('Y-m-d H:i:s');
        return Excel::download(new RrhhPersonaCasados(), 'Rrhh_' . $local_datetime . '.xlsx');
    }

    public function getReporteGrupoSanguineoB()
    {
        $local_datetime = Carbon::now('America/Lima');
        $local_datetime = $local_datetime->format('Y-m-d H:i:s');
        return Excel::download(new RrhhGrupoSanguineoB(), 'Rrhh_' . $local_datetime . '.xlsx');
    }

    public function getReporteGradosBachiller()
    {
        $local_datetime = Carbon::now('America/Lima');
        $local_datetime = $local_datetime->format('Y-m-d H:i:s');
        return Excel::download(new RrrhhGradosBachiller(), 'Rrhh_' . $local_datetime . '.xlsx');
    }

    public function getReporteDependenciaGeneral()
    {
        $local_datetime = Carbon::now('America/Lima');
        $local_datetime = $local_datetime->format('Y-m-d H:i:s');
        return Excel::download(new RrhhDependenciaGeneral(), 'Rrhh_' . $local_datetime . '.xlsx');
    }

    public function getReporteGerencialGrupoSanguineo()
    {
        $local_datetime = Carbon::now('America/Lima');
        $local_datetime = $local_datetime->format('Y-m-d H:i:s');
        return Excel::download(new RrhhGerencialGrupoSanguineo(), 'Rrhh_' . $local_datetime . '.xlsx');
    }

    public function exportGeneralPersona(Request $request)
    {
        return Excel::download(new RrhhGeneralPersona(
            $request->tipo_sexo,
            $request->tipo_estado_civil,
            $request->tipo_grupo_sanguineo
        ), 'generalPersona.xlsx');
    }
    public function exportGeneralGrados(Request $request)
    {
        return Excel::download(new RrhhGeneralGrados(
            $request->grado,
            $request->institucion,
            $request->tipo_institucion
        ), 'generalGrados.xlsx');
    }
    public function exportPersonaContador(Request $request)
    {
        return Excel::download(new RrhhPersonaContador($request->valor_maximo, $request->valor_minimo, $request->valor_amplitud), 'generalGrados.xlsx');
    }
    public function exportFamiliarPersonaContador(Request $request)
    {
        return Excel::download(new RrhhPersonaFamiliarContador($request->tipo_sexo, $request->tipo_estado_civil, $request->persona_titular), 'generalFamiliar.xlsx');
    }

    public function listarGeneralPersona(Request $request)
    {

        \Log::info($request);
        $query = \DB::table('personas')
            ->select(\DB::raw("row_number() OVER (ORDER BY nombres) idGenerado"), "nombres", "apellido_paterno", "apellido_materno", "nacionalidad", "sexo", "fecha_nacimiento", \DB::raw("(date(now())-fecha_nacimiento)/365 as edad"), "correo_institucional", "correo_principal", "estado_civil", "grupo_sanguineo")
            // ->where('personas.sexo','=',$request->tipo_sexo)
            ->when($request->tipo_sexo != 'NA', function ($q) use ($request) {
                return $q->where('personas.sexo', '=', $request->tipo_sexo);
            })
            ->when($request->tipo_estado_civil != 'NA', function ($q) use ($request) {
                return $q->where('personas.estado_civil', '=', $request->tipo_estado_civil);
            })
            ->when($request->tipo_grupo_sanguineo != 'NA', function ($q) use ($request) {
                return $q->where('personas.grupo_sanguineo', '=', $request->tipo_grupo_sanguineo);
            })
            ->when($request->signo != 'NA', function ($q) use ($request) {
                return $q->where(\DB::raw("(date(now())-fecha_nacimiento)/365"), $request->signo, $request->valor);
            })
            // ->where(\DB::raw("(date(now())-fecha_nacimiento)/365"), $request->signo,$request->valor)
            // ->where('personas.grupo_sanguineo',$request->tipo_grupo_sanguineo)
            ->get();
        \Log::info($query);
        if ($query) {
            return $query;
        } else {
            return [];
        }
    }

    public function listarGradoPersona(Request $request)
    {

        // SELECT personas.nombres , personas.apellido_paterno ,personas.apellido_materno , estudios.escuela_grado as descripcion_grado, grados.descripcion as grado,instituciones.descripcion as institucion, 
        // tipo_instituciones.descripcion as tipo_institucion, estudios.fecha_obtencion as fecha, estudios.validado_sunedu FROM personas
        // INNER JOIN estudios ON personas.id = estudios.persona_id
        // INNER JOIN grados ON estudios.grado_id = grados.id
        // INNER JOIN instituciones ON estudios.institucion_id = instituciones.id
        // INNER JOIN tipo_instituciones ON instituciones.tipo_institucion_id = tipo_instituciones.id

        $query = \DB::table('personas')
            ->join('estudios', 'personas.id', '=', 'estudios.persona_id')
            ->join('grados', 'estudios.grado_id', '=', 'grados.id')
            ->join('instituciones', 'estudios.institucion_id', '=', 'instituciones.id')
            ->join('tipo_instituciones', 'instituciones.tipo_institucion_id', '=', 'tipo_instituciones.id')
            ->select(
                \DB::raw("row_number() OVER (ORDER BY nombres) idGenerado"),
                \DB::raw("CONCAT(nombres,' ',apellido_paterno,' ',apellido_materno) as nombres_apellido"),
                "grados.descripcion as grado",
                "instituciones.descripcion as institucion",
                "tipo_instituciones.descripcion as tipo_institucion",
                "estudios.fecha_obtencion as fecha",
                "estudios.validado_sunedu as validado"
            )


            ->when($request->grado != 'NA', function ($q) use ($request) {
                return $q->where('grados.descripcion', '=', $request->grado);
            })
            ->when($request->institucion != 'NA', function ($q) use ($request) {
                return $q->where('instituciones.descripcion', '=', $request->institucion);
            })
            ->when($request->tipo_institucion != 'NA', function ($q) use ($request) {
                return $q->where('tipo_instituciones.descripcion', '=', $request->tipo_institucion);
            })->get();

        \Log::info($query);

        if ($query) {
            return $query;
        } else {
            return [];
        }
    }

    public function listarIdiomaPersona(Request $request)
    {

        //     SELECT personas.nombres,personas.apellido_paterno,personas.apellido_materno , info_idiomas.es_principal, info_idiomas.nivel_conversacion, 
        // info_idiomas.nivel_escritura, idiomas.descripcion FROM personas
        // INNER JOIN info_idiomas on personas.id = info_idiomas.persona_id
        // INNER JOIN idiomas on info_idiomas.id = idiomas.id

        $query = \DB::table('personas')
            ->join('info_idiomas', 'personas.id', '=', 'info_idiomas.persona_id')
            ->join('idiomas', 'info_idiomas.id', '=', 'idiomas.id')
            ->select(
                \DB::raw("row_number() OVER (ORDER BY nombres) idGenerado"),
                \DB::raw("CONCAT(nombres,' ',apellido_paterno,' ',apellido_materno) as nombres_apellido"),
                "info_idiomas.es_principal as idioma_principal",
                "info_idiomas.nivel_conversacion",
                "info_idiomas.nivel_escritura",
                "idiomas.descripcion as idioma"
            )
            ->when($request->nivel_conversacion != 'NA', function ($q) use ($request) {
                return $q->where('info_idiomas.nivel_conversacion', '=', $request->nivel_conversacion);
            })
            ->when($request->nivel_escritura != 'NA', function ($q) use ($request) {
                return $q->where('info_idiomas.nivel_escritura', '=', $request->nivel_escritura);
            })
            ->when($request->idioma != 'NA', function ($q) use ($request) {
                return $q->where('idiomas.descripcion', '=', $request->idioma);
            })
            ->get();

        \Log::info($query);

        if ($query) {
            return $query;
        } else {
            return [];
        }
    }


    public function listarVacunaPersona(Request $request)
    {


        // select nombres,info_vacunas.fecha_vacuna,info_vacunas.numero_dosis,info_vacunas.lugar_direccion ,tipo_vacunas.descripcion,info_vacunas.fabricante_lote
        // from personas
        // inner join info_vacunas on persona_id = info_vacunas.persona_id 
        // inner join tipo_vacunas on info_vacunas.persona_id = tipo_vacunas.id
        // ->when($request->direccion != 'NA', function ($q) use ($request) {
        //     return $q->where('info_vacunas.lugar_direccion', '=' ,$request->direccion);
        // })
        // ->when($request->fecha_vacuna != 'NA', function ($q) use ($request) {
        //         return $q->where('info_idiomas.nivel_conversacion', '=' ,$request->fecha_vacuna);
        // })
        $query = \DB::table('personas')
            ->join('info_vacunas', 'personas.id', '=', 'info_vacunas.persona_id')
            ->leftjoin('tipo_vacunas', 'info_vacunas.persona_id', '=', 'tipo_vacunas.id')
            ->select(\DB::raw("row_number() OVER (ORDER BY nombres) idGenerado"), \DB::raw("CONCAT(nombres,' ',apellido_paterno,' ',apellido_materno) as nombres_apellido"), "info_vacunas.fecha_vacuna", "info_vacunas.numero_dosis", "info_vacunas.lugar_direccion", "tipo_vacunas.descripcion", "info_vacunas.fabricante_lote")

            ->when($request->numero_dosis != 'NA', function ($q) use ($request) {
                return $q->where('info_vacunas.numero_dosis', '=', $request->numero_dosis);
            })
            ->when($request->tipo_vacuna != 'NA', function ($q) use ($request) {
                return $q->where('tipo_vacunas.descripcion', '=', $request->tipo_vacuna);
            })
            ->when($request->fabricante_vacuna != 'NA', function ($q) use ($request) {
                return $q->where('info_vacunas.fabricante_lote', '=', $request->fabricante_vacuna);
            })
            // ->groupBy('info_vacunas.fecha_vacuna')->first()
            ->get();

        \Log::info($query);

        if ($query) {
            return $query;
        } else {
            return [];
        }
    }

    public function listarHistorialMedico(Request $request)
    {


        // select nombres,info_medica.descripcion_examen,info_medica.fecha_examen,info_medica.fecha_inicio_descanso,info_medica.fecha_fin_descanso,info_medica.horas_descanso from personas
        // inner join info_medica on  personas.id = info_medica.id

        $query = \DB::table('personas')
            ->join('info_medica', 'personas.id', '=', 'info_medica.id')
            ->select(\DB::raw("row_number() OVER (ORDER BY nombres) idGenerado"), \DB::raw("CONCAT(nombres,' ',apellido_paterno,' ',apellido_materno) as nombres_apellido"), "info_medica.descripcion_examen", "info_medica.fecha_examen", "info_medica.fecha_inicio_descanso", "info_medica.fecha_fin_descanso", "info_medica.horas_descanso")

            ->when($request->fecha_examen != 'NA', function ($q) use ($request) {
                return $q->where('info_medica.fecha_examen', '=', $request->fecha_examen);
            })
            ->when($request->fecha_inicio_descanso != 'NA', function ($q) use ($request) {
                return $q->where('info_medica.fecha_inicio_descanso', '=', $request->fecha_inicio_descanso);
            })
            ->when($request->fecha_fin_descanso != 'NA', function ($q) use ($request) {
                return $q->where('info_medica.fecha_fin_descanso', '=', $request->fecha_fin_descanso);
            })
            // ->groupBy('info_vacunas.fecha_vacuna')->first()
            ->get();

        \Log::info($query);

        if ($query) {
            return $query;
        } else {
            return [];
        }
    }

    public function listarContadorPersona(Request $request)
    {

        $query2 = collect();
        $inicio = 0;
        $fin = 0;
        // \Log::info($request->valor_amplitud);
        // \Log::info($request->valor_maximo);
        // \Log::info($request->valor_minimo);
        $a = collect();
        $b = collect();
        $c = collect();
        $query3 = collect();
        for ($i = $request->valor_minimo; $i < $request->valor_maximo; $i = $i + $request->valor_amplitud) {

            // \Log::info($i);
            $query = \DB::table('personas')
                ->select("sexo", \DB::raw("count((date(now())-fecha_nacimiento)/365) as numero"))
                ->where(\DB::raw("(date(now())-fecha_nacimiento)/365"), ">=", $i)
                ->where(\DB::raw("(date(now())-fecha_nacimiento)/365"), "<=", $i + $request->valor_amplitud)
                ->groupBy('sexo')
                ->get();

            // \Log::info($query);

            //  \Log::info($query->count());
            $inicio = $i;
            $fin = $i + $request->valor_amplitud;

            if ($query->count() == 0) {
                \Log::info('vacio');
                $query2->push(["Femenino" => 0, "0" => 0, "1" => "[" . $inicio . ' , ' . $fin . "]"]);
            }

            if ($query->count() == 2) {
                //$query->put('numero', 0);
                // $query3->push('numero', 0);
                // $combinar = $query->combine(['George', 29]);
                // $query3= $query->concat(['valor'=>'numero','numero'=>0]);
                // \Log::info($query3);
            }

            // $query2->push($query);
            $s = 0;
            $a = collect([]);
            $b = collect([]);
            $c = collect([]);

            \Log::info($inicio);

            // $todo= strval("[".$inicio."]");
            // \Log::info($todo);
            foreach ($query as $key => $detalle) {

                if ($detalle->sexo == 'Femenino') {
                    $a = collect(['Femenino' => $detalle->numero]);
                } else if ($detalle->sexo == 'Masculino') {
                    $b = collect(['Masculino' => $detalle->numero]);
                    $c = collect(['Masculino' => "[" . $inicio . ' , ' . $fin . "]"]);
                    $b = $a->concat($b);
                    $c = $b->concat($c);

                    $query2->push($c);
                }
                // else {
                //     $c=collect(['Masculino'=> $detalle->numero]);
                //     $c = $b->concat($c);
                //     $query2->push($c); 
                // }

            }
        }

        // \Log::info($query2);
        //     \Log::info($query2[0]);

        \Log::info($query2);
        if ($query2) {
            return $query2;
        } else {
            return [];
        }
    }
    public function listarContadorDependenciaPersona(Request $request)
    {


        $query2 = collect([]);
        $query = \DB::table('personas')
            ->select("sexo", "ubicaciones.descripcion", "dependencias.nombre", "dependencias.acronimo", \DB::raw("count((date(now())-fecha_nacimiento)/365) as numero"), \DB::raw("SUM(COUNT(date_part('year',age( fecha_nacimiento )))) OVER (ORDER BY dependencias.nombre ASC) AS total"))
            ->join('rol_informacion_documento_legajos', 'personas.id', '=', 'rol_informacion_documento_legajos.persona_id')
            ->join('ubicaciones', 'rol_informacion_documento_legajos.ubicacion_id', '=', 'ubicaciones.id')
            ->join('dependencias', 'dependencias.id', '=', 'rol_informacion_documento_legajos.dependencia_id')
            ->join('informacion_roles', 'rol_informacion_documento_legajos.id', '=', 'informacion_roles.rol_informacion_documento_legajo_id')
            ->join(
                'tipo_trabajadores',
                'rol_informacion_documento_legajos.tipo_trabajador_id',
                '=',
                'tipo_trabajadores.id'
            )
            ->join(
                'condicion_trabajadores',
                'rol_informacion_documento_legajos.condicion_trabajador_id',
                '=',
                'condicion_trabajadores.id'
            )
            ->join(
                'categoria_trabajadores',
                'rol_informacion_documento_legajos.categoria_trabajador_id',
                '=',
                'categoria_trabajadores.id'
            )
            ->when($request->signo != 'NA', function ($q) use ($request) {
                return $q->where(\DB::raw("(date(now())-fecha_nacimiento)/365"), $request->signo, $request->valor);
            })
            ->when($request->tipo_dependencia != 'NA', function ($q) use ($request) {
                return $q->where(\DB::raw("dependencias.nombre"), '=', $request->tipo_dependencia);
            })
            ->when($request->tipo_dependencia_ubicacion != 'NA', function ($q) use ($request) {
                return $q->where(\DB::raw("ubicaciones.descripcion"), '=', $request->tipo_dependencia_ubicacion);
            })
            ->when($request->tipo_trabajador != 'NA', function ($q) use ($request) {
                return $q->where(\DB::raw("tipo_trabajadores.nombre"), '=', $request->tipo_trabajador);
            })
            ->when($request->condicion_trabajador != 'NA', function ($q) use ($request) {
                return $q->where(\DB::raw("condicion_trabajadores.nombre"), '=', $request->condicion_trabajador);
            })
            ->when($request->categoria_trabajador != 'NA', function ($q) use ($request) {
                return $q->where(\DB::raw("categoria_trabajadores.nombre"), '=', $request->categoria_trabajador);
            })
            // ->where(\DB::raw("(date(now())-fecha_nacimiento)/365"), $request->signo ,$request->valor)
            // ->where(\DB::raw("(date(now())-fecha_nacimiento)/365"), "<=" ,)
            ->groupBy('sexo')
            ->groupBy('ubicaciones.descripcion')
            ->groupBy('dependencias.nombre')
            // ->groupBy('tipo_trabajadores.nombre')
            // ->groupBy('condicion_trabajadores.nombre')
            // ->groupBy('categoria_trabajadores.nombre')
            ->groupBy('dependencias.acronimo')
            ->get();






        \Log::info($query);
        $counted = $query->countBy(function ($detalle) {
            return $detalle->nombre;
        });

        //  \Log::info($counted->all());
        //  $contador = Arr::get($counted, 'DPTO ACAD. CIRUGIA');
        $i = -1;
        foreach ($query as $key => $detalle) {
            $contador = Arr::get($counted, $detalle->nombre);
            if ($contador == 2) {
                $i++;
                if ($i == 0) {
                    $query2->push($detalle);
                }
                if ($i == 1) {
                    // $x = (object) array('sexo'=>$detalle->sexo,
                    //                     'nombre'=>'', 
                    //                     'acronimo'=>$detalle->acronimo,
                    //                     'numero'=>$detalle->numero,
                    //                     'total'=>$detalle->total);
                    $query2->push($detalle);
                    // $query2=$query2->merge([$detalle->nombre => '']);
                    $i = -1;
                }
            } else {
                if ($detalle->sexo == 'Masculino') {
                    $query2->push($detalle);
                    $x = (object) array(
                        'sexo' => 'Femenino',
                        'descripcion' => $detalle->descripcion,
                        'nombre' => $detalle->nombre,
                        'acronimo' => $detalle->acronimo,
                        'numero' => 0,
                        'total' => $detalle->total
                    );
                    $query2->push($x);
                }
                if ($detalle->sexo == 'Femenino') {

                    $x = (object) array(
                        'sexo' => 'Masculino',
                        'descripcion' => $detalle->descripcion,
                        'nombre' => $detalle->nombre,
                        'acronimo' => $detalle->acronimo,
                        'numero' => 0,
                        'total' => $detalle->total
                    );
                    $query2->push($x);
                    $query2->push($detalle);
                }
            }
        }

        // \Log::info($counted);

        if ($query2) {
            return $query2;
        } else {
            return [];
        }
    }


    public function listarDependenciaPersonas(Request $request)
    {
        $query4 = \DB::table('personas')
            ->select("personas.nombres", "personas.apellido_paterno", "personas.apellido_materno", "sexo", "ubicaciones.descripcion", "dependencias.nombre", "dependencias.acronimo", "dependencias.acronimo", \DB::raw("(date(now())-fecha_nacimiento)/365 as edad"))
            ->join('rol_informacion_documento_legajos', 'personas.id', '=', 'rol_informacion_documento_legajos.persona_id')
            ->join('ubicaciones', 'rol_informacion_documento_legajos.ubicacion_id', '=', 'ubicaciones.id')
            ->join('dependencias', 'dependencias.id', '=', 'rol_informacion_documento_legajos.dependencia_id')
            ->join('informacion_roles', 'rol_informacion_documento_legajos.id', '=', 'informacion_roles.rol_informacion_documento_legajo_id')
            ->when($request->signo != 'NA', function ($q) use ($request) {
                return $q->where(\DB::raw("(date(now())-fecha_nacimiento)/365"), $request->signo, $request->valor);
            })
            ->when($request->tipo_dependencia != 'NA', function ($q) use ($request) {
                return $q->where(\DB::raw("dependencias.nombre"), '=', $request->tipo_dependencia);
            })
            ->when($request->tipo_dependencia_ubicacion != 'NA', function ($q) use ($request) {
                return $q->where(\DB::raw("ubicaciones.descripcion"), '=', $request->tipo_dependencia_ubicacion);
            })
            ->where('personas.sexo', '=', $request->sexo)
            ->get();
        if ($query4) {
            return $query4;
        } else {
            return [];
        }
    }

    public function getReporteListarNoDefinidos()
    {

        // select sexo ,Count (personas.id) as numero from personas
        // inner join rol_informacion_documento_legajos on personas.id = rol_informacion_documento_legajos.persona_id
        // where rol_informacion_documento_legajos.dependencia_id is null 
        // group by sexo

        // select sexo ,Count (personas.id) as numero from personas
        // inner join rol_informacion_documento_legajos on personas.id = rol_informacion_documento_legajos.persona_id
        // where rol_informacion_documento_legajos.ubicacion_id is null 
        // group by sexo

        // select sexo ,Count (personas.id) as numero from personas
        // inner join rol_informacion_documento_legajos on personas.id = rol_informacion_documento_legajos.persona_id
        // where rol_informacion_documento_legajos.categoria_trabajador_id is null 
        // group by sexo
        $lista = collect([]);
        $query1 = \DB::table('personas')
            ->select("sexo", \DB::raw("Count (personas.id) as numero"))
            ->join('rol_informacion_documento_legajos', 'personas.id', '=', 'rol_informacion_documento_legajos.persona_id')
            ->whereNull('rol_informacion_documento_legajos.dependencia_id')
            ->groupBy('sexo')
            ->get();
        $query2 = \DB::table('personas')
            ->select("sexo", \DB::raw("Count (personas.id) as numero"))
            ->join('rol_informacion_documento_legajos', 'personas.id', '=', 'rol_informacion_documento_legajos.persona_id')
            ->whereNull('rol_informacion_documento_legajos.ubicacion_id')
            ->groupBy('sexo')
            ->get();
        $query3 = \DB::table('personas')
            ->select("sexo", \DB::raw("Count (personas.id) as numero"))
            ->join('rol_informacion_documento_legajos', 'personas.id', '=', 'rol_informacion_documento_legajos.persona_id')
            ->whereNull('rol_informacion_documento_legajos.categoria_trabajador_id')
            ->groupBy('sexo')
            ->get();

        $query4 = \DB::table('personas')
            ->select("personas.sexo", \DB::raw("Count (personas.id) as numero"))
            ->leftjoin('rol_informacion_documento_legajos', 'rol_informacion_documento_legajos.persona_id', '=', 'personas.id')
            ->whereNull('rol_informacion_documento_legajos.id')
            ->groupBy('personas.sexo')
            ->get();

        $query5 = \DB::table('personas')
            ->select("personas.sexo", \DB::raw("Count (personas.id) as numero"))
            ->leftjoin('familiares', 'familiares.titular_persona_id', '=', 'personas.id')
            ->whereNull('familiares.id')
            ->groupBy('personas.sexo')
            ->get();

        $query6 = \DB::table('personas')
            ->select("personas.sexo", \DB::raw("Count (personas.id) as numero"))
            ->groupBy('personas.sexo')
            ->get();



        // select personas.sexo ,Count (personas.id) as numero from personas
        // group by personas.sexo


        // select personas.sexo ,Count (personas.id) as numero from personas
        // left join rol_informacion_documento_legajos on rol_informacion_documento_legajos.persona_id = personas.id
        // WHERE rol_informacion_documento_legajos.id is null
        // group by personas.sexo



        foreach ($query1 as $key => $detalle) {
            // $lista->push($detalle);
            $x = (object) array(
                'sexo' => $detalle->sexo,
                'numero' => $detalle->numero,
                'nombre' => 'dependencia'
            );
            $lista->push($x);
        }
        // $x = (object) array('nombre'=>'dependencia');
        // $lista->push($x);
        foreach ($query2 as $key => $detalle) {
            // $lista->push($detalle);
            $x = (object) array(
                'sexo' => $detalle->sexo,
                'numero' => $detalle->numero,
                'nombre' => 'ubicacion'
            );
            $lista->push($x);
            // $x = (object) array($detalle->sexo=>$detalle->numero);
            // $lista->push($x);
        }
        // $x = (object) array('nombre'=>'ubicacion');
        // $lista->push($x);
        foreach ($query3 as $key => $detalle) {
            // $lista->push($detalle);
            $x = (object) array(
                'sexo' => $detalle->sexo,
                'numero' => $detalle->numero,
                'nombre' => 'categoria_trabajador'
            );
            $lista->push($x);
            // $x = (object) array($detalle->sexo=>$detalle->numero);
            // $lista->push($x);
        }

        foreach ($query4 as $key => $detalle) {
            // $lista->push($detalle);
            $x = (object) array(
                'sexo' => $detalle->sexo,
                'numero' => $detalle->numero,
                'nombre' => 'Familiares'
            );
            $lista->push($x);
            // $x = (object) array($detalle->sexo=>$detalle->numero);
            // $lista->push($x);
        }

        foreach ($query5 as $key => $detalle) {
            // $lista->push($detalle);
            $x = (object) array(
                'sexo' => $detalle->sexo,
                'numero' => $detalle->numero,
                'nombre' => 'Familiares'
            );
            $lista->push($x);
            // $x = (object) array($detalle->sexo=>$detalle->numero);
            // $lista->push($x);
        }

        foreach ($query6 as $key => $detalle) {
            // $lista->push($detalle);
            $x = (object) array(
                'sexo' => $detalle->sexo,
                'numero' => $detalle->numero,
                'nombre' => 'Familiares'
            );
            $lista->push($x);
            // $x = (object) array($detalle->sexo=>$detalle->numero);
            // $lista->push($x);
        }
        // $x = (object) array('nombre'=>'categoria_trabajador');
        // $lista->push($x);

        \Log::info($lista);
        if ($lista) {
            return $lista;
        } else {
            return [];
        }
    }

    public function getReporteListaCargaFamiliar(Request $request)
    {
        \Log::info("La familia" . $request->persona_titular);
        $lista_familiar = \DB::table('personas as p1')
            ->join('familiares as f', 'p1.id', '=', 'f.titular_persona_id')
            ->join('personas as p2', 'f.familiar_persona_id', '=', 'p2.id')
            ->select('p1.id', 'p1.nombres as Titular', 'p2.nombres as familiar', 'p2.apellido_paterno', 'p2.apellido_materno', 'p2.sexo', 'p2.estado_civil')
            ->when($request->tipo_sexo != 'NA', function ($q) use ($request) {
                return $q->where('p2.sexo', '=', $request->tipo_sexo);
            })
            ->when($request->tipo_estado_civil != 'NA', function ($q) use ($request) {
                return $q->where('p2.estado_civil', '=', $request->tipo_estado_civil);
            })
            ->when($request->persona_titular != 'NA', function ($q) use ($request) {
                return $q->where('p1.id', '=', $request->persona_titular);
            })
            ->get();
        \Log::info("Mi carga Familiar es :" . $lista_familiar);
        return $lista_familiar;
    }

    public function getReporteListarNoRegistrados(Request $request)
    {
        //  \Log::info("AQUII2");
        //  $listaTemp=collect([]);
        //  $personal= new Persona();
        //  $temporal = TemporalPersona::select('id','dni','correo')->get();
        //  $temporal_persona = Persona::select('*')->get();

        //  Actualizar los documentos de Identidad :::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::
        //  $temporal_documento = DocumentoIdentidad::select('*')
        //  ->where("numero_documento","45634296")               
        //  ->get();
        //  try{
        //      foreach ($temporal_documento  as $key => $detalle) {

        //         $users   = Http ::get('https://apiperu.dev/api/dni/'.$detalle->numero_documento.'?api_token=cead8aaca89d237f5f2c0dc3c844b0df13146051e15fbb2fc883fcc79069290f');

        //         if($users['success']){
        //             $apellidos_completo = explode(",", $users['data']['nombre_completo'])[0];
        //             $nombre_completo = explode(",",$users['data']['nombre_completo'])[1];

        //             $temporal_persona = Persona::select('personas.*')
        //             ->join("documento_identidades","personas.id","documento_identidades.persona_id") 
        //             ->where('documento_identidades.numero_documento','=',$detalle->numero_documento)
        //             ->first();

        //             \Log::info("Numero DNI :".$users['data']['numero']);
        //             \Log::info("Antes :".$temporal_persona);
        //             $temporal_persona->nombres = ltrim($nombre_completo);
        //             $temporal_persona->apellido_paterno = ltrim(explode(" ",$apellidos_completo)[0]);
        //             $temporal_persona->apellido_materno = ltrim(explode(" ",$apellidos_completo)[1]);
        //             $temporal_persona->update();
        //             \Log::info("Actualizado :".$temporal_persona);
        //             \Log::info("Actualizado");
        //         }else{

        //             \Log::info("DNI no encontrado".$detalle->numero_documento);
        //         }


        //      }
        //   }catch(\Exception $e){

        //   }

        // ACTUALIZAR LOS NOMBRES , APELLIDOS y DNIs ::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::
        // $temp_data_info = DataInfo::select('*')
        // ->get();                    
        //  try{

        //     $array = array("ND");
        //     \Log::Info($array[0]);
        //      foreach ($temp_data_info  as $key => $detalle) {
        //         if(!DocumentoIdentidad::select('*')->where("numero_documento", $detalle->documento_identidad)->first()){
        //             \Log::info("ENTRO");
        //             $personal= new Persona();
        //             $personal->nombres = $detalle->nombres;
        //             $personal->apellido_paterno = $detalle->apellido_paterno;
        //             $personal->apellido_materno = $detalle->apellido_materno;
        //             $personal->sexo = $array[0];
        //             $personal->estado_civil = $array[0];                        
        //             if($personal->save()){
        //                 $documento = new DocumentoIdentidad();
        //                 $documento->persona_id = $personal->id;
        //                 $documento->tipo_documento_id = 1;
        //                 $documento->numero_documento = $detalle->documento_identidad;
        //                 $documento->es_principal = true;
        //                 $documento->save();
        //                 \Log::info("Completado");
        //             }
        //         }
        //     }
        //   }catch(\Exception $e){
        //   }



        // ACTUALIZAR LOS CORREOS UNSA ::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::

        // $temp_data_personas = DataInfo::select('*')->get();                    

        //  try{
        //      foreach ($temp_data_personas  as $key => $detalle) {
        //         // select personas.* from personas
        //         //     inner join documento_identidades on  documento_identidades.persona_id = personas.id
        //         //     where documento_identidades.numero_documento ='29281201'
        //         // \Log::Info($detalle->nombres);
        //         $temporal_persona = Persona::select('personas.*')
        //         ->join('documento_identidades', 'documento_identidades.persona_id', '=','personas.id')
        //         ->where("documento_identidades.numero_documento",$detalle->documento_identidad)->first();
        //         // \Log::Info($temporal_persona);
        //         if($temporal_persona){
        //             $temporal_persona->correo_institucional = $detalle->correo_institucional;
        //             $temporal_persona->save();
        //             \Log::Info($temporal_persona);
        //         }
        //     }
        //   }catch(\Exception $e){
        //   }

        // // INSERTAR LOS CARGO DE TRABAJADOR ::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::

        // $temp_data_personas = DataInfo::select('*')->get();                    

        //  try{
        //      foreach ($temp_data_personas  as $key => $detalle) {
        //         $temporal_persona = DocumentoIdentidad::select('persona_id')->where('numero_documento','=',$detalle->documento_identidad)->first();
        //         if($temporal_persona){       
        //             try{
        //                 $rolinformacion = new RolInformacionDocumentoLegajo();
        //                 $rolinformacion->codigo='COD';
        //                 $rolinformacion->estado='A';
        //                 $rolinformacion->persona_id=$temporal_persona->persona_id;
        //                 $rolinformacion->tipo_trabajador_id = 1;
        //                 $condicion = CondicionTrabajador::select('id')->where('nombre','=',$detalle->condicion_usuario)->first();
        //                 $rolinformacion->condicion_trabajador_id =$condicion->id;
        //                 if($rolinformacion->condicion_trabajador_id == 1){
        //                     $rolinformacion->categoria_trabajador_id = 1;
        //                 }else if($rolinformacion->condicion_trabajador_id == 2){
        //                     $rolinformacion->categoria_trabajador_id = 30;
        //                 }else if($rolinformacion->condicion_trabajador_id == 3){
        //                     $rolinformacion->categoria_trabajador_id = 31;
        //                 }
        //                 $rolinformacion->tipo_puesto_laboral_id = 2;
        //                 $dependencia = Dependencia::select('id')->where('nombre','=',$detalle->dependencia_usuario)->first();
        //                 $rolinformacion->dependencia_id =$dependencia->id;
        //                 $ubicacion =Ubicacion::select('id')->where('nombre','=',$detalle->categoria_usuario)->first();
        //                 $rolinformacion->ubicacion_id = $ubicacion->id;
        //                 $rolinformacion->ley_id=1;
        //                 $rolinformacion->save();
        //                 \Log::info($rolinformacion);
        //             }catch(\Exception $e){
        //                 \Log::warning($e->getMessage().$detalle);
        //             }
        //         }


        //     }
        //   }catch(\Exception $e){
        //   }

        // // INSERTAR LOS ROL Administrador ::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::

        // $temp_data_personas = RolInformacionDocumentoLegajo::select('*')->where('tipo_trabajador_id',1)->get();                    


        //     foreach ($temp_data_personas  as $key => $detalle) {
        //         // \Log::info($detalle);
        //         $patrimonio = PatrimonioConceptoInformacionRol::select('id')->where('rol_informacion_documento_legajo_id','=',$detalle->id)->first();
        //        if(!$patrimonio){       
        //            try{
        //                $patri = new PatrimonioConceptoInformacionRol();
        //                $patri->rol_informacion_documento_legajo_id=$detalle->id;
        //                $patri->flag = true;
        //                $patri->patrimonio_concepto_id=1;
        //                $patri->save();
        //                \Log::info($patri);
        //            }catch(\Exception $e){
        //                \Log::warning($e->getMessage().$detalle);
        //            }
        //        }
        //    }


        //   // INSERTAR LOS CARGO DE TRABAJADOR ::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::

        // $temp_data_personas = DataInfo::select('*')->where('tipo','Docente')->get();                    

        //  try{
        //      foreach ($temp_data_personas  as $key => $detalle) {
        //         $temporal_persona = DocumentoIdentidad::select('persona_id')->where('numero_documento','=',$detalle->documento_identidad)->first();
        //         if($temporal_persona){       
        //             try{
        //                 $rolinformacion = new RolInformacionDocumentoLegajo();
        //                 $rolinformacion->codigo='COD'.$temporal_persona->persona_id;
        //                 $rolinformacion->tipo_puesto_laboral_id = 27;
        //                 $rolinformacion->tipo_trabajador_id = 2;
        //                 $rolinformacion->estado='A';
        //                 $rolinformacion->persona_id=$temporal_persona->persona_id;
        //                 $condicion = CondicionTrabajador::select('id')->where('nombre','=',$detalle->condicion_usuario)->first();
        //                 $rolinformacion->condicion_trabajador_id =$condicion->id;
        //                 $categoria = CategoriaTrabajador::select('id')->where('nombre','=',$detalle->categoria_usuario)->first();
        //                 $rolinformacion->categoria_trabajador_id = $categoria->id;
        //                 $rolinformacion->dependencia_id =389;
        //                 $rolinformacion->ubicacion_id = 5;
        //                 $rolinformacion->ley_id=1;
        //                 // $rolinformacion->save();
        //                 if($rolinformacion->save()){
        //                     $patri = new PatrimonioConceptoInformacionRol();
        //                     $patri->rol_informacion_documento_legajo_id=$rolinformacion->id;
        //                     $patri->flag = true;
        //                     $patri->patrimonio_concepto_id=1;
        //                     $patri->save();
        //                     $informacion = new InformacionRol();
        //                     $informacion->horas_semanales =  $detalle->correo_institucional;
        //                     $informacion->fecha_inicio = $detalle->fecha_inicio;
        //                     $informacion->fecha_fin = "19/01/2023";
        //                     $informacion->observacion="detalle observación";
        //                     $informacion->rol_informacion_documento_legajo_id = $rolinformacion->id;
        //                     $informacion->save();
        //                 }

        //                 \Log::info($rolinformacion);
        //                 \Log::info($patri);
        //                 \Log::info($informacion);
        //             }catch(\Exception $e){
        //                 \Log::warning($e->getMessage().$detalle);
        //             }
        //         }


        //     }
        //   }catch(\Exception $e){
        //   }


    }

    public function getReporteConveniosCoordinadores()
    {
    }

    public function getCountToAllValidacionesByType($formulario_validacion_tipo_id)
    {
        $validaciones = Validacion::select('tipo_estado', DB::raw('COUNT(*) as total'))
            ->where('formulario_validacion_tipo_id', $formulario_validacion_tipo_id)
            ->groupBy('tipo_estado')
            ->get();
        $count_validaciones = [
            "NUEVO" => 0,
            "PRIMERA ATENCION" => 0,
            "OBSERVADO" => 0,
            "CORREGIDO" => 0,
            "FINALIZADO" => 0,
            "MODIFICADO" => 0,
        ];
        foreach ($validaciones as $validacion) {
            $count_validaciones[$validacion->tipo_estado] = $validacion->total;
        }
        $respuesta = [
            "labels" => array_keys($count_validaciones),
            "data" => array_values($count_validaciones),
        ];
        return $respuesta;
    }
}

class MyClass
{
    /* métodos y/o atributos */
}
