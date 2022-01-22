<?php
namespace App\Exports\Sheets;

use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithHeadings;
use App\Models\Inscripcion;

class InscritosPerEscuelaSheet implements FromQuery, WithTitle, WithHeadings
{
    private $nues;
    private $proceso_fase_id;

    public function __construct(int $proceso_fase_id, $nues)
    {
        $this->nues = $nues;
        $this->proceso_fase_id = $proceso_fase_id;
    }

    /**
     * @return Builder
     */
    public function query()
    {
        return Inscripcion::query()
            ->where('proceso_fase_id', $this->proceso_fase_id)
            ->where('nues', $this->nues)
            ->select('postulante_id', 'nro_expediente', 'codigo_web')
            ->take(100);
    }

    /**
     * @return string
     */
    public function title(): string
    {
        return 'Escuela ' . $this->nues;
    }

    public function headings(): array
    {
        return ["postulante id", "nro expediente", "codigo web"];
    }
}