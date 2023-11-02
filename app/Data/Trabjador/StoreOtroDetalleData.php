<?php

namespace App\Data\Trabajador;

use Spatie\LaravelData\Data;

class StoreOtroDetalleData extends Data {

    public function __construct(
        public string $tipo_otro_id,
        public string $tipo_otro_type,
    ){}
}
