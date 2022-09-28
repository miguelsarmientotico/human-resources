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
        $query = Historial::join('postulantes', 'postulantes.id', '=', 'inscripciones.postulante_id')
        ->where('inscripciones.proceso_fase_id', $this->proceso_fase_id)
        ->where('inscripciones.estado', config('admision.estado_inscripcion.ingresante'));

        $inscritos = $query->get();
        
        foreach ($inscritos as $key => $inscripcion) {
            
            $ingresante_anterior = IngresanteAnterior::with('escuela')
            ->where('nrex', $inscripcion->nrex)
            //->where('apn', $inscripcion->apn)
            ->where('fnac', $inscripcion->fnac)
            ->where('sex', $inscripcion->sexo)
            ->where('aing', $inscripcion->aing)
            ->first();
            
            $inscripcion->programa_estudios=$inscripcion->escuela->nesc;
            $inscripcion->regu = $ingresante_anterior->regu;
            $inscripcion->nues = $ingresante_anterior->nues;
            $inscripcion->n_nues = $ingresante_anterior->n_nues;
            $inscripcion->espe = $ingresante_anterior->espe;
            $inscripcion->n_espe = $ingresante_anterior->n_espe;
            $inscripcion->cui = $ingresante_anterior->cui;
            $inscripcion->nota = $ingresante_anterior->nota;
            $inscripcion->mail = $ingresante_anterior->mail;

            if($inscripcion->especialidad){
                $inscripcion->especialidad_n=$inscripcion->especialidad->nomesp;
            }else{
                $inscripcion->numesp=null;
            }
        }
        //\Log::debug(["query_counter"=>$query->count()]);
        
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
