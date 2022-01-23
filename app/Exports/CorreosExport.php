<?php

namespace App\Exports;

use App\Models\Inscripcion;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class CorreosExport implements FromCollection, WithHeadings
{
    protected $proceso_fase_id;
    
    public function __construct($proceso_fase_id)
    {
        $this->proceso_fase_id = $proceso_fase_id;
    }

    /**
     * @return array
     */

    public function collection()
    {
        $query = Inscripcion::join('postulantes', 'postulantes.id', '=', 'inscripciones.postulante_id')
        ->join('users', 'users.id', '=', 'postulantes.user_id')
        ->join('proceso_fase_aulas','proceso_fase_aulas.id','=','inscripciones.proceso_fase_aula_id')
        ->join('areas','areas.id', '=', 'proceso_fase_aulas.area_id')
        ->join('aulas','aulas.id', '=', 'proceso_fase_aulas.aula_id')
        ->where('inscripciones.proceso_fase_id', $this->proceso_fase_id)
        ->where('inscripciones.estado', '3')
        ->orderBy('inscripciones.finished_at','ASC')
        ->select('firstname',\DB::raw("CONCAT(fathername, '/', mothername) as apellidos"), 'correo_ceprunsa','ndoc','telefono','email',\DB::raw("CONCAT(aulas.nombre, '-', areas.descripcion) as salon"),'inscripciones.finished_at');

        return $query->get();

    }

    public function headings(): array
    {
        return [
            'Nombres',
            'Apellidos',
            'Correo Institucional',
            'DNI',
            'Telefono',
            'Email personal',
            'Aula',
            'Fecha de Inscripcion'
        ];
    }
}
