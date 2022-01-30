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
        
        $query = Legajo::where('codigo', 'ilike', '%' . $request->filter . '%');
        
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

    public function show(Legajo $legajo){
        return Inertia::render('Escalafon/NuevoLegajo', compact('legajo'));
    }

    public function update(Request $request, Legajo $legajo)
    {
        // dd($request);
        $input = $request->validate([
            'codigo' => 'required',
        ]);

        $legajo->codigo = $request->codigo;
        $legajo->primer_nombre = $request->primer_nombre;
        $legajo->segundo_nombre = $request->segundo_nombre;
        $legajo->primer_apellido = $request->primer_apellido;
        $legajo->segundo_apellido = $request->segundo_apellido;
        $legajo->nacionalidad = $request->nacionalidad;
        $legajo->sexo = $request->sexo;
        $legajo->correo_insitucional = $request->correo_insitucional;
        $legajo->correo_personal = $request->correo_personal;
        $legajo->telefono = $request->telefono;
        $legajo->celular = $request->celular;
        $legajo->estado_civil = $request->estado_civil;
        $legajo->edad = $request->edad;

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

    public function store(Request $request)
    {
        $input = $request->validate([
            'codigo' => 'required',
            'primer_nombre' => 'required',
            'segundo_nombre' => 'required',
            'primer_apellido' => 'required',
            'segundo_apellido' => 'required',
            'nacionalidad' => 'required',
            'sexo' => 'required',
            'correo_insitucional' => 'required',
            'correo_personal' => 'required',
            'telefono' => 'required',
            'celular' => 'required',
            'estado_civil' => 'required',
            'edad' => 'required',
        ]);

        $legajo = new Legajo;
        $legajo->codigo = $request->codigo;
        $legajo->primer_nombre = $request->primer_nombre;
        $legajo->segundo_nombre = $request->segundo_nombre;
        $legajo->primer_apellido = $request->primer_apellido;
        $legajo->segundo_apellido = $request->segundo_apellido;
        $legajo->nacionalidad = $request->nacionalidad;
        $legajo->sexo = $request->sexo;
        $legajo->correo_insitucional = $request->correo_insitucional;
        $legajo->correo_personal = $request->correo_personal;
        $legajo->telefono = $request->telefono;
        $legajo->celular = $request->celular;
        $legajo->estado_civil = $request->estado_civil;
        $legajo->edad = $request->edad;

        if ($legajo->save()) {
            $result = ['successMessage' => 'Legajo creado con éxito'];
        } else {
            $result = ['errorMessage' => 'No se pudo crear el legajo'];
        }

        return redirect()->route('escalafon.legajos.index')->with($result);
    }

    public function destroy(Legajo $legajo){
        if ($legajo->delete()) {
            $result = ['successMessage' => 'Legajo eliminado con éxito'];
        } else {
            $result = ['errorMessage' => 'No se pudo eliminar el Legajo'];
        }

        return redirect()->back()->with($result);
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
