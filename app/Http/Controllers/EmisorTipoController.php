<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Inertia\Inertia;
use App\Http\Requests\StoreEmisorTipoRequest;
use App\Http\Requests\UpdateEmisorTipoRequest;
use App\Models\EmisorTipo;
use App\Models\TipoDocumentoEmitido;
use App\Models\InfoDocumentoEmitido;

class EmisorTipoController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        if (!$request->has('page')) {
            return Inertia::render('EmisionDocumentos/Configuraciones/EmisorTipos/Listar');
        }

        $query = EmisorTipo::where('nombre', 'like', '%' . $request->filter . '%')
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
        $emisor_tipo = null;
        $tipo_documento_emitidos = TipoDocumentoEmitido::select('*')->get();
        return Inertia::render('EmisionDocumentos/Configuraciones/EmisorTipos/NuevoMostrar', compact('emisor_tipo', 'tipo_documento_emitidos'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\StoreEmisorTipoRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $input = $request->validate([
            'nombre' => 'required',
            'descripcion' => 'required',
        ]);

        $emisor_tipo = new EmisorTipo;
        $emisor_tipo->nombre = $request->nombre;
        $emisor_tipo->descripcion = $request->descripcion;

        if ($emisor_tipo->save()) {
        $result = ['successMessage' => 'Dependencia creada con éxito'];
        } else {
        $result = ['errorMessage' => 'No se pudo crear el Dependencia'];
        }
        foreach($request->tipo_documento_emitidos as $tipo_documento_emitido_id){
            $info_documento_emitido = new InfoDocumentoEmitido;
            $info_documento_emitido->emisor_tipo_id = $emisor_tipo->id;
            $info_documento_emitido->tipo_documento_emitido_id = $tipo_documento_emitido_id;
            if($info_documento_emitido->save()){
                $result = ['successMessage' => 'Dependencia eliminada con éxito'];
            }
            else{
                $result = ['errorMessage' => 'No se pudo eliminar el Dependencia'];
            }
        }

        return redirect()->route('emision_documentos.configuracion.emisor_tipo.index')->with($result);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\EmisorTipo  $emisorTipo
     * @return \Illuminate\Http\Response
     */
    public function show(EmisorTipo $emisorTipo)
    {
        return Inertia::render('EmisionDocumentos/Configuraciones/EmisorTipos/NuevoMostrar', compact('emisor_tipo'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\EmisorTipo  $emisorTipo
     * @return \Illuminate\Http\Response
     */
    public function edit(EmisorTipo $emisorTipo)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateEmisorTipoRequest  $request
     * @param  \App\Models\EmisorTipo  $emisorTipo
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateEmisorTipoRequest $request, EmisorTipo $emisorTipo)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\EmisorTipo  $emisorTipo
     * @return \Illuminate\Http\Response
     */
    public function destroy(EmisorTipo $emisorTipo)
    {
        //
    }
}
