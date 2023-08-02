<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCvExpCargoRequest;
use App\Http\Requests\UpdateCvExpCargoRequest;
use App\Models\CvExpCargo;

class CvExpCargoController extends Controller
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
     * @param  \App\Http\Requests\StoreCvExpCargoRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreCvExpCargoRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\CvExpCargo  $cvExpCargo
     * @return \Illuminate\Http\Response
     */
    public function show(CvExpCargo $cvExpCargo)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\CvExpCargo  $cvExpCargo
     * @return \Illuminate\Http\Response
     */
    public function edit(CvExpCargo $cvExpCargo)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateCvExpCargoRequest  $request
     * @param  \App\Models\CvExpCargo  $cvExpCargo
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateCvExpCargoRequest $request, CvExpCargo $cvExpCargo)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\CvExpCargo  $cvExpCargo
     * @return \Illuminate\Http\Response
     */
    public function destroy(CvExpCargo $cvExpCargo)
    {
        //
    }
}
