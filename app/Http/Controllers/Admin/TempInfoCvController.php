<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\StoreTempInfoCvRequest;
use App\Http\Requests\UpdateTempInfoCvRequest;
use App\Models\TempInfoCv;

class TempInfoCvController extends Controller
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
     * @param  \App\Http\Requests\StoreTempInfoCvRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreTempInfoCvRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\TempInfoCv  $tempInfoCv
     * @return \Illuminate\Http\Response
     */
    public function show(TempInfoCv $tempInfoCv)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\TempInfoCv  $tempInfoCv
     * @return \Illuminate\Http\Response
     */
    public function edit(TempInfoCv $tempInfoCv)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateTempInfoCvRequest  $request
     * @param  \App\Models\TempInfoCv  $tempInfoCv
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateTempInfoCvRequest $request, TempInfoCv $tempInfoCv)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\TempInfoCv  $tempInfoCv
     * @return \Illuminate\Http\Response
     */
    public function destroy(TempInfoCv $tempInfoCv)
    {
        //
    }
}
