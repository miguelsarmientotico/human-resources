<?php

namespace App\Data\Trabajador;

use Spatie\LaravelData\Data;

class StoreAdministrativoDetalleData extends Data {

    public function __construct(
        public string $tipo_administrativo_id,
        public string $tipo_administrativo_type,
    ){}
}
