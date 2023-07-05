<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\StoreTempCvDatoPersonalRequest;
use App\Http\Requests\UpdateTempCvDatoPersonalRequest;
use App\Models\TempCvDatoPersonal;
use App\Models\TempInfoCv;
use Illuminate\Http\Request;
use App\Models\CvDatoPersonal;
use App\Models\Persona;
use Symfony\Component\ErrorHandler\Debug;

class TempCvDatoPersonalController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\StoreTempCvDatoPersonalRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // $this->validate($request, [
        //     'personaForm' => 'required'            
        // ]);
        $newData = $request->all();
        $form_cv_persona = json_decode($newData['personaForm']);
        

        $info_validacion = Persona::select('info_validaciones.*')
        ->join('validaciones', 'validaciones.persona_id', 'personas.id')
        ->join('info_validaciones', 'info_validaciones.validacion_id', 'validaciones.id')
        ->where('personas.correo_institucional', auth()->user()->email)->get()
        ->where('tipo_validacion_id',9)->first();
        
        \Log::info("Mi validacion es :".$info_validacion);

        try{
            \DB::beginTransaction();
            $cv_persona = new TempCvDatoPersonal;
            $cv_persona->nombres_apellidos = $form_cv_persona->nombres_apellidos;
            $cv_persona->dni = $form_cv_persona->dni;
            $cv_persona->direccion_real =$form_cv_persona->direccion_real;
            $cv_persona->direccion_dni =$form_cv_persona->direccion_dni;
            $cv_persona->correo_institucional = "a";
            $cv_persona->correo_personal = "a";
            $cv_persona->celular = $form_cv_persona->celular;
            $cv_persona->codigo_docente = $form_cv_persona->codigo_docente;
            $cv_persona->nacionalidad = $form_cv_persona->nacionalidad;
            $cv_persona->anio_ingreso = $form_cv_persona->anio_ingreso;
            $cv_persona->regimen = $form_cv_persona->regimen;
            $cv_persona->categoria = $form_cv_persona->categoria;
            // \Log::info("La persona a insertar es :".$cv_persona);
            if($cv_persona->save()){
                $temp_info = new TempInfoCv;
                $temp_info->info_validacion_id = $info_validacion->validacion_id;
                $temp_info->temp_cv_datos_personales_id=$cv_persona->id;
                $temp_info->save();
            }
            \DB::commit();
            $msg = "Datos personales registrados exitosamente!";
            return response()->json(['status' => true, 'mensaje' => $msg]);

        }catch(\Exception $e){
            \Log::warning('TempPersonalController@store, Detalle: "' . $e->getMessage() . '" on file ' . $e->getFile() . ':' . $e->getLine());
            $msg = "No se pudo registrar los Datos Personales.";
            return response()->json(['status' => false, 'mensaje' => $msg, 'persona_id' => null]);
        }
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\TempCvDatoPersonal  $tempCvDatoPersonal
     * @return \Illuminate\Http\Response
     */
    public function show(TempCvDatoPersonal $tempCvDatoPersonal)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\TempCvDatoPersonal  $tempCvDatoPersonal
     * @return \Illuminate\Http\Response
     */
    public function edit(TempCvDatoPersonal $tempCvDatoPersonal)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateTempCvDatoPersonalRequest  $request
     * @param  \App\Models\TempCvDatoPersonal  $tempCvDatoPersonal
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, TempCvDatoPersonal $cvpersonale)
    {
        //
        try {
            \DB::beginTransaction();
            $cvpersonale->nombres_apellidos = $request->nombres_apellidos;
            $cvpersonale->dni = $request->dni;
            $cvpersonale->direccion_real =$request->direccion_real;
            $cvpersonale->direccion_dni =$request->direccion_dni;
            $cvpersonale->correo_institucional = "a";
            $cvpersonale->correo_personal = "a";
            $cvpersonale->celular = $request->celular;
            $cvpersonale->codigo_docente = $request->codigo_docente;
            $cvpersonale->nacionalidad = $request->nacionalidad;
            $cvpersonale->anio_ingreso = $request->anio_ingreso;
            $cvpersonale->regimen = $request->regimen;
            $cvpersonale->categoria = $request->categoria;
            \Log::info( $cvpersonale);
            $cvpersonale->update();

            \DB::commit();
            $msg = "Datos Personales actualizados exitosamente!";
            return response()->json(['status' => true, 'mensaje' => $msg]);
        } catch (\Exception $e) {
            \DB::rollBack();
            \Log::warning('TempCvDatoPersonalController@store, Detalle: "' . $e->getMessage() . '" on file ' . $e->getFile() . ':' . $e->getLine());
            $msg = "No se pudo actualizar los Datos Personales";
            return response()->json(['status' => false, 'mensaje' => $msg]);
        }

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\TempCvDatoPersonal  $tempCvDatoPersonal
     * @return \Illuminate\Http\Response
     */
    public function destroy(TempCvDatoPersonal $tempCvDatoPersonal)
    {
        //
    }
}
