<?php

namespace App\Exports;

use App\Models\Idioma;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class RrhhGerencialGrupoSanguineo implements FromCollection, WithHeadings
{
    // SELECT 
    // Count( case when personas.grupo_sanguineo = 'B' then 1 end) as GS_B,
    // Count( case when personas.grupo_sanguineo = 'B+' then 1 end) as GS_B_positivo,
    // Count( case when personas.grupo_sanguineo = 'O+' then 1 end) as GS_O_positivo, 
    // Count( case when personas.grupo_sanguineo = 'AB+' then 1 end) as GS_AB_positivo, 
    // Count( case when personas.grupo_sanguineo = 'AB-' then 1 end) as GS_AB_negativo 
    // from personas 
    

            // ->select(\DB::raw("Count((CASE WHEN personas.grupo_sanguineo = 'B+' THEN 1)) as  GS_B_positivo"))
        // ->select(\DB::raw("Count((CASE WHEN personas.grupo_sanguineo = 'O+' THEN 1)) as  GS_O_positivo"))
        // ->select(\DB::raw("Count((CASE WHEN personas.grupo_sanguineo = 'AB+' THEN 1)) as  GS_AB_positivo"))
        // ->select(\DB::raw("Count((CASE WHEN personas.grupo_sanguineo = 'AB-' THEN 1)) as  GS_AB_negativo"))

    public function collection()
    {
        // $query = \DB::select('', [1]);
        // return $query;

        $query=\DB::table('personas')
        ->select(\DB::raw("COUNT(CASE WHEN personas.grupo_sanguineo = 'B' THEN 1) as  GS_B"))
        ->get();
        return $query;
    }

    public function headings(): array
    {
        return [
            "Grupo Sanguineo B",
            "Grupo Sanguineo B+",
            "Grupo Sanguineo O+",
            "Grupo Sanguineo AB+",
            "Grupo Sanguineo AB-",
        ];
    }
}
