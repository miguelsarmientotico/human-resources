<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTempCvDatoPersonalRequest;
use App\Http\Requests\UpdateTempCvDatoPersonalRequest;
use App\Models\TempCvDatoPersonal;
use App\Models\TempInfoCv;
use Illuminate\Http\Request;
use App\Models\CvDatoPersonal;
use App\Models\Persona;
use App\Models\TempDocumentoIdentidad;
use Symfony\Component\ErrorHandler\Debug;

class StepperDocumentoIdentidadController extends Controller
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
        \Log::info("DNI");
        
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
    public function  actualizarDocumentosIdentidades(Request $request, TempDocumentoIdentidad $documentoidentidade)
    {
        //
        \Log::info("Actualizando DNI");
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
