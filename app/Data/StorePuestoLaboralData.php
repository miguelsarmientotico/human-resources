<?php

namespace App\Data;

use Spatie\LaravelData\Data;

class StorePuestoLaboralData extends Data {

    public function __construct(
        public int $personaId,
        public string $codigo,
        public string $estado,
        public int $tipoPuestoLaboralId,
        public int $tipoTrabajadorId,
        public int $tipoContratoId,
        public bool $esJefe,
        public bool $esInvestigador = "falso",
    ){}
}
