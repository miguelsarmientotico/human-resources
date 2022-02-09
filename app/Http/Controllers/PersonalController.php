<?php

namespace App\Http\Controllers;
use App\Models\InformacionRol;
use App\Models\Persona;
use App\Models\Familia;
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
        $query = Persona::where('codigo', 'ilike', '%' . $request->filter . '%');
        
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
        // dd($request);
        $input = $request->validate([
            'id' => 'required',
        ]);
        // $legajo->id = $request->id;
        // $legajo->codigo = $request->codigo;
        // $legajo->estado = $request->estado;
        // $legajo->vinculo_laboral = $request->vinculo_laboral;
        // $legajo->duracion_semanal_actividades = $request->duracion_semanal_actividades;
        // $legajo->categoria = $request->categoria;
        // $legajo->observacion = $request->observacion;
        // $legajo->cargo_laboral_id = $request->cargo_laboral_id;
        // $legajo->estudio_id = $request->estudio_id;
        // $legajo->historial_id = $request->historial_id;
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
        // $input = $request->validate([
        //     'id' => 'required',
        // ]);
        $legajo = new Persona;
        // $legajo->id = 3;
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

        // if ($legajo->save()) {
        //     $persona = new Persona;
        //     $persona->nombres = $request->nombres;
        //     $persona->documento_identidad_id = 1;
        //     $persona->apellido_paterno = $request->apellido_paterno;
        //     $persona->apellido_materno = $request->apellido_materno;
        //     $persona->info_direccion_id = 1;
        //     $persona->nacionalidad = $request->nacionalidad;
        //     $persona->sexo = $request->sexo;
        //     $persona->edad = $request->edad;
        //     $persona->correo_institucional = $request->correo_institucional;
        //     $persona->correo_principal = $request->correo_principal;
        //     $persona->telefono = $request->telefono;
        //     $persona->celular = $request->celular;
        //     $persona->estado_civil = $request->estado_civil;
        //     $persona->grupo_sanguineo = $request->grupo_sanguineo;
        //     if($persona->save()){
        //         $familiar = new Familia;
        //         // TITULAR TRABAJADOR UNSA
        //         $familiar->persona_id=1;
        //         // FAMILIAR CONYUGUE 
        //         $familiar->familiar_id=1;
        //         $familiar->tipo_familiar_id=1;
        //         $conyuge = new Persona;
        //         $conyuge->nombres = $request->nombresC;
        //         $conyuge->documento_identidad_id = 1;
        //         $conyuge->apellido_paterno = $request->apellido_paternoC;
        //         $conyuge->apellido_materno = $request->apellido_maternoC;
        //         $conyuge->info_direccion_id = 1;
        //         $conyuge->nacionalidad = $request->nacionalidadC;
        //         $conyuge->sexo = $request->sexoC;
        //         $conyuge->edad = $request->edadC;
        //         $conyuge->correo_institucional = "N/D";
        //         $conyuge->correo_principal = $request->correo_principalC;
        //         $conyuge->telefono = $request->telefonoC;
        //         $conyuge->celular = $request->celularC;
        //         $conyuge->estado_civil = "N/D";
        //         $conyuge->grupo_sanguineo = "N/D";
        //         $familiar->save();
        if($legajo->save()){
            $result = ['successMessage' => 'Familiar creado con éxito'];
        }
        else{

            $result = ['errorMessage' => 'No se pudo crear el Familiar'];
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
