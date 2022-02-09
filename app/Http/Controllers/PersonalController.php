<?php

namespace App\Http\Controllers;
use App\Models\InformacionRol;
use App\Models\Persona;
use App\Models\Familia;
use App\Models\DocumentoIdentidad;
use Illuminate\Http\Request;
use Inertia\Inertia;

class PersonalController extends Controller
{
    public function index(Request $request)
    {
        if(!$request->has('page')){
            return Inertia::render('Escalafon/ListarLegajo');
        }
        // busca por codigo de trabajador
        $query = Persona::where('nombres', 'ilike', '%' . $request->filter . '%');
        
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
    public function show(Persona $legajo){
        return Inertia::render('Escalafon/NuevoLegajo', compact('legajo'));
    }

    public function update(Request $request, Persona $legajo)
    {
        \Log::info($request);
        dd($request);
        $input = $request->validate([
            'id' => 'required',
        ]);
        dd($legajo);

        $legajo->nombres = $request->nombres;
        $legajo->apellido_paterno = $request->apellido_paterno;
        $legajo->apellido_materno = $request->apellido_materno;
        $legajo->nacionalidad = $request->nacionalidad;
        $legajo->sexo = $request->sexo;
        $legajo->edad = $request->edad;
        $legajo->correo_institucional = $request->correo_institucional;
        $legajo->correo_principal = $request->correo_principal;
        $legajo->telefono = $request->telefono;
        $legajo->celular = $request->celular;
        $legajo->estado_civil = $request->estado_civil;
        $legajo->grupo_sanguineo = $request->grupo_sanguineo;
        $legajo->fecha_nacimiento = $request->fecha_nacimiento;

        if ($legajo->update()) {
            $result = ['successMessage' => 'Actualizado con éxito'];
        } else {
            $result = ['errorMessage' => 'No se pudo actualizar'];
        }

        return redirect()->route('escalafon.legajos.index')->with($result);
    }

    public function create()
    {
        //$legajo = null;
        return Inertia::render('Escalafon/NuevoLegajo');
    }
    public function store(Request $request)
    {
        $legajo = new Persona;
        $legajo->nombres = $request->nombres;
        $legajo->apellido_paterno = $request->apellido_paterno;
        $legajo->apellido_materno = $request->apellido_materno;
        $legajo->nacionalidad = $request->nacionalidad;
        $legajo->sexo = $request->sexo;
        $legajo->edad = $request->edad;
        $legajo->correo_institucional = $request->correo_institucional;
        $legajo->correo_principal = $request->correo_principal;
        $legajo->telefono = $request->telefono;
        $legajo->celular = $request->celular;
        $legajo->estado_civil = $request->estado_civil;
        $legajo->grupo_sanguineo = $request->grupo_sanguineo;
        $legajo->fecha_nacimiento = $request->fecha_nacimiento;

        $legajo->save();

        $dni = new DocumentoIdentidad;
        $dni->tipo_documento_id = $request->tipo_documento;
        $dni->numero_documento = $request->numero_documento;
        $dni->persona_id = $legajo->id;
        $dni->save();

        if($legajo->save()){
            $result = ['successMessage' => 'Personal creado con éxito'];
        }
        else{
            $result = ['errorMessage' => 'No se pudo crear el Personal'];
        }
        return redirect()->route('escalafon.legajos.index')->with($result);
    }
    public function destroy(Persona $legajo){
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
            $legajo = Persona::withTrashed()->findOrFail($id);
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
