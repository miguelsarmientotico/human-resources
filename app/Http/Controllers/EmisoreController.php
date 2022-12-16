<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEmisoreRequest;
use App\Http\Requests\UpdateEmisoreRequest;
use App\Models\Emisore;
use Illuminate\Http\Request;
use Inertia\Inertia;

class EmisoreController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        if (!$request->has('page')) {
            return Inertia::render('Escalafon/EmisorTipo/Listar');
        }

        $query = Emisore::where('nombre', 'like', '%' . $request->filter . '%')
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
        return Inertia::render('Escalafon/EmisorTipo/NuevoMostrar');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\StoreEmisoreRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $input = $request->validate([
            'nombre' => 'required',
            'descripcion' => 'required',
        ]);

        $emisor = new Emisore;
        $emisor->nombre = $request->nombre;
        $emisor->descripcion = $request->descripcion;

        if ($emisor->save()) {
        $result = ['successMessage' => 'emisor creada con éxito'];
        } else {
        $result = ['errorMessage' => 'No se pudo crear el emisor'];
        }
        //$historial_usuario = new HistorialUsuarioController;
        //$historial = new Request;
        //$historial_t = array(
        //"nombre_tabla" => "dependencias",
        //"statement" => "insert",
        //"element" => $dependencia,
        //);
        //$historial_usuario->store(json_decode(json_encode($historial_t)));
        /*
        $historial_usuario = new HistorialUsuarioController;
        $historial = new Request;
        $historial_t = array(
        "nombre_tabla" => "rol_informacion_documento_legajos",
        "statement" => "insert",
        "element" => $rol_informacion_documento_legajo,
        );
        $historial_usuario->store(json_decode(json_encode($historial_t)));
        */

        return redirect()->route('escalafon.emisores.index')->with($result);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Emisore  $emisore
     * @return \Illuminate\Http\Response
     */
    public function show(Emisore $emisore)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Emisore  $emisore
     * @return \Illuminate\Http\Response
     */
    public function edit(Emisore $emisore)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateEmisoreRequest  $request
     * @param  \App\Models\Emisore  $emisore
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateEmisoreRequest $request, Emisore $emisore)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Emisore  $emisore
     * @return \Illuminate\Http\Response
     */
    public function destroy(Emisore $emisore)
    {
        //
    }
}
