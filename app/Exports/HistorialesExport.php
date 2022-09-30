<?php

namespace App\Exports;

use App\Models\Historial;
use Maatwebsite\Excel\Concerns\FromCollection;

class HistorialesExport implements FromCollection
{
    /**
    * @return \Illuminate\Support\Collection
    */

    protected $persona;
    protected $rol_informacion_documento_legajo;
    protected $informacion_rol;
    protected $fecha_inicio;
    protected $fecha_fin;
    protected $tipo_eventos;
    
    public function __construct($persona, $rol_informacion_documento_legajo, $informacion_rol, $fecha_inicio, $fecha_fin, $tipo_eventos)
    {
        $this->persona = $persona;
        $this->rol_informacion_documento_legajo = $rol_informacion_documento_legajo;
        $this->informacion_rol = $informacion_rol;
        $this->fecha_inicio = $fecha_inicio;
        $this->fecha_fin = $fecha_fin;
        $this->tipo_eventos = $tipo_eventos;
    }

    /**
     * @return array
     */

    public function collection()
    {
        $query = Historial::select('*');
        if($this->persona !== null){

        }
        if($this->rol_informacion_documento_legajo !== null){

        }
        if($this->informacion_rol !== null){

        }
        if($this->informacion_rol === null && $this->rol_informacion_documento_legajo === null && $this->persona === null){
            $query = null;
        }
        if($this->fecha_inicio !== null){

        }
        if($this->fecha_fin !== null){

        }
        if($this->tipo_eventos !== null){

        }

        $inscritos = $query->get();
        
        return $inscritos;

    }

    public function headings(): array
    {
        return [
            'nrex',
            'post_id',
            'apn',
            'ndoc',
            'fnac',
            'sex',
            'tpos',
            'cesc.',
            'aing',
            'cpro',
            'egre',
            'sede',
            'regu',
            'nues',
            'n_nues',
            'espe',
            'n_espe',
            'cui',
            'nota',
            'mail',	
            'mailinti',
        ];
    }

    public function collection()
    {
        return Historial::all();
    }
}
