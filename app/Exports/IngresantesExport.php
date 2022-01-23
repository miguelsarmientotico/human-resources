<?php

namespace App\Exports;

use App\Models\Inscripcion;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class IngresantesExport implements FromCollection, WithHeadings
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
        null as programa_estudios,
        inscripciones.nues as nues,
        null as especialidad_n,
        inscripciones.numesp as numesp,
        inscripciones.nro_expediente, 
        CONCAT(firstname,' ',fathername, '/', mothername) as fullname,
        docu_tipos.desc, 
        users.docu_tipo_id,
        users.ndoc,
        postulantes.telefono,
        users.email,
        postulantes.fnac,
        postulantes.ubig_naci_id,
        postulantes.sexo,
        colegios.nombre,
        colegios.codigo,
        colegios.ubig_dire_id,
        colegios.tipo,
        CASE colegios.tipo 
            WHEN '1' THEN 'NACIONAL'  
            WHEN '2' THEN 'PARROQUIAL' 
            WHEN '3' THEN 'PRIVADO' 
        END,
        postulantes.ano_egre,
        procesos.descripcion,
        null as cod_mod,
        postulantes.cui as cui,
        inscripciones.puntaje as puntaje,
        null as sede")
        );

        $inscritos = $query->get();
        
        foreach ($inscritos as $key => $inscripcion) {
            $inscripcion->programa_estudios=$inscripcion->escuela->nesc;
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
            'Nro',
            'PROGRAMA DE ESTUDIOS',
            'NUES',
            'ESPECIALIDAD',
            'NUMESP',
            'Nro EXPEDIENTE',
            'NOMBRES Y APELLIDOS',
            'TIPO DOC.',
            'COD.TIPO DOC.',
            'NRO. DOCUMENTO',
            'TELEFONO',
            'CORREO ELECTRONICO',
            'FEC. NAC.',
            'UBIGEO NAC.',
            'SEXO',
            'COLEGIO',
            'COD. COLEGIO',
            'UBIGEO COLEGIO',	
            'COD. TIPO COLEGIO',
            'TIPO COLEGIO',	
            'AÑO EGRESO',	
            'MODALIDAD',	
            'COD. MODALIDAD',	
            'CUI',	
            'PUNTAJE OBTENIDO',	
            'SEDE'
        ];
    }
}
