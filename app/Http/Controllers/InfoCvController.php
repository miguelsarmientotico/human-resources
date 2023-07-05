<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreInfoCvRequest;
use App\Http\Requests\UpdateInfoCvRequest;
use App\Models\InfoCv;

class InfoCvController extends Controller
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
     * @param  \App\Http\Requests\StoreInfoCvRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreInfoCvRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\InfoCv  $infoCv
     * @return \Illuminate\Http\Response
     */
    public function show(InfoCv $infoCv)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\InfoCv  $infoCv
     * @return \Illuminate\Http\Response
     */
    public function edit(InfoCv $infoCv)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateInfoCvRequest  $request
     * @param  \App\Models\InfoCv  $infoCv
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateInfoCvRequest $request, InfoCv $infoCv)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\InfoCv  $infoCv
     * @return \Illuminate\Http\Response
     */
    public function destroy(InfoCv $infoCv)
    {
        //
    }
}
