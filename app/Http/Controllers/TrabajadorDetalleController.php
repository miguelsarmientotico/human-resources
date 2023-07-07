<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTrabajadorDetalleRequest;
use App\Http\Requests\UpdateTrabajadorDetalleRequest;
use App\Models\TrabajadorDetalle;

class TrabajadorDetalleController extends Controller
{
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
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\StoreTrabajadorDetalleRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreTrabajadorDetalleRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\TrabajadorDetalle  $trabajadorDetalle
     * @return \Illuminate\Http\Response
     */
    public function show(TrabajadorDetalle $trabajadorDetalle)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\TrabajadorDetalle  $trabajadorDetalle
     * @return \Illuminate\Http\Response
     */
    public function edit(TrabajadorDetalle $trabajadorDetalle)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateTrabajadorDetalleRequest  $request
     * @param  \App\Models\TrabajadorDetalle  $trabajadorDetalle
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateTrabajadorDetalleRequest $request, TrabajadorDetalle $trabajadorDetalle)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\TrabajadorDetalle  $trabajadorDetalle
     * @return \Illuminate\Http\Response
     */
    public function destroy(TrabajadorDetalle $trabajadorDetalle)
    {
        //
    }
}
