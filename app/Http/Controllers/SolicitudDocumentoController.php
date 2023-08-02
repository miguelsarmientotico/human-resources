<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSolicitudDocumentoRequest;
use App\Http\Requests\UpdateSolicitudDocumentoRequest;
use App\Models\SolicitudDocumento;

class SolicitudDocumentoController extends Controller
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
     * @param  \App\Http\Requests\StoreSolicitudDocumentoRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreSolicitudDocumentoRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\SolicitudDocumento  $solicitudDocumento
     * @return \Illuminate\Http\Response
     */
    public function show(SolicitudDocumento $solicitudDocumento)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\SolicitudDocumento  $solicitudDocumento
     * @return \Illuminate\Http\Response
     */
    public function edit(SolicitudDocumento $solicitudDocumento)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateSolicitudDocumentoRequest  $request
     * @param  \App\Models\SolicitudDocumento  $solicitudDocumento
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateSolicitudDocumentoRequest $request, SolicitudDocumento $solicitudDocumento)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\SolicitudDocumento  $solicitudDocumento
     * @return \Illuminate\Http\Response
     */
    public function destroy(SolicitudDocumento $solicitudDocumento)
    {
        //
    }
}
