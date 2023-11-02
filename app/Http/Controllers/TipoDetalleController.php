<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTipoDetalleRequest;
use App\Http\Requests\UpdateTipoDetalleRequest;
use App\Models\TipoDetalle;
use App\Services\TipoDetalleService;

class TipoDetalleController extends Controller
{
    public function __construct(
        private TipoDetalleService $tipoDetalleService
    ){}
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\StoreTipoDetalleRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreTipoDetalleRequest $request)
    {
        $tipoContrato = $this->tipoDetalleService->create($request->tipoDetalle);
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
