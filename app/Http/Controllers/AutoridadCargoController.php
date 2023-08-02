<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAutoridadCargoRequest;
use App\Http\Requests\UpdateAutoridadCargoRequest;
use App\Models\AutoridadCargo;

class AutoridadCargoController extends Controller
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
     * @param  \App\Http\Requests\StoreAutoridadCargoRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreAutoridadCargoRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\AutoridadCargo  $autoridadCargo
     * @return \Illuminate\Http\Response
     */
    public function show(AutoridadCargo $autoridadCargo)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\AutoridadCargo  $autoridadCargo
     * @return \Illuminate\Http\Response
     */
    public function edit(AutoridadCargo $autoridadCargo)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateAutoridadCargoRequest  $request
     * @param  \App\Models\AutoridadCargo  $autoridadCargo
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateAutoridadCargoRequest $request, AutoridadCargo $autoridadCargo)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\AutoridadCargo  $autoridadCargo
     * @return \Illuminate\Http\Response
     */
    public function destroy(AutoridadCargo $autoridadCargo)
    {
        //
    }
}
