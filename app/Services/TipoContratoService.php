<?php

namespace App\Services;

use App\Http\Requests\UpdateTipoContratoRequest;
use App\Models\TipoContrato;
use App\Data\StoreTipoContratoData;

class TipoContratoService{
    public function create(StoreTipoContratoData $data){
        $tipoContrato = TipoContrato::create($data->toArray());
        return $tipoContrato;
    }
    public function findById($id){
        $tipoContrato = TipoContrato::find($id);
        return $tipoContrato;
    }
    public function update($request, $id){
        $tipoContrato = TipoContrato::find($id);
        if($tipoContrato){
            $tipoContrato->update($request->validated());
        }
        return $tipoContrato;
    }
}
