<?php

namespace App\Http\Controllers;

use App\Http\Requests\FaseStoreRequest;
use App\Http\Requests\FaseUpdateRequest;
use Illuminate\Http\Request;
use App\Models\Fase;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;

class FaseController extends Controller
{
    public function index(Request $request)
    {
        if(!$request->has('page')){
            return Inertia::render('Admin/Fases/Listar');
        }

        $query = Fase::where('descripcion', 'like', '%' . $request->filter . '%'); 
        
        $sortby = $request->sortby;

        if ($sortby && !empty($sortby)) {                        
            $sortdirection = $request->sortdesc == "true" ? 'desc' : 'asc';
            $query = $query->orderBy($sortby, $sortdirection);
        }else {
            $query = $query->withTrashed();
        }    

        return $query->paginate($request->size);
    }  

    public function show(Fase $fase){
        return Inertia::render('Admin/Fases/NuevoMostrar', compact('fase'));
    }
    
    public function create()
    {
        $fase = new Fase();
        $fase->descripcion = "";
        //$fase->estado = "";
        return Inertia::render('Admin/Fases/NuevoMostrar', compact('fase'));
    }

    public function store(FaseStoreRequest $request)
    {
        /*$input = $request->validate([
            'descripcion' => 'required',
            'estado' => 'required|boolean',
        ]);*/

        $fase = new Fase;
        $fase->descripcion = $request->descripcion;
        //$fase->estado = $request->estado;

        if ($fase->save()) {
            $result = ['successMessage' => 'Fase creada con éxito'];
        } else {
            $result = ['errorMessage' => 'No se pudo crear la Fase'];
        }

        return redirect()->route('admin.fases.index')->with($result);
    }

    public function update(FaseUpdateRequest $request, Fase $fase)
    {
        /*$request->validate([
            'descripcion' => 'required',
            'estado' => 'required|boolean',
        ]);*/

        $fase->descripcion = $request->descripcion;
        //$fase->estado = $request->estado;

        if ($fase->update()) {
            $result = ['successMessage' => 'Actualizado con éxito'];
        } else {
            $result = ['errorMessage' => 'No se pudo actualizar'];
        }

        return redirect()->route('admin.fases.index')->with($result);
    }

    public function destroy(Fase $fase){
        if ($fase->delete()) {
            $result = ['successMessage' => 'Fase eliminada con éxito'];
        } else {
            $result = ['errorMessage' => 'No se pudo eliminar la Fase'];
        }

        return redirect()->back()->with($result);
    }

    public function restore($fase_id) 
    {                   
        try {
            $fase = Fase::withTrashed()->findOrFail($fase_id);
            $fase->restore();
            $result = ['successMessage' => 'Fase restaurada con éxito'];
        }
        catch(\Exception $e) {
            $result = ['errorMessage' => 'No se pudo restaurar la Fase'];
            \Log::warning('FaseController@restore, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());           
        }        

        return redirect()->back()->with($result);
    }
}
