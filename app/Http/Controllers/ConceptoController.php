<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Concepto;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;

class ConceptoController extends Controller
{
    public function index(Request $request)
    {
        if(!$request->has('page')){
            return Inertia::render('Admin/Conceptos/Listar');
        }

        $query = Concepto::where('nombre', 'like', '%' . $request->filter . '%')->orderBy('id', 'ASC'); 
        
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

    public function show(Concepto $concepto){
        return Inertia::render('Admin/Conceptos/NuevoMostrar', compact('concepto'));
    }
    
    public function create()
    {
        $concepto = null;
        return Inertia::render('Admin/Conceptos/NuevoMostrar', compact('concepto'));
    }

    public function store(Request $request)
    {
        $input = $request->validate([
            'nombre' => 'required',
            // 'estado' => 'required',
        ]);

        $concepto = new Concepto;
        $concepto->nombre = $request->nombre;
        // $concepto->estado = $request->estado;

        if ($concepto->save()) {
            $result = ['successMessage' => 'Concepto creado con éxito'];
        } else {
            $result = ['errorMessage' => 'No se pudo crear el Concepto'];
        }

        return redirect()->route('admin.conceptos.index')->with($result);
    }

    public function update(Request $request, Concepto $concepto)
    {
        $request->validate([
            'nombre' => 'required',
            //'estado' => 'required',
        ]);

        $concepto->nombre = $request->nombre;
        $concepto->estado = $request->estado;

        if ($concepto->update()) {
            $result = ['successMessage' => 'Actualizado con éxito'];
        } else {
            $result = ['errorMessage' => 'No se pudo actualizar'];
        }

        return redirect()->route('admin.conceptos.index')->with($result);
    }

    public function destroy(Concepto $concepto){
        if ($concepto->delete()) {
            $result = ['successMessage' => 'Concepto eliminado con éxito'];
        } else {
            $result = ['errorMessage' => 'No se pudo eliminar el Concepto'];
        }

        return redirect()->back()->with($result);
    }

    public function restore($concepto_id) 
    {                   
        try {
            $concepto = Concepto::withTrashed()->findOrFail($concepto_id);
            $concepto->restore();
            $result = ['successMessage' => 'Concepto restaurado con éxito'];
        }
        catch(\Exception $e) {
            $result = ['errorMessage' => 'No se pudo restaurar el Concepto'];
            \Log::warning('ConceptoController@restore, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());           
        }        

        return redirect()->back()->with($result);
    }
}
