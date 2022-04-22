<?php

namespace App\Exports;

use App\Models\Idioma;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class RrhhCargoLaboralExport implements FromCollection, WithHeadings
{

// select personas.nombres, personas.apellido_paterno,personas.apellido_materno, informacion_roles.codigo,informacion_roles.horas_semanales, informacion_roles.observacion,cargo_laborales.nombre as cargo_laboral,dependencias.nombre as dependencia, tipo_categorias.descripcion  from personas
// inner join rol_informacion_documento_legajos on personas.id = rol_informacion_documento_legajos.persona_id
// inner join informacion_roles on rol_informacion_documento_legajos.id = informacion_roles.rol_informacion_documento_legajo_id
// inner join cargo_laborales on cargo_laborales.id = informacion_roles.cargo_laboral_id
// inner join dependencias on dependencias.id = cargo_laborales.dependencia_id
// inner join tipo_categorias on tipo_categorias.id = informacion_roles.tipo_categoria_id
    public function collection()
    {
        $query=\DB::table('personas')
        ->join('rol_informacion_documento_legajos', 'personas.id', '=', 'rol_informacion_documento_legajos.persona_id')
        ->join('informacion_roles', 'rol_informacion_documento_legajos.id', '=', 'informacion_roles.rol_informacion_documento_legajo_id')
        ->join('cargo_laborales', 'cargo_laborales.id', '=', 'informacion_roles.cargo_laboral_id')
        ->join('dependencias', 'dependencias.id', '=', 'cargo_laborales.dependencia_id')
        ->join('tipo_categorias', 'tipo_categorias.id', '=', 'informacion_roles.tipo_categoria_id')
        ->select("personas.nombres","personas.apellido_paterno","personas.apellido_materno","informacion_roles.codigo","informacion_roles.horas_semanales","informacion_roles.observacion","cargo_laborales.nombre as cargo_laboral","dependencias.nombre as dependencia","tipo_categorias.descripcion")->get();  

        return $query;
    }

    public function headings(): array
    {
        return [
            "Nombre",
            "Apellido Paterno",
            "Apellido Materno",
            "Codigo",
            "Hora Semanales",
            "Observación",
            "Cargo Laboral",
            "Dependencia",
            "Descripción Categoria",

        ];
    }
}
