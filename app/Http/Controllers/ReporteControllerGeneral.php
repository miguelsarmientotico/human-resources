<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;



use Inertia\Inertia;
use Carbon\Carbon;
use App\Models\User;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\RrhhRelacionadosExport;
use App\Exports\RrhhPersonasVarones;
use App\Exports\RrhhPersonasMujeres;
use App\Exports\RrhhCargoLaboralExport;
use App\Exports\RrhhPersonaSoltero;
use App\Exports\RrhhPersonaCasados;
use App\Exports\RrhhGrupoSanguineoB;
use App\Exports\RrrhhGradosBachiller;
use App\Exports\RrhhDependenciaGeneral;
use App\Exports\RrhhGerencialGrupoSanguineo;
use App\Exports\RrhhGeneralPersona;


class ReporteControllerGeneral extends Controller
{
    public function showDashboard()
    {
        
    }

    public function index()
    {
        return Inertia::render('Escalafon/Reportes/ListaReportes');
    }

    public function getReporteRecursosHumanosRelacionados() 
    {
     
        $local_datetime = Carbon::now('America/Lima');
        $local_datetime = $local_datetime->format('Y-m-d H:i:s');
        return Excel::download(new RrhhRelacionadosExport(), 'Rrhh_'.$local_datetime.'.xlsx');

    }

    public function getReporteVarones() 
    {
     
        $local_datetime = Carbon::now('America/Lima');
        $local_datetime = $local_datetime->format('Y-m-d H:i:s');
        return Excel::download(new RrhhPersonasVarones(), 'Rrhh_'.$local_datetime.'.xlsx');

    }

    public function getReporteMujeres() 
    {
     
        $local_datetime = Carbon::now('America/Lima');
        $local_datetime = $local_datetime->format('Y-m-d H:i:s');
        return Excel::download(new RrhhPersonasMujeres(), 'Rrhh_'.$local_datetime.'.xlsx');

    }
    //RrhhCargoLaboralExport

    public function getReporteCargoLaboral() 
    {
     
        $local_datetime = Carbon::now('America/Lima');
        $local_datetime = $local_datetime->format('Y-m-d H:i:s');
        return Excel::download(new RrhhCargoLaboralExport(), 'Rrhh_'.$local_datetime.'.xlsx');

    }

    public function getReporteSoltero() 
    {
        $local_datetime = Carbon::now('America/Lima');
        $local_datetime = $local_datetime->format('Y-m-d H:i:s');
        return Excel::download(new RrhhPersonaSoltero(), 'Rrhh_'.$local_datetime.'.xlsx');
    }

    public function getReporteCasados() 
    {
        $local_datetime = Carbon::now('America/Lima');
        $local_datetime = $local_datetime->format('Y-m-d H:i:s');
        return Excel::download(new RrhhPersonaCasados(), 'Rrhh_'.$local_datetime.'.xlsx');
    }

    public function getReporteGrupoSanguineoB() 
    {
        $local_datetime = Carbon::now('America/Lima');
        $local_datetime = $local_datetime->format('Y-m-d H:i:s');
        return Excel::download(new RrhhGrupoSanguineoB(), 'Rrhh_'.$local_datetime.'.xlsx');
    }

    public function getReporteGradosBachiller() 
    {
        $local_datetime = Carbon::now('America/Lima');
        $local_datetime = $local_datetime->format('Y-m-d H:i:s');
        return Excel::download(new RrrhhGradosBachiller(), 'Rrhh_'.$local_datetime.'.xlsx');
    }

    public function getReporteDependenciaGeneral() 
    {
        $local_datetime = Carbon::now('America/Lima');
        $local_datetime = $local_datetime->format('Y-m-d H:i:s');
        return Excel::download(new RrhhDependenciaGeneral(), 'Rrhh_'.$local_datetime.'.xlsx');
    }

    public function getReporteGerencialGrupoSanguineo() 
    {
        $local_datetime = Carbon::now('America/Lima');
        $local_datetime = $local_datetime->format('Y-m-d H:i:s');
        return Excel::download(new RrhhGerencialGrupoSanguineo(), 'Rrhh_'.$local_datetime.'.xlsx');
    }
    
    public function exportGeneralPersona(Request $request)
    {
        return Excel::download(new RrhhGeneralPersona( $request->tipo_sexo,$request->tipo_estado_civil,$request->tipo_grupo_sanguineo
    ), 'generalPersona.xlsx');
    }
    public function listarGeneralPersona(Request $request)
    {
      
        \Log::info($request);
        $query=\DB::table('personas')
        ->select(\DB::raw("row_number() OVER (ORDER BY nombres) idGenerado"),"nombres","apellido_paterno","apellido_materno","nacionalidad","sexo","fecha_nacimiento","correo_institucional","correo_principal","estado_civil","grupo_sanguineo")
        // ->where('personas.sexo','=',$request->tipo_sexo)
        ->when($request->tipo_sexo != 'NA', function ($q) use ($request) {
            return $q->where('personas.sexo', '=' ,$request->tipo_sexo);
        })
        ->when($request->tipo_estado_civil != 'NA', function ($q) use ($request) {
            return $q->where('personas.estado_civil', '=' ,$request->tipo_estado_civil);
        })
        ->when($request->tipo_grupo_sanguineo != 'NA', function ($q) use ($request) {
            return $q->where('personas.grupo_sanguineo', '=' ,$request->tipo_grupo_sanguineo);
        })
        // ->where('personas.estado_civil',$request->tipo_estado_civil)
        // ->where('personas.grupo_sanguineo',$request->tipo_grupo_sanguineo)
        ->get();
        \Log::info($query);  
        if ($query){
            return $query;
        }
        else{
            return [];
        }
  
    }

    public function listarGradoPersona(Request $request){

        // SELECT personas.nombres , personas.apellido_paterno ,personas.apellido_materno , estudios.escuela_grado as descripcion_grado, grados.descripcion as grado,instituciones.descripcion as institucion, 
        // tipo_instituciones.descripcion as tipo_institucion, estudios.fecha_obtencion as fecha, estudios.validado_sunedu FROM personas
        // INNER JOIN estudios ON personas.id = estudios.persona_id
        // INNER JOIN grados ON estudios.grado_id = grados.id
        // INNER JOIN instituciones ON estudios.institucion_id = instituciones.id
        // INNER JOIN tipo_instituciones ON instituciones.tipo_institucion_id = tipo_instituciones.id
        \Log::info($request);
        $query=\DB::table('personas')
        ->join('estudios', 'personas.id', '=', 'estudios.persona_id')
        ->join('grados', 'estudios.grado_id', '=', 'grados.id')
        ->join('instituciones', 'estudios.institucion_id', '=', 'instituciones.id')
        ->join('tipo_instituciones', 'instituciones.tipo_institucion_id', '=', 'tipo_instituciones.id')
        ->select(\DB::raw("row_number() OVER (ORDER BY nombres) idGenerado"),"nombres","apellido_paterno","apellido_materno","grados.descripcion as grado","instituciones.descripcion as institucion",
        "tipo_instituciones.descripcion as tipo_institucion","estudios.fecha_obtencion as fecha","estudios.validado_sunedu as validado")
        ->when($request->grado != 'NA', function ($q) use ($request) {
                     return $q->where('grados.descripcion', '=' ,$request->grado);
            })
    //     ->when($request->grado != 'undefined', function ($q) use ($request) {
    //             return $q->where('grados.descripcion', '=' ,$request->grado);
    //    })


        // ->when($request->institucion != 'NA', function ($q) use ($request) {
//     return $q->where('instituciones.descripcion', '=' ,$request->institucion);
// $query=\DB::table('personas')
// ->join('estudios', 'personas.id', '=', 'estudios.persona_id')
// ->join('grados', 'estudios.grado_id', '=', 'grados.id')
// ->join('instituciones', 'estudios.institucion_id', '=', 'instituciones.id')
// ->join('tipo_instituciones', 'instituciones.tipo_institucion_id', '=', 'tipo_instituciones.id')
// ->select("persona.nombres")

// ->when($request->institucion != 'NA', function ($q) use ($request) {
//     return $q->where('instituciones.descripcion', '=' ,$request->institucion);
// })
// ->when($request->tipo_institucion != 'NA', function ($q) use ($request) {
//     return $q->where('tipo_instituciones.descripcion', '=' ,$request->tipo_institucion);
// })
// ->when($request->fecha_obtencion != 'NA', function ($q) use ($request) {
//     return $q->where('estudios.fecha_obtencion', '=' ,$request->fecha_obtencion);
// })
->get();
if ($query){
    return $query;
}
else{
    return [];
}


}



    public function getReporteConveniosCoordinadores()
    {
       
       
    }
}
