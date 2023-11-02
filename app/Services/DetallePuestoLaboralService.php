<?php

namespace App\Services;

use App\Http\Requests\StoreTipoTrabajadorRequest;
use App\Http\Requests\UpdateTipoTrabajadorRequest;
use App\Models\TipoTrabajador;
use App\Data\StoreTipoTrabajadorData;
use App\Data\StoreDetallePuestoLaboralData;
use App\Http\Requests\StoreDetallePuestoLaboralRequest;

class DetallePuestoLaboralService{
    public function create(StoreDetallePuestoLaboralRequest $data){
        dd($data);
        $tipoTrabajador = TipoTrabajador::create($data->toArray());
        return $tipoTrabajador;
    }
    public function findById($id){
        $tipoTrabajador = TipoTrabajador::find($id);
        return $tipoTrabajador;
    }
    public function update($request, $id){
        $tipoTrabajador = TipoTrabajador::find($id);
        if($tipoTrabajador){
            $tipoTrabajador->update($request->validated());
        }
        return $tipoTrabajador;
    }
}
