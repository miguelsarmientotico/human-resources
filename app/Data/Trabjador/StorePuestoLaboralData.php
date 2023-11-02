<?php

namespace App\Data\Trabajador;

use Spatie\LaravelData\Data;

class StorePuestoLaboralData extends Data {

    public function __construct(
        public string $persona_id,
        public string $codigo,
        public string $estado,
        public string $tipo_puesto_laboral,
        public string $es_jefe,
    ){
    }
}
