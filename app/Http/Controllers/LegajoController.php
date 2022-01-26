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
        
        $query = Legajo::select('codigo', 'primer_nombre', 'primer_apellido', 'telefono')
            ->where('codigo', 'like', '%' . $request->filter . '%')
            ->orderBy('solicitudes.created_at', 'asc');
        
        $sortby = $request->sortby;

        if ($sortby && !empty($sortby)) {                        
            $sortdirection = $request->sortdesc == "true" ? 'desc' : 'asc';
            $query = $query->orderBy($sortby, $sortdirection);
        }     

        return $query->paginate($request->size);
    }

    public function show(Request $request){
        return Inertia::render('Escalafon/ListarLegajo');
    }
    
    public function create()
    {
        $legajo = null;
        return Inertia::render('Escalafon/NuevoLegajo');
    }
}
