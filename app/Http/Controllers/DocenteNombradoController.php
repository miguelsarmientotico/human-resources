<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDocenteNombradoRequest;
use App\Http\Requests\UpdateDocenteNombradoRequest;
use App\Models\DocenteNombrado;

class DocenteNombradoController extends Controller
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
     * @param  \App\Http\Requests\StoreDocenteNombradoRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreDocenteNombradoRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\DocenteNombrado  $docenteNombrado
     * @return \Illuminate\Http\Response
     */
    public function show(DocenteNombrado $docenteNombrado)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\DocenteNombrado  $docenteNombrado
     * @return \Illuminate\Http\Response
     */
    public function edit(DocenteNombrado $docenteNombrado)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateDocenteNombradoRequest  $request
     * @param  \App\Models\DocenteNombrado  $docenteNombrado
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateDocenteNombradoRequest $request, DocenteNombrado $docenteNombrado)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\DocenteNombrado  $docenteNombrado
     * @return \Illuminate\Http\Response
     */
    public function destroy(DocenteNombrado $docenteNombrado)
    {
        //
    }
}
