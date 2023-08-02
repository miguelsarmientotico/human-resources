<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Http\Requests\StoreTipoDocumentoEmitidoRequest;
use App\Http\Requests\UpdateTipoDocumentoEmitidoRequest;
use App\Models\TipoDocumentoEmitido;

class TipoDocumentoEmitidoController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        if (!$request->has('page')) {
            return Inertia::render('EmisionDocumentos/Configuraciones/TipoDocumentoEmitidos/Listar');
        }

        $query = TipoDocumentoEmitido::where('nombre', 'like', '%' . $request->filter . '%')
            ->orderBy('id', 'ASC');

        $sortby = $request->sortby;

        if ($sortby && !empty($sortby)) {
            $sortdirection = $request->sortdesc == "true" ? 'desc' : 'asc';
            $query = $query->orderBy($sortby, $sortdirection);
        } else {
            //$query = $query->withTrashed();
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
        $tipo_documento_emitido = null;
        return Inertia::render('EmisionDocumentos/Configuraciones/TipoDocumentoEmitidos/NuevoMostrar', compact('tipo_documento_emitido'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\StoreTipoDocumentoEmitidoRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $input = $request->validate([
            'nombre' => 'required',
            'controlador' => 'required',
        ]);

        $tipo_documento_emitido = new TipoDocumentoEmitido;
        $tipo_documento_emitido->nombre = $request->nombre;
        $tipo_documento_emitido->controlador = $request->controlador;

        if ($tipo_documento_emitido->save()) {
        $result = ['successMessage' => 'Dependencia creada con éxito'];
        } else {
        $result = ['errorMessage' => 'No se pudo crear el Dependencia'];
        }

        return redirect()->route('emision_documentos.configuracion.tipo_documento_emitidos.index')->with($result);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\TipoDocumentoEmitido  $tipoDocumentoEmitido
     * @return \Illuminate\Http\Response
     */
    public function show(TipoDocumentoEmitido $tipo_documento_emitido)
    {
        return Inertia::render('EmisionDocumentos/Configuraciones/TipoDocumentoEmitidos/NuevoMostrar', compact('tipo_documento_emitido'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\TipoDocumentoEmitido  $tipoDocumentoEmitido
     * @return \Illuminate\Http\Response
     */
    public function edit(TipoDocumentoEmitido $tipoDocumentoEmitido)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateTipoDocumentoEmitidoRequest  $request
     * @param  \App\Models\TipoDocumentoEmitido  $tipoDocumentoEmitido
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateTipoDocumentoEmitidoRequest $request, TipoDocumentoEmitido $tipoDocumentoEmitido)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\TipoDocumentoEmitido  $tipoDocumentoEmitido
     * @return \Illuminate\Http\Response
     */
    public function destroy(TipoDocumentoEmitido $tipoDocumentoEmitido)
    {
        //
    }
}
