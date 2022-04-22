<?php

namespace App\Exports;

use App\Models\Idioma;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class RrrhhGradosBachiller implements FromCollection, WithHeadings
{


//     select personas.nombres , personas.apellido_materno ,personas.apellido_materno , personas.nacionalidad , personas.sexo ,personas.fecha_nacimiento ,
// personas.correo_institucional ,personas.correo_principal , personas.telefono ,personas.celular ,personas.celular ,personas.estado_civil,personas.grupo_sanguineo 
// ,estudios.escuela_grado , estudios.fecha_obtencion , grados.descripcion from personas 
// inner join estudios on personas.id = estudios.persona_id
// inner join grados on estudios.grado_id = grados.id
// where grados.descripcion = 'BACHILLER'

    public function collection()
    {
        $query=\DB::table('personas')
        ->join('estudios', 'personas.id', '=', 'estudios.persona_id')
        ->join('grados', 'estudios.grado_id', '=', 'grados.id')
        ->select("personas.nombres","personas.apellido_materno","personas.apellido_materno","personas.nacionalidad","personas.sexo","personas.fecha_nacimiento","personas.correo_institucional","personas.correo_principal","personas.telefono","personas.celular",
        "personas.estado_civil","personas.grupo_sanguineo","estudios.escuela_grado","estudios.fecha_obtencion","grados.descripcion")
        ->where('grados.descripcion','=','BACHILLER')
        ->get();  

        return $query;
    }

    public function headings(): array
    {
        return [
            "Nombre",
            "Apellido Materno",
            "Apellido Paterno",
            "Nacionalidad",
            "Sexo",
            "Fecha Nacimiento",
            "Correo Institucional",
            "Correo Principal",
            "Telefono",
            "Celular",
            "Estado Civil",
            "Grupo Sanguineo",
            "Escuela",
            "Fecha de Obtención",
            "Grado"
        ];
    }
}
