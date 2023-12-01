<?php

namespace App\Data;

use Spatie\LaravelData\Data;

class StoreDetallePuestoLaboralData extends Data {

    public function __construct(
        public int $tipoDetalleId,
        public int $detalleId,
    ){}
}
