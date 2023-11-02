<?php

namespace App\Data;

use Spatie\LaravelData\Data;

class StoreTipoContratoData extends Data {

    public function __construct(
        public string $nombre,
        public string $descripcion,
        public string $tipoTrabajadorId,
    ){}
}
