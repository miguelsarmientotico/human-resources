<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTipoDetalleRequest;
use App\Http\Requests\UpdateTipoDetalleRequest;
use App\Models\TipoDetalle;

class TipoDetalleController extends Controller
{
    public function findByTipoContratoId($id){
        return TipoDetalle::where('tipo_contrato_id', $id)->get();
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return TipoDetalle::all();
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\StoreTipoDetalleRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreTipoDetalleRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\TipoDetalle  $tipoDetalle
     * @return \Illuminate\Http\Response
     */
    public function show(TipoDetalle $tipoDetalle)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateTipoDetalleRequest  $request
     * @param  \App\Models\TipoDetalle  $tipoDetalle
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateTipoDetalleRequest $request, TipoDetalle $tipoDetalle)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\TipoDetalle  $tipoDetalle
     * @return \Illuminate\Http\Response
     */
    public function destroy(TipoDetalle $tipoDetalle)
    {
        //
    }
}
