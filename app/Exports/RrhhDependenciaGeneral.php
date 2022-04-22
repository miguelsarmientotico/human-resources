<?php

namespace App\Exports;

use App\Models\Idioma;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class RrhhDependenciaGeneral implements FromCollection, WithHeadings
{
//     SELECT personas.nombres, personas.apellido_materno, personas.apellido_paterno , 
// informacion_roles.codigo, informacion_roles.estado, informacion_roles.horas_semanales, informacion_roles.observacion,
// cargo_laborales.nombre as cargo_laboral,
// dependencias.nombre as dependencia
// from rol_informacion_documento_legajos
// INNER JOIN personas ON personas.id = rol_informacion_documento_legajos.persona_id
// INNER JOIN informacion_roles ON informacion_roles.rol_informacion_documento_legajo_id = rol_informacion_documento_legajos.id
// INNER JOIN cargo_laborales ON cargo_laborales.id = informacion_roles.cargo_laboral_id
// INNER JOIN dependencias ON dependencias.id = cargo_laborales.dependencia_id

    public function collection()
    {
        $query=\DB::table('rol_informacion_documento_legajos')
        ->select("personas.nombres","personas.apellido_paterno","personas.apellido_materno","informacion_roles.codigo","informacion_roles.estado","informacion_roles.horas_semanales","informacion_roles.observacion","cargo_laborales.nombre as cargo_laboral","dependencias.nombre as dependencia")
        ->join('personas', 'personas.id', '=', 'rol_informacion_documento_legajos.persona_id')
        ->join('informacion_roles', 'informacion_roles.rol_informacion_documento_legajo_id', '=', 'rol_informacion_documento_legajos.id')
        ->join('cargo_laborales', 'cargo_laborales.id', '=', 'informacion_roles.cargo_laboral_id')
        ->join('dependencias', 'dependencias.id', '=', 'cargo_laborales.dependencia_id')

        ->get();  
        return $query;
    }

    public function headings(): array
    {
        return [
            "Nombre",
            "Apellido Paterno",
            "Apellido Materno",
            "Codigo",
            "Estado",
            "Horas Semanales",
            "Observacion",
            "Cargo Laboral",
            "Cargo Dependencia"
        ];
    }
}
