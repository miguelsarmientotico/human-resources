<?php

namespace App\Exports;

use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class RrhhPersonaFamiliarContador implements WithStyles ,FromCollection, WithHeadings
{
    /**
    * @return \Illuminate\Support\Collection
    */

    use Exportable;
    protected $tipo_sexo;
    protected $tipo_estado_civil;
    protected $persona_titular;

    public function __construct($tipo_sexo ,$tipo_estado_civil,$persona_titular)
    {
        $this->tipo_sexo= $tipo_sexo;
        $this->tipo_estado_civil = $tipo_estado_civil;
        $this->persona_titular = $persona_titular;
    }

    public function collection()
    {

        $query2 = \DB::table('personas as p1')
        ->join('familiares as f', 'p1.id', '=', 'f.titular_persona_id')
        ->join('personas as p2', 'f.familiar_persona_id', '=', 'p2.id')
        ->select('p1.id','p1.nombres as Titular', 'p2.nombres as familiar', 'p2.apellido_paterno', 'p2.apellido_materno', 'p2.sexo', 'p2.estado_civil')
        ->when($this->tipo_sexo != 'NA', function ($q)  {
            return $q->where('p2.sexo', '=' ,$this->tipo_sexo);
        })
        ->when($this->tipo_estado_civil != 'NA', function ($q)  {
            return $q->where('p2.estado_civil', '=' ,$this->tipo_estado_civil);
        })
        ->when($this->persona_titular != 'NA', function ($q)  {
            return $q->where('p1.id', '=' ,$this->persona_titular);
        })
        ->get();

    //return $lista_familiar;
    
            if ($query2){
                return $query2;
            }
            else{
                return [];
            }

    }

    public function headings(): array
    {
        return [
            ["REPORTE GENERAL "],
            [
                "Femenino",
                "Masculino",
                "Intervalos",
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
