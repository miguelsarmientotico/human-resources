<?php

namespace App\Exports;

use App\Models\ProcesoFaseAula;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class CeprunsaExport implements FromCollection, WithHeadings
{
    protected $proceso_fase_id;

    public function __construct($proceso_fase_id)
    {
        $this->proceso_fase_id = $proceso_fase_id;
    }

    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        $query = ProcesoFaseAula::join('turnos', 'proceso_fase_aulas.turno_id', '=', 'turnos.id')
            ->join('proceso_fases', 'proceso_fase_aulas.proceso_fase_id', '=', 'proceso_fases.id')
            ->join('aulas', 'proceso_fase_aulas.aula_id', '=', 'aulas.id')
            ->join('areas', 'proceso_fase_aulas.area_id', '=', 'areas.id')
            ->select('proceso_fases.nombre as proceso', 'aulas.nombre as aula', 'proceso_fase_aulas.capacidad',
                    'proceso_fase_aulas.capacidad_maxima', 'turnos.descripcion as turno', 'areas.descripcion as area')
            ->where('proceso_fase_aulas.proceso_fase_id', $this->proceso_fase_id)
            ->orderBy('proceso_fase_aulas.id');
        
        return $query->get();
    }

    public function headings(): array
    {
        return [
            'Proceso',
            'Aula',
            'Inscritos',
            'Capacidad máxima',
            'Turno',
            'Area',
        ];
    }
}
