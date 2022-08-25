<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDocumentoEmisoreRequest;
use App\Http\Requests\UpdateDocumentoEmisoreRequest;
use App\Models\DocumentoEmisore;
use Illuminate\Http\Request;
use Inertia\Inertia;


class DocumentoEmisoreController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        if (!$request->has('page')) {
            return Inertia::render('Escalafon/EmisorDocumentos/Listar');
        }

        $query = DocumentoEmisore::where('nombre', 'like', '%' . $request->filter . '%')
            ->orderBy('id', 'ASC');

        $sortby = $request->sortby;

        if ($sortby && !empty($sortby)) {
            $sortdirection = $request->sortdesc == "true" ? 'desc' : 'asc';
            $query = $query->orderBy($sortby, $sortdirection);
        } else {
            $query = $query->withTrashed();
        }

        return $query->paginate($request->size);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return Inertia::render('Escalafon/EmisorDocumentos/NuevoMostrar');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\StoreDocumentoEmisoreRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreDocumentoEmisoreRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\DocumentoEmisore  $documentoEmisore
     * @return \Illuminate\Http\Response
     */
    public function show(DocumentoEmisore $documentoEmisore)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\DocumentoEmisore  $documentoEmisore
     * @return \Illuminate\Http\Response
     */
    public function edit(DocumentoEmisore $documentoEmisore)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateDocumentoEmisoreRequest  $request
     * @param  \App\Models\DocumentoEmisore  $documentoEmisore
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateDocumentoEmisoreRequest $request, DocumentoEmisore $documentoEmisore)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\DocumentoEmisore  $documentoEmisore
     * @return \Illuminate\Http\Response
     */
    public function destroy(DocumentoEmisore $documentoEmisore)
    {
        //
    }
}
