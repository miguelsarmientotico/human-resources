<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\TipoPuestoLaborale;
use App\Http\Requests\StoreDetallePuestoLaboralRequest;
use App\Services\DetallePuestoLaboralService;
use App\Data\StoreDetallePuestoLaboralData;

class DetallePuestoLaboralController extends Controller
{
    public DetallePuestoLaboralService $detallePuestoLaboralService;
    public function __construct(
        DetallePuestoLaboralService $detallePuestoLaboralService
    ){
        $this->detallePuestoLaboralService = $detallePuestoLaboralService;
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return TipoPuestoLaborale::all();
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreDetallePuestoLaboralRequest $request)
    {
      $this->detallePuestoLaboralService->create($request);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
