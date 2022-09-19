<?php
namespace App\Exports\Sheets;

use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithHeadings;
use App\Models\Inscripcion;

class InscritosPerAulaSheet implements FromQuery, WithTitle, WithHeadings
{
    private $sheet_name;
    private $proceso_fase_aula_id;
    private $turno;

    public function __construct(int $proceso_fase_aula_id, $turno, $sheet_name)
    {
        $this->sheet_name = $sheet_name;
        $this->proceso_fase_aula_id = $proceso_fase_aula_id;
        $this->turno = $turno;
    }

    /**
     * @return Builder
     */
    public function query()
    {
        return Inscripcion::query()
            ->join('postulantes', 'postulantes.id', '=', 'inscripciones.postulante_id')
            ->join('users', 'users.id', '=', 'postulantes.user_id')
            ->where('proceso_fase_aula_id', $this->proceso_fase_aula_id)
            ->where('estado',  '3')
            ->select('nro_expediente',\DB::raw("CONCAT(firstname,' ',fathername, '/', mothername) as nombre"), 'correo_ceprunsa', \DB::raw("'".$this->turno."'"), 'telefono');
    }

    /**
     * @return string
     */
    public function title(): string
    {
        return $this->sheet_name;
    }

    public function headings(): array
    {
        return ["Nro expediente", "Nombres y Apellidos", "Correo Institucional", "Turno", "Celular"];
    }
}