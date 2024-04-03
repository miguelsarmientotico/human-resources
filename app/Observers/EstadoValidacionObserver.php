<?php

namespace App\Observers;

use App\Models\EstadoValidacione;
use App\Models\Validacion;

class EstadoValidacionObserver
{
    public $afterCommit = true;

    public function created(EstadoValidacione $estado_validacion)
    {
        Validacion::updateOrCreate(
            ['id' => $estado_validacion->validacion_id],
            [
                'tipo_estado' => $estado_validacion->tipo_estado,
            ]
        );
    }
}
