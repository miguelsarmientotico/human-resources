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
use App\Models\InfoDiscapacidad;
use App\Models\Grado;
use App\Models\Institucion;
use App\Models\InfoIdioma;
use App\Models\InfoDireccion;
use App\Models\Estudio;
use Illuminate\Http\Request;
use Inertia\Inertia;

class PersonalController extends Controller
{
    public function index(Request $request)
    {
        if(!$request->has('page')){
            return Inertia::render('Escalafon/ListarLegajo');
        }
        $query = Persona::where('nombres', 'ilike', '%' . $request->filter . '%')
            ->whereNotNull('path')
            ->orderBy('id', 'ASC');
        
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
    public function show(Persona $personal){
        $info_documentos = DocumentoIdentidad::join('tipo_documentos as td', 'td.id', 'documento_identidades.tipo_documento_id')
            ->select('documento_identidades.*', 'td.descripcion')
            ->where('documento_identidades.persona_id', $personal->id)
            ->orderBy('id', 'ASC')
            ->get();

        $ubicaciones = InfoDireccion::join('ubigeos as u', 'u.id', 'info_direcciones.ubigeo_id')
            ->select('info_direcciones.*', 'u.*')
            ->where('info_direcciones.persona_id', $personal->id)
            ->get();

        $idiomas = InfoIdioma::join('idiomas as i', 'i.id', 'info_idiomas.idioma_id')
            ->select('info_idiomas.*', 'i.descripcion')
            ->where('info_idiomas.persona_id', $personal->id)
            ->orderBy('id', 'ASC')
            ->get();

        $estudios = Estudio::join('grados as g', 'g.id', 'estudios.grado_id')->join('instituciones as i', 'i.id', 'estudios.institucion_id')
            ->select('estudios.*', 'g.descripcion as grado', 'i.descripcion as institucion')
            ->where('estudios.persona_id', $personal->id)
            ->orderBy('id', 'ASC')
            ->get();

        $familiares = Familia::join('tipo_familiares as f', 'f.id', 'familiares.tipo_familiar_id')->join('personas as p', 'p.id', 'familiares.familiar_persona_id')
            ->select('familiares.*', 'f.descripcion', 'p.*')
            ->where('familiares.titular_persona_id', $personal->id)
            ->orderBy('id', 'ASC')
            ->get();

        return Inertia::render('Escalafon/NuevoLegajo', compact('personal', 'info_documentos', 'ubicaciones', 'idiomas', 'estudios', 'familiares'));
    }

    public function create()
    {
        $persona = null;
        $tipo_documentos = TipoDocumento::select('id as value', 'descripcion as text')->orderBy('descripcion', 'ASC')->get();
        $idiomas = Idioma::select('id as value', 'descripcion as text')->orderBy('descripcion', 'ASC')->get();
        $tipo_discapacidades = TipoDiscapacidad::select('id as value', 'descripcion as text')->orderBy('descripcion', 'ASC')->get();
        $grados = Grado::select('id as value', 'descripcion as text')->orderBy('id', 'ASC')->get();
        return Inertia::render('Escalafon/NuevoLegajo', compact('persona', 'tipo_documentos', 'idiomas','tipo_discapacidades','grados'));
    }

    public function store(Request $request)
    {
        try {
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
            $year = now()->year;
            $persona->path = $year.'/';
            $persona->save();

            $msg = "Personal registrado exitosamente!";
            return response()->json(['status' => true, 'mensaje' => $msg, 'persona_id' => $persona->id]);

        } catch (\Exception $e) {
            \Log::warning('PersonalController@store, Detalle: "' . $e->getMessage() . '" on file ' . $e->getFile() . ':' . $e->getLine());
            $msg = "No se pudo registrar el Personal.";
            return response()->json(['status' => false, 'mensaje' => $msg, 'persona_id' => null]);
        }
    }

    public function update(Request $request, Persona $personal)
    {
        try {
            $personal->nombres = $request->nombres;
            $personal->apellido_paterno = $request->apellido_paterno;
            $personal->apellido_materno = $request->apellido_materno;
            $personal->nacionalidad = $request->nacionalidad;
            $personal->sexo = $request->sexo;
            $personal->fecha_nacimiento = $request->fecha_nacimiento;
            $personal->correo_institucional = $request->correo_institucional;
            $personal->correo_principal = $request->correo_principal;
            $personal->telefono = $request->telefono;
            $personal->celular = $request->celular;
            $personal->estado_civil = $request->estado_civil;
            $personal->grupo_sanguineo = $request->grupo_sanguineo;
            $personal->update();

            $msg = "Personal actualizado exitosamente!";
            return response()->json(['status' => true, 'mensaje' => $msg]);

        } catch (\Exception $e) {
            \Log::warning('PersonalController@store, Detalle: "' . $e->getMessage() . '" on file ' . $e->getFile() . ':' . $e->getLine());
            $msg = "No se pudo actualizar el Personal.";
            return response()->json(['status' => false, 'mensaje' => $msg]);
        }
    }

    public function registrarFamiliares(Request $request){

        $this->validate($request, [
            "form_nacimiento.ubigeo_id" => 'required',
            "form_nacimiento.direccion" => 'required|max:250',
            "form_nacimiento.referencia" => 'required|max:250',
        ]);
        try {
            \DB::beginTransaction();

            $info_direccion_nacimiento = new InfoDireccion;
            $info_direccion_nacimiento->ubigeo_id = $request->form_nacimiento["ubigeo_id"];
            $info_direccion_nacimiento->direccion = $request->form_nacimiento["direccion"];
            $info_direccion_nacimiento->referencia = $request->form_nacimiento["referencia"];
            $info_direccion_nacimiento->tipo = $request->form_nacimiento["tipo"];
            $info_direccion_nacimiento->persona_id = $request->persona_id;;
            $info_direccion_nacimiento->save();

            $familia = new Persona;
            $familia->nombres = $request->form_familiar["nombres"];
            $familia->apellido_paterno = $request->form_familiar["apellido_paterno"];
            $familia->apellido_materno = $request->form_familiar["apellido_materno"];
            $familia->nacionalidad = $request->form_familiar["nacionalidad"];
            $familia->sexo = $request->form_familiar["sexo"];
            $familia->fecha_nacimiento = $request->form_familiar["fecha_nacimiento"];
            // $familia->correo_institucional = $request->form_familiar["correo_institucional"];
            $familia->correo_principal = $request->form_familiar["correo_principal"];
            $familia->telefono = $request->form_familiar["telefono"];
            $familia->celular = $request->form_familiar["celular"];
            $familia->estado_civil = $request->form_familiar["estado_civil"];
            // $familia->grupo_sanguineo = $request->form_familiar["grupo_sanguineo"];
            $familia->save();

            $tipo_familiar = new Familia;
            $tipo_familiar->titular_persona_id = $request->persona_id;
            $tipo_familiar->familiar_persona_id = $familia->id;
            $tipo_familiar->tipo_familiar_id = $request->familia_id;
            $tipo_familiar->save();

            \DB::commit();
            $msg = "Familiar registrado exitosamente!";
            return response()->json(['status' => true, 'mensaje' => $msg]);
        } catch (\Exception $e) {
            \DB::rollBack();
            \Log::warning('registrarDirecciones, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());
            $msg = "No se pudo registrar las familiar.";
            return response()->json(['status' => false, 'mensaje' => $msg]);
        }
        if($persona->save()){
            $msg = "Personal registrado exitosamente!";
            return response()->json(['status' => true, 'mensaje' => $msg]);
        }
        else{
            $msg = "No se pudo registrar el Personal.";
            return response()->json(['status' => false, 'mensaje' => $msg]);
        }
    }
    public function destroy(Persona $persona){
        if ($persona->delete()) {
            $result = ['successMessage' => 'Personal eliminado con éxito'];
        } else {
            $result = ['errorMessage' => 'No se pudo eliminar el Personal'];
        }

        return redirect()->back()->with($result);
    }

    public function restore($id)
    {
        try {
            $persona = Persona::withTrashed()->findOrFail($id);
            $persona->restore();
            $result = ['successMessage' => 'Personal restaurado con éxito'];
        }
        catch(\Exception $e) {
            $result = ['errorMessage' => 'No se pudo restaurar el Personal'];
            \Log::warning('PersonaController@restore, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());           
        }        
        return redirect()->back()->with($result);
    }

    public function registrarDocumento(Request $request)
    {
        $this->validate($request, [
            'documentoForm' => 'required',
        ]);
        $newData = $request->all();
        $form = json_decode($newData['documentoForm']);

        try {
            \DB::beginTransaction();

            if($form->es_principal){ // Actualiza el path principal
                $persona = Persona::find($form->persona_id);
                $persona->path = substr($persona->path, 0, strrpos($persona->path, '/') + 1) . $form->numero_documento;
                $persona->save();
            }
            $documento_legajo = null;

            if($request->hasfile('documento')){
                $this->validate($request, [
                    'documento' => 'file|mimes:pdf|max:2048',
                ]);

                $tipo_documento_legajo = TipoDocumentoLegajo::find($form->tipo_documento_legajo_id);
                $tipo_documento = TipoDocumento::find($form->tipo_documento_id);

                $file = $request->file('documento');
                $name = $this->getNombreArchivo($tipo_documento_legajo->nombre, $tipo_documento->descripcion, $form->numero_documento);
                $persona = Persona::find($form->persona_id);
                $file->move(\Storage::path($persona->path), $name);

                $archivo= new Archivo();
                $archivo->path = $persona->path .'/'. $name;
                $archivo->nombre = $name;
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
            $documento_identidad->servicio_militar = $form ? $form->servicio_militar : null;
            $documento_identidad->arma_militar = $form ? $form->arma_militar : null;
            $documento_identidad->clase_militar = $form ? $form->clase_militar : null;
            $documento_identidad->grado_militar = $form ? $form->grado_militar : null;
            $documento_identidad->categoria_licencia = $form ? $form->categoria_licencia : null;
            $documento_identidad->save();

            \DB::commit();
            $msg = "Documento de identidad registrado exitosamente!";
            return response()->json(['status' => true, 'mensaje' => $msg]);
        } catch (\Exception $e) {
            \DB::rollBack();
            \Log::warning('registrarDocumento, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());
            $msg = "No se pudo registrar el Documento de identidad.";
            return response()->json(['status' => false, 'mensaje' => $msg]);
        }
    }

    public function registrarIdioma(Request $request)
    {
        $this->validate($request, [
            'idiomaForm' => 'required',
        ]);
        $newData = $request->all();
        $form = json_decode($newData['idiomaForm']);

        try {
            \DB::beginTransaction();
            $documento_legajo = null;

            if($request->hasfile('documento')){
                $this->validate($request, [
                    'documento' => 'file|mimes:pdf|max:2048',
                ]);
                $doc_identidad = DocumentoIdentidad::where('persona_id', $form->persona_id)->where('es_principal', true)->first();
                $numero_documento = $doc_identidad->numero_documento;

                $tipo_documento_legajo = TipoDocumentoLegajo::find($form->tipo_documento_legajo_id);
                $idioma = Idioma::find($form->idioma_id);

                $file = $request->file('documento');
                $name = $this->getNombreArchivo($tipo_documento_legajo->nombre, $idioma->descripcion, $numero_documento);
                $persona = Persona::find($form->persona_id);
                $file->move(\Storage::path($persona->path), $name);

                $archivo= new Archivo();
                $archivo->path = $persona->path .'/'. $name;
                $archivo->nombre = $name;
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

            $registro_idioma = new InfoIdioma;
            $registro_idioma->idioma_id = $form->idioma_id;
            $registro_idioma->documento_legajo_id = $documento_legajo ? $documento_legajo->id : null;
            $registro_idioma->es_principal = $form->es_principal;
            $registro_idioma->nivel_conversacion = $form->nivel_conversacion;
            $registro_idioma->nivel_escritura = $form->nivel_escritura;
            $registro_idioma->persona_id = $form->persona_id;
            $registro_idioma->save();

            \DB::commit();
            $msg = "Idioma registrado exitosamente!";
            return response()->json(['status' => true, 'mensaje' => $msg]);
        } catch (\Exception $e) {
            \DB::rollBack();
            \Log::warning('registrarIdioma, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());
            $msg = "No se pudo registrar el Idioma.";
            return response()->json(['status' => false, 'mensaje' => $msg]);
        }
    }

    public function registrarDiscapacidad(Request $request)
    {
        $this->validate($request, [
            'discapacidadForm' => 'required',
        ]);
        $newData = $request->all();
        $form = json_decode($newData['discapacidadForm']);

        try {
            \DB::beginTransaction();
            $documento_legajo = null;
            
            if($request->hasfile('documento')){
                $this->validate($request, [
                    'documento' => 'file|mimes:pdf|max:2048',
                ]);
                $doc_identidad = DocumentoIdentidad::where('persona_id', $form->persona_id)->where('es_principal', true)->first();
                $numero_documento = $doc_identidad->numero_documento;    

                $tipo_documento_legajo = TipoDocumentoLegajo::find($form->tipo_documento_legajo_id);
                $discapacidad = TipoDiscapacidad::find($form->tipo_discapacidad_id);

                $file = $request->file('documento');
                $name = $this->getNombreArchivo($tipo_documento_legajo->nombre, $discapacidad->descripcion, $numero_documento);
                $persona = Persona::find($form->persona_id);
                $file->move(\Storage::path($persona->path), $name);

                $archivo= new Archivo();
                $archivo->path = $persona->path .'/'. $name;
                $archivo->nombre = $name;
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

            $registro_discapacidad = new InfoDiscapacidad;
            $registro_discapacidad->tipo_discapacidad_id = $form->tipo_discapacidad_id;
            $registro_discapacidad->documento_legajo_id = $documento_legajo ? $documento_legajo->id : null;
            $registro_discapacidad->persona_id = $form->persona_id;
            $registro_discapacidad->save();

            \DB::commit();
            $msg = "Discapacidad registrada exitosamente!";
            return response()->json(['status' => true, 'mensaje' => $msg]);
        } catch (\Exception $e) {
            \DB::rollBack();
            \Log::warning('registrarDiscapacidad, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());
            // throw new \Exception("No se pudo registrar la discapacidad");
            $msg = "No se pudo registrar la discapacidad.";
            return response()->json(['status' => false, 'mensaje' => $msg]);
        }
    }

    public function registrarEstudio(Request $request)
    {
        $this->validate($request, [
            'estudioForm' => 'required',
        ]);
       
        $newData = $request->all();
        $form = json_decode($newData['estudioForm']);

        try {
            \DB::beginTransaction();
            $documento_legajo = null;

            if($request->hasfile('documento')){
                $this->validate($request, [
                    'documento' => 'file|mimes:pdf|max:2048',
                ]);

                $doc_identidad = DocumentoIdentidad::where('persona_id', $form->persona_id)->where('es_principal', true)->first();
                $numero_documento = $doc_identidad->numero_documento;   

                $tipo_documento_legajo = TipoDocumentoLegajo::find($form->tipo_documento_legajo_id);
                $grado = Grado::find($form->grado_id);

                $file = $request->file('documento');
                $name = $this->getNombreArchivo($tipo_documento_legajo->nombre, $grado->descripcion, $numero_documento);
                $persona = Persona::find($form->persona_id);
                $file->move(\Storage::path($persona->path), $name);

                $archivo= new Archivo();
                $archivo->path = $persona->path .'/'. $name;
                $archivo->nombre = $name;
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

            $registro_estudio = new Estudio;
            $registro_estudio->grado_id = $form->grado_id;
            $registro_estudio->documento_legajo_id = $documento_legajo ? $documento_legajo->id : null;
            $registro_estudio->escuela_grado = $form->descripcion_grado;
            $registro_estudio->institucion_id = $form->institucion_id;
            $registro_estudio->fecha_obtencion = $form->fecha_obtencion;
            $registro_estudio->validado_sunedu = $form->validado_sunedu;
            $registro_estudio->persona_id = $form->persona_id;
            $registro_estudio->save();

            \DB::commit();
            $msg = "Estudio registrada exitosamente!";
            return response()->json(['status' => true, 'mensaje' => $msg]);
        } catch (\Exception $e) {
            \DB::rollBack();
            \Log::warning('registrarEstudio, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());
            // throw new \Exception("No se pudo registrar el estudio");
            $msg = "No se pudo registrar el Estudio.";
            return response()->json(['status' => false, 'mensaje' => $msg]);
        }
    }
    
    public function getNombreArchivo($documento_legajo, $descripcion, $num_doc)
    {
        return strtolower($this->eliminar_acentos($documento_legajo.'_'.$descripcion.'_'.$num_doc.'_'.now()->format('Y-M-D_H:m:s').'.pdf'));
    }

    function eliminar_acentos($cadena){
        //Reemplazamos la A y a
		$cadena = str_replace(
            array('Á', 'À', 'Â', 'Ä', 'á', 'à', 'ä', 'â', 'ª'),
            array('A', 'A', 'A', 'A', 'a', 'a', 'a', 'a', 'a'),
            $cadena
            );
     
            //Reemplazamos la E y e
            $cadena = str_replace(
            array('É', 'È', 'Ê', 'Ë', 'é', 'è', 'ë', 'ê'),
            array('E', 'E', 'E', 'E', 'e', 'e', 'e', 'e'),
            $cadena );
     
            //Reemplazamos la I y i
            $cadena = str_replace(
            array('Í', 'Ì', 'Ï', 'Î', 'í', 'ì', 'ï', 'î'),
            array('I', 'I', 'I', 'I', 'i', 'i', 'i', 'i'),
            $cadena );
     
            //Reemplazamos la O y o
            $cadena = str_replace(
            array('Ó', 'Ò', 'Ö', 'Ô', 'ó', 'ò', 'ö', 'ô'),
            array('O', 'O', 'O', 'O', 'o', 'o', 'o', 'o'),
            $cadena );
     
            //Reemplazamos la U y u
            $cadena = str_replace(
            array('Ú', 'Ù', 'Û', 'Ü', 'ú', 'ù', 'ü', 'û'),
            array('U', 'U', 'U', 'U', 'u', 'u', 'u', 'u'),
            $cadena );
     
            //Reemplazamos la N, n, C y c
            $cadena = str_replace(
            array('Ñ', 'ñ', 'Ç', 'ç'),
            array('N', 'n', 'C', 'c'),
            $cadena
            );
            
            return $cadena;
    }

    public function registrarDirecciones(Request $request)
    {
        $this->validate($request, [
            "form_nacimiento.ubigeo_id" => 'required',
            "form_nacimiento.direccion" => 'required|max:250',
            "form_nacimiento.referencia" => 'required|max:250',
            "form_direccion.ubigeo_id" => 'required',
            "form_direccion.direccion" => 'required|max:250',
            "form_direccion.referencia" => 'required|max:250',
            "form_dni.ubigeo_id" => 'required',
            "form_dni.direccion" => 'required|max:250',
            "form_dni.referencia" => 'required|max:250',
        ]);

        try {
            \DB::beginTransaction();

            $info_direccion_nacimiento = new InfoDireccion;
            $info_direccion_nacimiento->ubigeo_id = $request->form_nacimiento["ubigeo_id"];
            $info_direccion_nacimiento->direccion = $request->form_nacimiento["direccion"];
            $info_direccion_nacimiento->referencia = $request->form_nacimiento["referencia"];
            $info_direccion_nacimiento->tipo = $request->form_nacimiento["tipo"];
            $info_direccion_nacimiento->persona_id = $request->form_nacimiento["persona_id"];
            $info_direccion_nacimiento->save();

            $info_direccion_actual = new InfoDireccion;
            $info_direccion_actual->ubigeo_id = $request->form_direccion["ubigeo_id"];
            $info_direccion_actual->direccion = $request->form_direccion["direccion"];
            $info_direccion_actual->referencia = $request->form_direccion["referencia"];
            $info_direccion_actual->tipo = $request->form_direccion["tipo"];
            $info_direccion_actual->persona_id = $request->form_nacimiento["persona_id"];
            $info_direccion_actual->save();

            $info_direccion_dni = new InfoDireccion;
            $info_direccion_dni->ubigeo_id = $request->form_dni["ubigeo_id"];
            $info_direccion_dni->direccion = $request->form_dni["direccion"];
            $info_direccion_dni->referencia = $request->form_dni["referencia"];
            $info_direccion_dni->tipo = $request->form_dni["tipo"];
            $info_direccion_dni->persona_id = $request->form_nacimiento["persona_id"];
            $info_direccion_dni->save();

            \DB::commit();
            $msg = "Direcciones registradas exitosamente!";
            return response()->json(['status' => true, 'mensaje' => $msg]);
        } catch (\Exception $e) {
            \DB::rollBack();
            \Log::warning('registrarDirecciones, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());
            $msg = "No se pudo registrar las direcciones.";
            return response()->json(['status' => false, 'mensaje' => $msg]);
        }
    }

    public function getPersonaDetalle(Persona $persona)
    {
        $query = Persona::where('personas.id', $persona->id)->first();
        return $query;
    }

    public function getDocumentosDetalle(Persona $persona)
    {
        $query = DocumentoIdentidad::join('tipo_documentos as td', 'td.id', 'documento_identidades.tipo_documento_id')
            ->select('documento_identidades.*', 'td.descripcion')
            ->where('documento_identidades.persona_id', $persona->id)
            ->get();
        return $query;
    }

    public function getUbicacionesDetalle(Persona $persona)
    {
        $query = InfoDireccion::join('ubigeos as u', 'u.id', 'info_direcciones.ubigeo_id')
            ->select('info_direcciones.*', 'u.*')
            ->where('info_direcciones.persona_id', $persona->id)
            ->get();
        
        foreach($query as $q)
        {
            if($q->ubigeo_info->parent_id != null){
                $q->distrito = $q->ubigeo_info->description;
                $q->provincia = $q->ubigeo_info->ubigeo_parent->description;
                $q->departamento = $q->ubigeo_info->ubigeo_parent->ubigeo_parent->description;
                $q->pais = $q->ubigeo_info->ubigeo_parent->ubigeo_parent->ubigeo_parent->description;
            } else {
                $q->pais = $q->ubigeo_info->description;
            }
        }
        return $query;
    }

    public function getIdiomas(Persona $persona)
    {
        $query = InfoIdioma::join('idiomas as i', 'i.id', 'info_idiomas.idioma_id')
            ->select('info_idiomas.*', 'i.descripcion')
            ->where('info_idiomas.persona_id', $persona->id)
            ->get();
        return $query;
    }

    public function getEstudios(Persona $persona)
    {   
        $query = Estudio::join('grados as g', 'g.id', 'estudios.grado_id')->join('instituciones as i', 'i.id', 'estudios.institucion_id')
            ->select('estudios.*', 'g.descripcion as grado', 'i.descripcion as institucion')
            ->where('estudios.persona_id', $persona->id)
            ->get();
        return $query;
    }

    public function getFamiliar(Persona $persona)
    {
        $query = Familia::join('tipo_familiares as f', 'f.id', 'familiares.tipo_familiar_id')->join('personas as p', 'p.id', 'familiares.familiar_persona_id')
            ->select('familiares.*', 'f.descripcion', 'p.*')
            ->where('familiares.titular_persona_id', $persona->id)
            ->get();
        return $query;
    }
}

