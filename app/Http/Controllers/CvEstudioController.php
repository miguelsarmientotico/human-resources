<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCvEstudioRequest;
use App\Http\Requests\UpdateCvEstudioRequest;
use App\Models\CvEstudio;

class CvEstudioController extends Controller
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
     * @param  \App\Http\Requests\StoreCvEstudioRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreCvEstudioRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\CvEstudio  $cvEstudio
     * @return \Illuminate\Http\Response
     */
    public function show(CvEstudio $cvEstudio)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\CvEstudio  $cvEstudio
     * @return \Illuminate\Http\Response
     */
    public function edit(CvEstudio $cvEstudio)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateCvEstudioRequest  $request
     * @param  \App\Models\CvEstudio  $cvEstudio
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateCvEstudioRequest $request, CvEstudio $cvEstudio)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\CvEstudio  $cvEstudio
     * @return \Illuminate\Http\Response
     */
    public function destroy(CvEstudio $cvEstudio)
    {
        //
    }
}
