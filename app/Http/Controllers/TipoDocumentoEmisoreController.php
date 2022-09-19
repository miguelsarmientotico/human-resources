<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTipoDocumentoEmisoreRequest;
use App\Http\Requests\UpdateTipoDocumentoEmisoreRequest;
use App\Models\TipoDocumentoEmisore;
use Illuminate\Http\Request;
use Inertia\Inertia;

class TipoDocumentoEmisoreController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        if (!$request->has('page')) {
            return Inertia::render('Escalafon/EmisorTipoDocumentos/Listar');
        }

        $query = TipoDocumentoEmisore::where('nombre', 'like', '%' . $request->filter . '%')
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
        return Inertia::render('Escalafon/EmisorTipoDocumentos/NuevoMostrar');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\StoreTipoDocumentoEmisoreRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreTipoDocumentoEmisoreRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\TipoDocumentoEmisore  $tipoDocumentoEmisore
     * @return \Illuminate\Http\Response
     */
    public function show(TipoDocumentoEmisore $tipoDocumentoEmisore)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\TipoDocumentoEmisore  $tipoDocumentoEmisore
     * @return \Illuminate\Http\Response
     */
    public function edit(TipoDocumentoEmisore $tipoDocumentoEmisore)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateTipoDocumentoEmisoreRequest  $request
     * @param  \App\Models\TipoDocumentoEmisore  $tipoDocumentoEmisore
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateTipoDocumentoEmisoreRequest $request, TipoDocumentoEmisore $tipoDocumentoEmisore)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\TipoDocumentoEmisore  $tipoDocumentoEmisore
     * @return \Illuminate\Http\Response
     */
    public function destroy(TipoDocumentoEmisore $tipoDocumentoEmisore)
    {
        //
    }
}
