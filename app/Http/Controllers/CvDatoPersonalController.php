<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCvDatoPersonalRequest;
use App\Http\Requests\UpdateCvDatoPersonalRequest;
use App\Models\CvDatoPersonal;

class CvDatoPersonalController extends Controller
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
     * @param  \App\Http\Requests\StoreCvDatoPersonalRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreCvDatoPersonalRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\CvDatoPersonal  $cvDatoPersonal
     * @return \Illuminate\Http\Response
     */
    public function show(CvDatoPersonal $cvDatoPersonal)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\CvDatoPersonal  $cvDatoPersonal
     * @return \Illuminate\Http\Response
     */
    public function edit(CvDatoPersonal $cvDatoPersonal)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateCvDatoPersonalRequest  $request
     * @param  \App\Models\CvDatoPersonal  $cvDatoPersonal
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateCvDatoPersonalRequest $request, CvDatoPersonal $cvDatoPersonal)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\CvDatoPersonal  $cvDatoPersonal
     * @return \Illuminate\Http\Response
     */
    public function destroy(CvDatoPersonal $cvDatoPersonal)
    {
        //
    }
}
