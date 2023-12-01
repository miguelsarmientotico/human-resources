<?php

namespace App\Services;

use App\Http\Requests\StoreTipoTrabajadorRequest;
use App\Http\Requests\UpdateTipoTrabajadorRequest;
use App\Models\TipoTrabajador;
use App\Data\StoreTipoTrabajadorData;

class TipoTrabajadorService{
    public function create(StoreTipoTrabajadorData $data){
        $tipoTrabajador = TipoTrabajador::create($data->toArray());
        return $tipoTrabajador;
    }
    public function findById($id){
        $tipoTrabajador = TipoTrabajador::find($id);
        return $tipoTrabajador;
    }
    public function update(UpdateTipoTrabajadorRequest $request, $id){
        $tipoTrabajador = TipoTrabajador::find($id);
        if($tipoTrabajador){
            $tipoTrabajador->update($request->validated());
        }
        return $tipoTrabajador;
    }
}
