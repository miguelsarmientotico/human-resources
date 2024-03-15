<?php

namespace App\Observers;

use App\Models\Validacion;
use App\Models\EstadoValidacione;

class ValidacionObserver
{

    public $afterCommit = true;

    public function created(Validacion $validacion)
    {
        EstadoValidacione::create([
            "validacion_id" => $validacion->id,
            "tipo_estado" => 'NUEVO',
        ]);
    }
}
