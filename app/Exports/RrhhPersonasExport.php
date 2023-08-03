<?php

namespace App\Exports;

use App\Models\Idioma;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\Exportable;

class RrhhPersonasExport implements FromCollection, WithHeadings
{
    use Exportable;
    protected $id_persona ;

    public function __construct($id_persona)
    {
        $this->id_persona = $id_persona;
    }
    public function collection()
    {
        \Log::info("Ingrese a personas");
        $query=\DB::table('personas')
        ->select("personas.*")
        ->where("id","=",$this->id_persona )
        ->get();  
        return $query;
    }

    public function headings(): array
    {
        return [
            "ID",
            "NUEVOOO",
            "Nivel Conversación",
            "Nivel Escritura",
            "Descripción aaaa"
        ];
    }
}
