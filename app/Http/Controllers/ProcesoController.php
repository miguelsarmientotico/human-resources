<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProcesoStoreRequest;
use App\Http\Requests\ProcesoUpdateRequest;
use Illuminate\Http\Request;
use App\Models\Proceso;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;

class ProcesoController extends Controller
{
    /*public function index()
    {
        $procesos = Proceso::all();
        return Inertia::render('Admin/Procesos/Listar', compact('procesos'));
    }*/

    public function index(Request $request)
    {
        if(!$request->has('page')){
            return Inertia::render('Admin/Procesos/Listar');
        }

        $query = Proceso::where('descripcion', 'like', '%' . $request->filter . '%'); 
        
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

    public function show(Proceso $proceso){
        return Inertia::render('Admin/Procesos/NuevoMostrar', compact('proceso'));
    }

    public function create()
    {
        $proceso = new Proceso();
        $proceso->descripcion = "";
        //$proceso->estado = "";
        return Inertia::render('Admin/Procesos/NuevoMostrar', compact('proceso'));
    }

    public function store(ProcesoStoreRequest $request)
    {
        /*$input = $request->validate([
            'descripcion' => 'required',
            'estado' => 'required|boolean',
        ]);*/

        $proceso = new Proceso;
        $proceso->descripcion = $request->descripcion;
        //$proceso->estado = $request->estado;

        if ($proceso->save()) {
            $result = ['successMessage' => 'Proceso creado con éxito'];
        } else {
            $result = ['errorMessage' => 'No se pudo crear el proceso'];
        }

        return redirect()->route('admin.procesos.index')->with($result);  
    }

    public function update(ProcesoUpdateRequest $request, Proceso $proceso)
    {
        /*$request->validate([
            'descripcion' => 'required',
            'estado' => 'required|boolean',
        ]);*/

        $proceso->descripcion = $request->descripcion;
        //$proceso->estado = $request->estado;

        if ($proceso->update()) {
            $result = ['successMessage' => 'Actualizado con éxito'];
        } else {
            $result = ['errorMessage' => 'No se pudo actualizar'];
        }

        return redirect()->route('admin.procesos.index')->with($result);
    }

    public function destroy(Proceso $proceso){
        if ($proceso->delete()) {
            $result = ['successMessage' => 'Proceso eliminado con éxito'];
        } else {
            $result = ['errorMessage' => 'No se pudo eliminar el Proceso'];
        }

        return redirect()->back()->with($result);
    }

    public function restore($proceso_id) 
    {                   
        try {
            $proceso = Proceso::withTrashed()->findOrFail($proceso_id);
            $proceso->restore();
            $result = ['successMessage' => 'Proceso restaurado con éxito'];
        }
        catch(\Exception $e) {
            $result = ['errorMessage' => 'No se pudo restaurar el Proceso'];
            \Log::warning('ProcesoController@restore, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());           
        }        

        return redirect()->back()->with($result);
    }
}
