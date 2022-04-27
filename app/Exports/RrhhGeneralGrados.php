<?php

namespace App\Exports;

use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class RrhhGeneralGrados implements WithStyles ,FromCollection, WithHeadings
{
    /**
    * @return \Illuminate\Support\Collection
    */

    use Exportable;
    protected $grado ;
    protected $institucion ;
    protected $tipo_institucion ;
    

    public function __construct($grado,$institucion,$tipo_institucion)
    {
        $this->grado = $grado;
        $this->institucion = $institucion;
        $this->tipo_institucion = $tipo_institucion;
    }

    public function collection()
    {

        $query=\DB::table('personas')
        ->join('estudios', 'personas.id', '=', 'estudios.persona_id')
        ->join('grados', 'estudios.grado_id', '=', 'grados.id')
        ->join('instituciones', 'estudios.institucion_id', '=', 'instituciones.id')
        ->join('tipo_instituciones', 'instituciones.tipo_institucion_id', '=', 'tipo_instituciones.id')
        ->select(\DB::raw("row_number() OVER (ORDER BY nombres) idGenerado"),\DB::raw("CONCAT(nombres,' ',apellido_paterno,' ',apellido_materno) as nombres_apellido"),"grados.descripcion as grado","instituciones.descripcion as institucion",
        "tipo_instituciones.descripcion as tipo_institucion","estudios.fecha_obtencion as fecha","estudios.validado_sunedu as validado")


        ->when($this->grado != 'NA', function ($q)  {
                     return $q->where('grados.descripcion', '=' ,$this->grado);
            })
        ->when($this->institucion != 'NA', function ($q) {
                return $q->where('instituciones.descripcion', '=' ,$this->institucion);
        })
        ->when($this->tipo_institucion != 'NA', function ($q) {
            return $q->where('tipo_instituciones.descripcion', '=' ,$this->tipo_institucion);
    })->get();
        
        return $query;

    }

    public function headings(): array
    {
        return [
            ["REPORTE GRADOS "],
            [
                "N°",
                "Nombres",
                "Grado",
                "Institución",
                "Tipo Institución",
                "Fecha de Obtención",
                "Valido por sunedu",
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
