<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDocumentoEmitidoRequest;
use App\Http\Requests\UpdateDocumentoEmitidoRequest;
use App\Models\DocumentoEmitido;

class DocumentoEmitidoController extends Controller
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
     * @param  \App\Http\Requests\StoreDocumentoEmitidoRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreDocumentoEmitidoRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\DocumentoEmitido  $documentoEmitido
     * @return \Illuminate\Http\Response
     */
    public function show(DocumentoEmitido $documentoEmitido)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\DocumentoEmitido  $documentoEmitido
     * @return \Illuminate\Http\Response
     */
    public function edit(DocumentoEmitido $documentoEmitido)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateDocumentoEmitidoRequest  $request
     * @param  \App\Models\DocumentoEmitido  $documentoEmitido
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateDocumentoEmitidoRequest $request, DocumentoEmitido $documentoEmitido)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\DocumentoEmitido  $documentoEmitido
     * @return \Illuminate\Http\Response
     */
    public function destroy(DocumentoEmitido $documentoEmitido)
    {
        //
    }
}
