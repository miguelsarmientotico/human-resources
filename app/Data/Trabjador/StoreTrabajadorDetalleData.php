<?php

namespace App\Data\Trabajador;

use Spatie\LaravelData\Data;

class StoreTrabajadorDetalleData extends Data {

    public function __construct(
        public string $tipo_trabajador_id,
        public string $tipo_trabajador_type,
    ){}
}
