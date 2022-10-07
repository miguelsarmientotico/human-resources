<?php

namespace App\Exports;

use App\Models\Idioma;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class RrhhGrupoSanguineoB implements FromCollection, WithHeadings
{
    
    public function collection()
    {
        $query=\DB::table('personas')
        ->select("nombres","apellido_paterno","apellido_materno","nacionalidad","sexo","fecha_nacimiento","correo_institucional","correo_principal","telefono","celular","estado_civil","grupo_sanguineo")
        ->where('personas.grupo_sanguineo','=','B')
        ->get();  
        return $query;
    }

    public function headings(): array
    {
        return [
            "Nombre",
            "Apellido Paterno",
            "Apellido Materno",
            "Nacionalidad",
            "Telefono",
            "Celular",
            "Estado Civil",
            "Grupo Sanguineo"
        ];
    }
}
