<?php

namespace App\Exports;

use App\Models\Idioma;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;


class RrhhPersonasVarones implements FromCollection, WithHeadings
{
    public function collection()
    {
        $query=\DB::table('personas')
        ->select("personas.*")
        ->where('sexo','=','M')
        ->get();  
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
