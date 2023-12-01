<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTipoContratoRequest;
use App\Http\Requests\UpdateTipoContratoRequest;
use App\Models\TipoContrato;
use App\Services\TipoContratoService;

class TipoContratoController extends Controller
{
    public function __construct(
        private TipoContratoService $tipoContratoService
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
     * @param  \App\Http\Requests\StoreTipoContratoRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreTipoContratoRequest $request)
    {
        $tipoContrato = $this->tipoContratoService->create($request->tipoContrato);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\TipoContrato  $tipoContrato
     * @return \Illuminate\Http\Response
     */
    public function show(TipoContrato $tipoContrato)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateTipoContratoRequest  $request
     * @param  \App\Models\TipoContrato  $tipoContrato
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateTipoContratoRequest $request, TipoContrato $tipoContrato)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\TipoContrato  $tipoContrato
     * @return \Illuminate\Http\Response
     */
    public function destroy(TipoContrato $tipoContrato)
    {
        //
    }
}
