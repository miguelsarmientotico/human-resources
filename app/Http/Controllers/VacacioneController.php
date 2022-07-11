<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreVacacioneRequest;
use App\Http\Requests\UpdateVacacioneRequest;
use App\Models\Vacacione;

class VacacioneController extends Controller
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
     * @param  \App\Http\Requests\StoreVacacioneRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreVacacioneRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Vacacione  $vacacione
     * @return \Illuminate\Http\Response
     */
    public function show(Vacacione $vacacione)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Vacacione  $vacacione
     * @return \Illuminate\Http\Response
     */
    public function edit(Vacacione $vacacione)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateVacacioneRequest  $request
     * @param  \App\Models\Vacacione  $vacacione
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateVacacioneRequest $request, Vacacione $vacacione)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Vacacione  $vacacione
     * @return \Illuminate\Http\Response
     */
    public function destroy(Vacacione $vacacione)
    {
        //
    }
}
