<?php

namespace App\Exports;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use Maatwebsite\Excel\Concerns\WithDrawings;

class RrhhGeneralPersona implements WithStyles ,FromCollection, WithHeadings,
                                    ShouldAutoSize,WithEvents,WithDrawings,
                                    WithCustomStartCell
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
        /*\Log::info($this->tipo_sexo);
        \Log::info($this->tipo_estado_civil);
        \Log::info($this->tipo_grupo_sanguineo);*/
        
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
    public function drawings()
    {
        $drawing = new Drawing();
        $drawing->setName('Logo');
        $drawing->setDescription('This is my logo');
        $drawing->setPath(public_path('/recursoshumanos_dorado_negro_recorte.png'));
        $drawing->setHeight(90);
        $drawing->setCoordinates('B3');

        return $drawing;
    }
    public function registerEvents(): array
    {
        return [
            AfterSheet::class=>function(AfterSheet $event){
                $event->sheet->getStyle('A8:K8')->applyFromArray([
                    'font'=>[
                        'bold'=>true,
                        'color' => array('rgb' => 'FFFFFF'),
                        'size'  => 13,
                        
                    ],
                    'alignment' => [
                        'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                    ],
                    'allborders' => [
                            'outline' => [
                                'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THICK,
                                'color' => ['argb' => 'FFFF0000'],
                            ],
                        ],
                        'fill' => [
                            'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                            'rotation' => 90,
                            'startColor' => [
                                'argb' => 'FF8B0000',
                            ],
                            'endColor' => [
                                'argb' => 'FFFFFFFF',
                            ],
                        ],
                        
                ]);
            }
        ];
    }
    public function startCell(): string
    {
        return 'A7';
    }
    
    public function styles(Worksheet $sheet)
    {
        return [
            1    => ['font' => ['bold' => true]],
            2    => ['font' => ['bold' => true]],
        ];
    }
}
