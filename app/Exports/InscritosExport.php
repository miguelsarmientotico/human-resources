<?php

namespace App\Exports;

use App\Models\ProcesoFaseAula;
use App\Exports\Sheets\InscritosPerAulaSheet;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class InscritosExport implements WithMultipleSheets
{
    use Exportable;

    protected $proceso_fase_id;
    
    public function __construct(int $proceso_fase_id)
    {
        $this->proceso_fase_id = $proceso_fase_id;
    }

    /**
     * @return array
     */
    public function sheets(): array
    {
        $sheets = [];

        /*
        $escuelas = Escuela::where('nive', 'Z')->select('nues', 'nesc')->get();
        foreach($escuelas as $e){
            $sheets[] = new InscritosPerEscuelaSheet($this->proceso_fase_id, $e->nues);
        }*/

        $proceso_fase_aulas = ProcesoFaseAula::with('aula', 'area', 'turno')->where('proceso_fase_id', $this->proceso_fase_id)->where('capacidad', '>', 0)->orderBy('id')->get();

        foreach($proceso_fase_aulas as $pfa)
        {
            $sheet_name = $pfa->aula->nombre.'-'.$pfa->area->sigla;
            $sheets[] = new InscritosPerAulaSheet($pfa->id, $pfa->turno->descripcion, $sheet_name);
        }

        if(count($sheets) === 0){
            dd("NO HAY AULAS ESTABLECIDAS PARA ESTE PROCESO");
        }
        return $sheets;
    }
}
