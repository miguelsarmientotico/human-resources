<?php

namespace App\Data;

use Spatie\LaravelData\Data;

class StoreTipoTrabajadorData extends Data {

    public function __construct(
        public string $nombre,
        public string $descripcion
    ){}
}
