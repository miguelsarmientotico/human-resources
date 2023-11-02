<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTipoContratoRequest;
use App\Http\Requests\UpdateTipoContratoRequest;
use App\Models\TipoContrato;

class TipoContratoController extends Controller
{
    public function findByTipoTrabajadorId($id){
        return TipoContrato::where('tipo_trabajador_id', $id)->get();
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return TipoContrato::all();
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\StoreTipoContratoRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreTipoContratoRequest $request)
    {
        //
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
