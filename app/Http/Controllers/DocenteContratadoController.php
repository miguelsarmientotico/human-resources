<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDocenteContratadoRequest;
use App\Http\Requests\UpdateDocenteContratadoRequest;
use App\Models\DocenteContratado;

class DocenteContratadoController extends Controller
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
     * @param  \App\Http\Requests\StoreDocenteContratadoRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreDocenteContratadoRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\DocenteContratado  $docenteContratado
     * @return \Illuminate\Http\Response
     */
    public function show(DocenteContratado $docenteContratado)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\DocenteContratado  $docenteContratado
     * @return \Illuminate\Http\Response
     */
    public function edit(DocenteContratado $docenteContratado)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateDocenteContratadoRequest  $request
     * @param  \App\Models\DocenteContratado  $docenteContratado
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateDocenteContratadoRequest $request, DocenteContratado $docenteContratado)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\DocenteContratado  $docenteContratado
     * @return \Illuminate\Http\Response
     */
    public function destroy(DocenteContratado $docenteContratado)
    {
        //
    }
}
