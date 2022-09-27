<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TipoPapeleta;
use Inertia\Inertia;

class TipoPapeletaController extends Controller
{
    public function index(Request $request)
    {
        if(!$request->has('page')){
            return Inertia::render('Control/TiposPapeleta/Listar');
          }
      
          $query = TipoPapeleta::where('id', 'like', '%' . $request->filter . '%')
            ->orderBy('id', 'ASC');
      
          $sortby = $request->sortby;
      
          if ($sortby && !empty($sortby)) {                        
            $sortdirection = $request->sortdesc == "true" ? 'desc' : 'asc';
            $query = $query->orderBy($sortby, $sortdirection);
          }
          else {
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
        $tipo_papeleta = null;
        return Inertia::render('Control/TiposPapeleta/NuevoMostrar', compact('tipo_papeleta'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        
        $request->validate([
            'nombre' => 'required'
        ]);
        $tipo_papeleta = new TipoPapeleta;
        $tipo_papeleta->nombre = $request->nombre;
        
        if ($tipo_papeleta->save()) {
            $result = ['successMessage' => 'Tipo de papeleta de salida creado con éxito'];
        } else {
        $result = ['errorMessage' => 'No se pudo registrar la papeleta de salida'];
        }
        return redirect()->route('control.tipos_papeleta.index')->with($result);
        
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\TipoPapeleta  $tipo_papeleta
     * @return \Illuminate\Http\Response
     */
    public function show($tipo_papeleta)
    {
        $tipo_papeleta = TipoPapeleta::where('id', $tipo_papeleta)->first();
        
        return Inertia::render('Control/TiposPapeleta/NuevoMostrar', compact('tipo_papeleta'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\TipoPapeleta  $tipo_papeleta
     * @return \Illuminate\Http\Response
     */
    public function edit(TipoPapeleta $tipo_papeleta)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Models\TipoPapeleta  $tipo_papeleta
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, TipoPapeleta $tipos_papeletum)
    {
        $request->validate([
            'nombre' => 'required'
        ]);
        $tipos_papeletum->nombre = $request->nombre;

        if ($tipos_papeletum->update()) {
        $result = ['successMessage' => 'Actualizado con éxito'];
        } else {
        $result = ['errorMessage' => 'No se pudo actualizar'];
        }

        return redirect()->route('control.tipos_papeleta.index')->with($result);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\TipoPapeleta  $tipo_papeleta
     * @return \Illuminate\Http\Response
     */
    public function destroy(TipoPapeleta $tipos_papeletum)
    {
        if ($tipos_papeletum->delete()) {
            $result = ['successMessage' => 'Tipo de papeleta eliminada con éxito'];
          } else {
            $result = ['errorMessage' => 'No se pudo eliminar el tipo de papeleta'];
          }
      
          return redirect()->back()->with($result);
    }

    public function restore($tipos_papeletum) 
    {
        \Log::info($tipos_papeletum);
        try {
            $tipos_papeletum = TipoPapeleta::withTrashed()->findOrFail($tipos_papeletum);
            $tipos_papeletum->restore();
            $result = ['successMessage' => 'Tipo de papeleta restaurada con éxito'];
        }
        catch(\Exception $e) {
        $result = ['errorMessage' => 'No se pudo restaurar el tipo de papeleta'];
        \Log::warning('TipoPapeletaController@restore, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());           
        }        

        return redirect()->back()->with($result);
    }

    public function get_tipos_papeleta() {
        $tipos_papeleta = TipoPapeleta::get();
        $tipos = array();
        foreach ($tipos_papeleta as $indice => $tipo) {
            $tipos[$indice]['value'] = $tipo->id;
            $tipos[$indice]['text'] = $tipo->nombre;
        }      
        return $tipos;        
    }
}
