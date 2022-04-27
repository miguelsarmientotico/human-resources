<?php

namespace App\Exports;

use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class RrhhGeneralPersona implements WithStyles ,FromCollection, WithHeadings
{
    /**
    * @return \Illuminate\Support\Collection
    */

    use Exportable;
    protected $tipo_sexo ;
    protected $tipo_estado_civil ;
    protected $tipo_grupo_sanguineo ;

    public function __construct($tipo_sexo,$tipo_estado_civil,$tipo_grupo_sanguineo)
    {
        $this->tipo_sexo = $tipo_sexo;
        $this->tipo_estado_civil = $tipo_estado_civil;
        $this->tipo_grupo_sanguineo = $tipo_grupo_sanguineo;
    }

    public function collection()
    {
//         select personas.nombres, personas.apellido_paterno, personas.apellido_materno,
// personas.nacionalidad, personas.sexo, personas.fecha_nacimiento,
// personas.correo_institucional, personas.correo_principal, personas.telefono,
// personas.celular, personas.estado_civil, personas.grupo_sanguineo 
// from personas 
// where personas.estado_civil ='C'and personas.sexo ='M'and 
// personas.grupo_sanguineo='B' 
        \Log::info($this->tipo_sexo);
        \Log::info($this->tipo_estado_civil);
        \Log::info($this->tipo_grupo_sanguineo);
        
        $query=\DB::table('personas')
        ->select(\DB::raw("row_number() OVER (ORDER BY nombres) idGenerado"),"nombres","apellido_paterno","apellido_materno","nacionalidad","sexo","fecha_nacimiento","correo_institucional","correo_principal","estado_civil","grupo_sanguineo")
        // ->where('personas.sexo','=',$this->tipo_sexo)
        ->when($this->tipo_sexo != 'NA', function ($q)  {
            return $q->where('personas.sexo', '=' ,$this->tipo_sexo);
        })
        ->when($this->tipo_estado_civil != 'NA', function ($q)  {
            return $q->where('personas.estado_civil', '=' ,$this->tipo_estado_civil);
        })
        ->when($this->tipo_grupo_sanguineo!= 'NA', function ($q)  {
            return $q->where('personas.grupo_sanguineo', '=' ,$this->tipo_grupo_sanguineo);
        })
        // ->where('personas.estado_civil',$this->tipo_estado_civil)
        // ->where('personas.grupo_sanguineo',$this->tipo_grupo_sanguineo)
        ->get();  
        return $query;

    }

    public function headings(): array
    {
        return [
            ["REPORTE GENERAL "],
            [
                "N°",
                "Nombre",
                "Apellido Paterno",
                "Apellido Materno",
                "Nacionalidad",
                "Sexo",
                "Fecha Nacimiento",
                "Correo Instituacional",
                "Correo Principal",
                "Estado Civil",
                "Grupo Sanguineo"
            ]
        ];
    }
    
    public function styles(Worksheet $sheet)
    {
        return [
            1    => ['font' => ['bold' => true]],
            2    => ['font' => ['bold' => true]],
        ];
    }
}
