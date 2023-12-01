<?php

namespace App\Data\Trabajador;

use Spatie\LaravelData\Data;

class TipoTrabajadorData extends Data {

    public function __construct(
        public int $id,
        public int $cantidad
    ){}
}
