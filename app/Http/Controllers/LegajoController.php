<?php

namespace App\Http\Controllers;
use App\Models\Legajo;
use Illuminate\Http\Request;
use Inertia\Inertia;

class LegajoController extends Controller
{
    public function index(Request $request)
    {
        // Entra aca la primera vez que se carga la pagina
        if(!$request->has('page')){
            return Inertia::render('Escalafon/ListarLegajo');
        }
        
        $query = Legajo::where('id', 'like', '%' . $request->filter . '%')
            ->orderBy('id','ASC');
        
        $sortby = $request->sortby;

        if ($sortby && !empty($sortby)) {                        
            $sortdirection = $request->sortdesc == "true" ? 'desc' : 'asc';
            $query = $query->orderBy($sortby, $sortdirection);
        }     

        return $query->paginate($request->size);
    }

    public function show(Legajo $legajo){
        return Inertia::render('Escalafon/ListarLegajo', compact('legajo'));
    }

    public function update(Request $request, Legajo $legajo)
    {
        $input = $request->validate([
            'codigo' => 'required',
        ]);

        $legajo->codigo = $request->codigo;

        if ($legajo->update()) {
            $result = ['successMessage' => 'Actualizado con éxito'];
        } else {
            $result = ['errorMessage' => 'No se pudo actualizar'];
        }

        return redirect()->route('escalafon.legajos.index')->with($result);
    }
    
    public function create()
    {
        $legajo = null;
        return Inertia::render('Escalafon/NuevoLegajo', compact('legajo'));
    }
    public function restore($id)
    {
        try {
            $legajo = Legajo::withTrashed()->findOrFail($id);
            $legajo->restore();
            $result = ['successMessage' => 'Legajo restaurado con éxito'];
        }
        catch(\Exception $e) {
            $result = ['errorMessage' => 'No se pudo restaurar el Legajo'];
            \Log::warning('LegajoController@restore, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());           
        }        
        return redirect()->back()->with($result);
    }
}
