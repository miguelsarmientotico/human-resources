<?php

namespace App\Data\Trabajador;

use Spatie\LaravelData\Data;

class StoreDocenteDetalleData extends Data {

    public function __construct(
        public string $tipo_docente_id,
        public string $tipo_docente_type,
    ){}
}
