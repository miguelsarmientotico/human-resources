<?php

namespace App\Services;

use App\Http\Requests\UpdateTipoDetalleRequest;
use App\Models\TipoDetalle;
use App\Data\StoreTipoDetalleData;

class TipoDetalleService{
    public function create(StoreTipoDetalleData $data){
        $tipoDetalle = TipoDetalle::create($data->toArray());
        return $tipoDetalle;
    }
    public function findById($id){
        $tipoDetalle = TipoDetalle::find($id);
        return $tipoDetalle;
    }
    public function update($request, $id){
        $tipoDetalle = TipoDetalle::find($id);
        if($tipoDetalle){
            $tipoDetalle->update($request->validated());
        }
        return $tipoDetalle;
    }
}
