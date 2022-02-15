<?php

namespace App\Http\Controllers;
use App\Models\InformacionRol;
use App\Models\Persona;
use App\Models\Familia;
use App\Models\Archivo;
use App\Models\DocumentoLegajo;
use App\Models\DocumentoIdentidad;
use App\Models\TipoDocumento;
use App\Models\Idioma;
use App\Models\TipoDiscapacidad;
use App\Models\TipoDocumentoLegajo;
use App\Models\Grado;
use App\Models\PersonalRegistro;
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
        $tipo_documentos = TipoDocumento::select('id as value', 'descripcion as text')->orderBy('descripcion', 'ASC')->get();
        $idiomas = Idioma::select('id as value', 'descripcion as text')->orderBy('descripcion', 'ASC')->get();
        $tipo_discapacidades = TipoDiscapacidad::select('id as value', 'descripcion as text')->orderBy('descripcion', 'ASC')->get();
        $grados = Grado::select('id as value', 'descripcion as text')->orderBy('descripcion', 'ASC')->get();
        return Inertia::render('Escalafon/NuevoLegajo', compact('legajo', 'tipo_documentos', 'idiomas','tipo_discapacidades','grados'));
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
        $legajo = null;
        $tipo_documentos = TipoDocumento::select('id as value', 'descripcion as text')->orderBy('descripcion', 'ASC')->get();
        $idiomas = Idioma::select('id as value', 'descripcion as text')->orderBy('descripcion', 'ASC')->get();
        $tipo_discapacidades = TipoDiscapacidad::select('id as value', 'descripcion as text')->orderBy('descripcion', 'ASC')->get();
        $grados = Grado::select('id as value', 'descripcion as text')->orderBy('id', 'ASC')->get();
        return Inertia::render('Escalafon/NuevoLegajo', compact('legajo', 'tipo_documentos', 'idiomas','tipo_discapacidades','grados'));
    }

    public function store(Request $request)
    {
        $persona = new Persona;
        $persona->nombres = $request->nombres;
        $persona->apellido_paterno = $request->apellido_paterno;
        $persona->apellido_materno = $request->apellido_materno;
        $persona->nacionalidad = $request->nacionalidad;
        $persona->sexo = $request->sexo;
        $persona->fecha_nacimiento = $request->fecha_nacimiento;
        $persona->correo_institucional = $request->correo_institucional;
        $persona->correo_principal = $request->correo_principal;
        $persona->telefono = $request->telefono;
        $persona->celular = $request->celular;
        $persona->estado_civil = $request->estado_civil;
        $persona->grupo_sanguineo = $request->grupo_sanguineo;
        $persona->save();

        if($persona->save()){
            $personal_registro = new PersonalRegistro;
            $personal_registro->persona_id = $persona->id;
            $year = now()->year;
            $month = now()->month;
            $personal_registro->path = $year.'/'.$month.'/'.$persona->id;
            $personal_registro->save();

            return response()->json(['errors' => null, 'persona_id' => $persona->id]);
        }
        else{
            return response()->json(['errors' => 'No se pudo crear el Personal', 'persona_id' => null]);
        }
        //return redirect()->route('escalafon.legajos.index')->with($result);
        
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

    public function registrarDocumento(Request $request)
    {
        $this->validate($request, [
            //'documento' => 'file|mimes:pdf|max:2048',
            'documentoForm' => 'required',
        ]);
       
        $newData = $request->all();
        $form = json_decode($newData['documentoForm']);

        try {
            \DB::beginTransaction();

            if($form->es_principal){ // Actualiza el path principal
                $registro = PersonalRegistro::where('persona_id', $form->persona_id)->first();
                $registro->path = substr($registro->path, 0, strrpos($registro->path, '/') + 1) . $form->numero_documento;
                $registro->save();
            }
            $documento_legajo = null;

            if($request->hasfile('documento')){
                $file = $request->file('documento');
                $name = 'Pruebapdf.pdf';
                $registro = PersonalRegistro::where('persona_id', $form->persona_id)->first();
                $file->move(\Storage::path($registro->path), $name);

                $tipo_documento_legajo = TipoDocumentoLegajo::find($form->tipo_documento_legajo_id);

                $archivo= new Archivo();
                $archivo->path = $registro->path . $name;
                $archivo->nombre = "Resolución"; // Preguntar cual es el formato del nombre
                $archivo->extension = $tipo_documento_legajo->extension;
                $archivo->mime = $tipo_documento_legajo->mime;
                $archivo->estado = true;
                $archivo->uploaded_at = now();
                $archivo->user_id = auth()->user()->id;
                $archivo->save();
    
                $documento_legajo = new DocumentoLegajo();
                $documento_legajo->archivo_id = $archivo->id;
                $documento_legajo->tipo_documento_legajo_id = $tipo_documento_legajo->id;
                $documento_legajo->save();
            }

            $documento_identidad = new DocumentoIdentidad;
            $documento_identidad->tipo_documento_id = $form->tipo_documento_id;
            $documento_identidad->documento_legajo_id = $documento_legajo ? $documento_legajo->id : null;
            $documento_identidad->numero_documento = $form->numero_documento;
            $documento_identidad->persona_id = $form->persona_id;
            $documento_identidad->fecha_vencimiento = $form->fecha_vencimiento;
            $documento_identidad->es_principal = $form->es_principal;
            $documento_identidad->save();

            \DB::commit();
        } catch (\Exception $e) {
            \DB::rollBack();
            \Log::warning('subirArchivo, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());
            throw new \Exception("No se pudo crear el documento de identidad");
        }
    }
}
