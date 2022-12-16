<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUbicacionDependenciaHistorialeRequest;
use App\Http\Requests\UpdateUbicacionDependenciaHistorialeRequest;
use App\Models\UbicacionDependenciaHistoriale;

class UbicacionDependenciaHistorialeController extends Controller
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
	 * @param  \App\Http\Requests\StoreUbicacionDependenciaHistorialeRequest  $request
	 * @return \Illuminate\Http\Response
	 */

	public function store(Request $request)
	{
		$input = $request->validate([
				'fecha_inicio' => 'required',
				'fecha_fin' => 'required',
				'ubicacion_id' => 'required',
				'dependencia_id' => 'required',
				'estado' => 'required',
				'rol_informacion_documento_legajo_id' => 'required',
		]);
		$ubicacion_dependencia_historial = new UbicacionDependenciaHistoriale;
		$ubicacion_dependencia_historial->fecha_inicio = $request->fecha_inicio;
		$ubicacion_dependencia_historial->fecha_fin = $request->fecha_fin;
		$ubicacion_dependencia_historial->ubicacion_id = $request->ubicacion_id;
		$ubicacion_dependencia_historial->dependencia_id = $request->dependencia_id;
		$ubicacion_dependencia_historial->estado = $request->estado;
		$ubicacion_dependencia_historial->rol_informacion_documento_legajo_id = $request->rol_informacion_documento_legajo_id;

		if ($ubicacion_dependencia_historial->save()) {
			$result = ['successMessage' => 'Usuario creada con éxito'];
		} else {
			$result = ['errorMessage' => 'No se pudo crear el usuario'];
		}
		/*
		   $historial_usuario = new HistorialUsuarioController;
		   $historial = new Request;
		   $historial_t = array(
		   "nombre_tabla" => "rol_informacion_documento_legajos",
		   "statement" => "insert",
		   "element" => $rol_informacion_documento_legajo,
		   );
		   $historial_usuario->store(json_decode(json_encode($historial_t)));
		 */
		return redirect()->route('escalafon.rol_informacion_documento_legajos.index')->with($result);
	}

	/**
	 * Display the specified resource.
	 *
	 * @param  \App\Models\UbicacionDependenciaHistoriale  $ubicacionDependenciaHistoriale
	 * @return \Illuminate\Http\Response
	 */
	public function show(UbicacionDependenciaHistoriale $ubicacionDependenciaHistoriale)
	{
		//
	}

	/**
	 * Show the form for editing the specified resource.
	 *
	 * @param  \App\Models\UbicacionDependenciaHistoriale  $ubicacionDependenciaHistoriale
	 * @return \Illuminate\Http\Response
	 */
	public function edit(UbicacionDependenciaHistoriale $ubicacionDependenciaHistoriale)
	{
		//
	}

	/**
	 * Update the specified resource in storage.
	 *
	 * @param  \App\Http\Requests\UpdateUbicacionDependenciaHistorialeRequest  $request
	 * @param  \App\Models\UbicacionDependenciaHistoriale  $ubicacionDependenciaHistoriale
	 * @return \Illuminate\Http\Response
	 */
	public function update(Request $request, RolInformacionDocumentoLegajo $rol_informacion_documento_legajo)
	{
		$input = $request->validate([
				'persona_id' => 'required',
				'codigo' => 'required',
				'estado' => 'required',
				'tipo_trabajador_id' => 'required',
				'condicion_trabajador_id' => 'required',
				'categoria_trabajador_id' => 'required',
				'dependencia_id' => 'required',
				'ubicacion_id' => 'required',
				'es_jefe' => 'required',
		]);
		$rol_informacion_documento_legajo->codigo = $request->codigo;
		$rol_informacion_documento_legajo->estado = $request->estado;
		$rol_informacion_documento_legajo->tipo_trabajador_id = $request->tipo_trabajador_id;
		$rol_informacion_documento_legajo->tipo_puesto_laboral_id = $request->tipo_puesto_laboral_id;
		$rol_informacion_documento_legajo->condicion_trabajador_id = $request->condicion_trabajador_id;
		$rol_informacion_documento_legajo->categoria_trabajador_id = $request->categoria_trabajador_id;
		$rol_informacion_documento_legajo->dependencia_id = $request->dependencia_id;
		$rol_informacion_documento_legajo->ubicacion_id = $request->ubicacion_id;
		$rol_informacion_documento_legajo->persona_id = $request->persona_id;
		$rol_informacion_documento_legajo->es_jefe = $request->es_jefe;
		if ($rol_informacion_documento_legajo->update()) {
			$result = ['successMessage' => 'Actualizado con éxito'];
		} else {
			$result = ['errorMessage' => 'No se pudo actualizar'];
		}
		/*
		   $historial_usuario = new HistorialUsuarioController;
		   $historial = new Request;
		   $historial_t = array(
		   "nombre_tabla" => "rol_informacion_documento_legajos",
		   "statement" => "insert",
		   "element" => $rol_informacion_documento_legajo,
		   );
		   $historial_usuario->store(json_decode(json_encode($historial_t)));
		 */

		return redirect()->back()->with($result);
		//return redirect()->route('escalafon.rol_informacion_documento_legajos.index')->with($result);
	}


	/**
	 * Remove the specified resource from storage.
	 *
	 * @param  \App\Models\UbicacionDependenciaHistoriale  $ubicacionDependenciaHistoriale
	 * @return \Illuminate\Http\Response
	 */

	public function destroy(PatrimonioConceptoInformacionRol $concepto){
		// \Log::info("Ley a eliminar".$concepto);
		// dd($leye);
		$id = $concepto->rol_informacion_documento_legajo_id;
		if ($concepto->delete()) {

			$result = ['successMessage' => 'eliminado con exito'];
		} else {
			$result = ['errorMessage' => 'No se pudo eliminar Patrimonio Concepto'];
		}

		return redirect()->back()->with($result);
	}


}
