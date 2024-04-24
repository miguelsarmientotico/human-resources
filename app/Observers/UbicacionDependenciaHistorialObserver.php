<?php

namespace App\Observers;

use App\Models\RolInformacionDocumentoLegajo;
use App\Models\UbicacionDependenciaHistoriale;

class UbicacionDependenciaHistorialObserver
{
    public $afterCommit = true;
    public function updated(UbicacionDependenciaHistoriale $ubicacionDependenciaHistoriale)
    {
        if($ubicacionDependenciaHistoriale->es_actual){
            RolInformacionDocumentoLegajo::updateOrCreate(
                ['id' => $ubicacionDependenciaHistoriale->rol_informacion_documento_legajo_id],
                [
                    'ubicacion_id' => $ubicacionDependenciaHistoriale->ubicacion_id,
                    'dependencia_id' => $ubicacionDependenciaHistoriale->dependencia_id,
                ]
            );
        }
    }

}
