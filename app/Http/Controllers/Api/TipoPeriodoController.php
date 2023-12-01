<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreDetalleRequest;
use App\Http\Requests\UpdateDetalleRequest;
use App\Models\TipoPeriodo;

class TipoPeriodoController extends Controller
{
    public function index()
    {
        return TipoPeriodo::all();
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\StoreUbicacionRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreDetalleRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Ubicacion  $detalle
     * @return \Illuminate\Http\Response
     */
    public function show(TipoPeriodo $detalle)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateDetalleRequest  $request
     * @param  \App\Models\Detalle  $detalle
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateDetalleRequest $request, TipoPeriodo $detalle)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Ubicacion  $detalle
     * @return \Illuminate\Http\Response
     */
    public function destroy(TipoPeriodo $detalle)
    {
        //
    }
}
