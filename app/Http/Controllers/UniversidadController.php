<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Universidad;
use Inertia\Inertia;

class UniversidadController extends Controller
{
    public function index(Request $request)
    {
        if (!$request->has('page')) {
            return Inertia::render('Admin/Universidades/Listar');
        }

        $query = Universidad::where('nombre', 'ilike', '%' . $request->filter . '%');

        $sortby = $request->sortby;

        if ($sortby && !empty($sortby)) {
            $sortdirection = $request->sortdesc == "true" ? 'desc' : 'asc';
            $query = $query->orderBy($sortby, $sortdirection);
        }

        return $query->paginate($request->size);
    }

    public function show(Universidad $universidad){
        return Inertia::render('Admin/Universidades/NuevoMostrar', compact('universidad'));  
    }

    public function create()
    {
        $universidad = new Universidad();
        $universidad->tipo = null;
        $universidad->licenciada = true;

        return Inertia::render('Admin/Universidades/NuevoMostrar', compact('universidad'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:191',
            'fecha_creacion' => 'required|date',
            'licenciada' => 'required',
            'tipo' => 'required|in:1,2,3'
        ]);

        try {
            $universidad = new Universidad;

            $universidad->nombre = $request->nombre;
            $universidad->tipo = $request->tipo;
            $universidad->fecha_creacion = $request->fecha_creacion;
            $universidad->status = true;
            $universidad->licenciada = $request->licenciada;
            $universidad->save();
            $result = ['successMessage' => 'Universidad creada con éxito'];
        } catch (\Exception $e) {
            $result = ['errorMessage' => 'No se pudo crear la universidad' . $e];
            \Log::error('UniversidadController@store, Detalle: "' . $e->getMessage() . '" on file ' . $e->getFile() . ':' . $e->getLine());
        }

        return redirect()->route('admin.universidades.index')->with($result);
    }

    public function update(Request $request, Universidad $universidad)
    {
        $request->validate([
            'nombre' => 'required|string|max:191',
            'fecha_creacion' => 'required|date',
            'licenciada' => 'required',
            'tipo' => 'required|in:1,2,3'
        ]);

        try {
            $universidad->nombre = $request->nombre;
            $universidad->tipo = $request->tipo;
            $universidad->fecha_creacion = $request->fecha_creacion;
            $universidad->licenciada = $request->licenciada;
            $universidad->update();

            $result = ['successMessage' => 'Universidad actualizado con éxito'];
        } catch (\Exception $e) {
            $result = ['errorMessage' => 'No se pudo actualizar la universidad' . $e];
            Log::error('UniversidadController@update, Detalle: "' . $e->getMessage() . '" on file ' . $e->getFile() . ':' . $e->getLine());
        }
        return redirect()->route('admin.universidades.index')->with($result);
    }

    public function destroy(Universidad $universidad)
    {
        $universidad->status = false;
        if ($universidad->update()) {
            $result = ['successMessage' => 'Universidad eliminada con éxito'];
        } else {
            $result = ['errorMessage' => 'No se pudo eliminar la universidad'];
        }

        return redirect()->back()->with($result);
    }

    public function restore($universidad_id)
    {
        try {
            $universidad = Universidad::findOrFail($universidad_id);
            $universidad->status = true;
            $universidad->update();
            $result = ['successMessage' => 'Universidad restaurada con éxito'];
        } catch (\Exception $e) {
            $result = ['errorMessage' => 'No se pudo restaurar la universidad'];
            \Log::warning('UniversidadController@restore, Detalle: "' . $e->getMessage() . '" on file ' . $e->getFile() . ':' . $e->getLine());
        }

        return redirect()->back()->with($result);
    }

    public function universidades()
    {
        $universidades = Universidad::select('id', 'nombre')->orderBy('nombre')->get();
        return $universidades;
    }

    public function universidades_lisenciadas()
    {
        $universidades = Universidad::select('id', 'nombre')->where('licenciada', true)->orderBy('nombre')->get();
        return $universidades;
    }

    public function universidades_no_lisenciadas()
    {
        $universidades = Universidad::select('id', 'nombre')->where('licenciada', false)->orderBy('nombre')->get();
        return $universidades;
    }
}
