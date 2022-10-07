<?php

namespace App\Exports;

use App\Models\Inscripcion;
use App\Models\IngresanteAnterior;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class RegularizacionExport implements FromCollection, WithHeadings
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
        ->join('docu_tipos', 'docu_tipos.id', '=', 'users.docu_tipo_id')
        ->join('proceso_fases','proceso_fases.id','=','inscripciones.proceso_fase_id')
        ->join('procesos','procesos.id','=','proceso_fases.proceso_id')
        ->join('colegios','colegios.codigo','=','postulantes.colegio_id')
        ->where('inscripciones.proceso_fase_id', $this->proceso_fase_id)
        ->where('inscripciones.estado', config('admision.estado_inscripcion.ingresante'))
        ->select(\DB::raw("row_number() over(),
        inscripciones.nro_expediente as nrex, 
        postulantes.id,
        CONCAT(firstname,' ' ,fathername, '/', mothername) as apn,
        docu_tipos.desc, 
        users.ndoc,
        postulantes.fnac,
        postulantes.sexo,
        '0' as tipo_postulante,
        null as cesc,
        proceso_fases.anho as aing,
        proceso_fases.abreviatura as cpro,
        postulantes.ano_egre,
        'Arequipa' as cede,
        null as regu
        null as nues,
        null as n_nues,
        null as espe,
        null as n_espe,
        null as cui,
        null as nota,
        null as mail,	
        null as mailinti,
        ")
        );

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
}
