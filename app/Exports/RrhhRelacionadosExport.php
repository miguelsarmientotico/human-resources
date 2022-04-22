<?php

namespace App\Exports;

use App\Models\Idioma;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class RrhhRelacionadosExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        $query=\DB::table('info_idiomas')
        ->join('idiomas', 'info_idiomas.idioma_id', '=', 'idiomas.id')
        ->select("info_idiomas.persona_id","info_idiomas.es_principal","info_idiomas.nivel_conversacion","info_idiomas.nivel_escritura","idiomas.descripcion")->get();  

        return $query;
    }

    public function headings(): array
    {
        return [
            "ID",
            "Principal",
            "Nivel Conversación",
            "Nivel Escritura",
            "Descripción"
        ];
    }
}
