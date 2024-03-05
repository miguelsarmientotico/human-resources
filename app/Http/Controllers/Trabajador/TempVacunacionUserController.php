<?php

namespace App\Http\Controllers\Trabajador;

use App\Http\Controllers\ArchivoController;
use Exception;
use App\Http\Controllers\Controller;
use App\Http\Controllers\DocumentoLegajoController;
use App\Models\InfoValidacion;
use App\Models\TempInfoVacuna;
use App\Models\TempPersona;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;

class TempVacunacionUserController extends Controller
{
    public function findByInfoValidacionId($id){
        $temp_info_vacunas = TempInfoVacuna::where('info_validacion_id', $id)->with('tipo_vacuna', 'documento_legajo.archivo')->get();
        return $temp_info_vacunas;
    }
    public function create(Request $request){
        $input = $request->validate([
            'tipo_vacuna_id' => 'required',
            'numero_dosis' => 'required',
            'fecha_vacuna' => 'required',
            'fabricante_lote' => 'required',
            'lugar_direccion' => 'required',
            'archivo' => 'required',
            'info_validacion_id' => 'required',
        ]);
        try {
            DB::beginTransaction();
            Log::info($request);
            $info_validacion = InfoValidacion::
                where('id', $input['info_validacion_id'])
                ->with('validacion.persona')
                ->first();
            $persona = $info_validacion->validacion->persona;
            $validacion = $info_validacion->validacion;
            $info_validacion_persona = InfoValidacion::
                where('validacion_id', $info_validacion->validacion_id)
                ->where('tipo_validacion_id', 1)
                ->first();
            $temp_persona = TempPersona::
                where('info_validacion_id', $info_validacion_persona->id)
                ->first();

            $input['persona_id'] = $validacion->persona_id;
            $input['temp_persona_id'] = $temp_persona->id;

            $archivo_controller = new ArchivoController;
            $name = $archivo_controller->getNombreArchivo(
                'VACUNACION', 
                '2024', 
                $persona->id);
            $file = $request->file('file');
            $file->move(\Storage::path($persona->path), $name);
            $archivo_t = new Request();
            $archivo_t = array(
                "nombre" => $name,
                "alias" => $request->file('file')->getClientOriginalName(),
                "extension" => "pdf",
                "mime" => "application/pdf",
                "estado" => "f",
                "path" => $persona->path . '/' . $name,
            );
            $archivo = $archivo_controller->store(json_decode(json_encode($archivo_t)));
            $documento_legajo_controller = new DocumentoLegajoController;
            $documento_legajo_t = array(
                "archivo_id" => $archivo->id,
                "tipo_documento_legajo_id" => 14,
                "rol_informacion_documento_legajo_id" => null,
            );
            $documento_legajo = $documento_legajo_controller->store(json_decode(json_encode($documento_legajo_t)));
            DB::commit();
            $input['documento_legajo_id'] = $documento_legajo->id;
            $temp_info_vacunacion = TempInfoVacuna::create($input);
        } catch (\Exception $e) {
            DB::rollBack();
            $result = ['errorMessage' => 'No se pudo crear el Evento'];
            Log::error('HistorialController@store, Detalle: "' . $e->getMessage() . '" on file ' . $e->getFile() . ':' . $e->getLine());
        }
        return $temp_info_vacunacion;
    }
    public function update(Request $request){
        $temp_info_vacunacion = TempInfoVacuna::where('id', $request->id)->first();
        $data = $request->only([
            'tipo_vacuna_id',
            'numero_dosis',
            'fecha_vacuna',
            'fabricante_lote',
            'lugar_direccion',
        ]);
        try {
            DB::beginTransaction();
            Log::info($request);
            if($request->file!==null){
                $info_validacion = InfoValidacion::
                    where('id', $temp_info_vacunacion->info_validacion_id)
                    ->with('validacion.persona')
                    ->first();
                $persona = $info_validacion->validacion->persona;
                $validacion = $info_validacion->validacion;
                $info_validacion_persona = InfoValidacion::
                    where('validacion_id', $info_validacion->validacion_id)
                    ->where('tipo_validacion_id', 1)
                    ->first();
                $temp_persona = TempPersona::
                    where('info_validacion_id', $info_validacion_persona->id)
                    ->first();
                $archivo_controller = new ArchivoController;
                $name = $archivo_controller->getNombreArchivo(
                    'VACUNACION', 
                    '2024', 
                    $persona->id);
                $archivo_t = new Request();
                $archivo_t = array(
                    "nombre" => $name,
                    "alias" => $request->file('file')->getClientOriginalName(),
                    "extension" => "pdf",
                    "mime" => "application/pdf",
                    "estado" => "f",
                    "path" => $persona->path . '/' . $name,
                );
                $archivo = $archivo_controller->store(json_decode(json_encode($archivo_t)));
                $file = $request->file('file');
                $file->move(\Storage::path($persona->path), $name);
                $documento_legajo_controller = new DocumentoLegajoController;
                $documento_legajo_t = array(
                    "archivo_id" => $archivo->id,
                    "tipo_documento_legajo_id" => 14,
                    "rol_informacion_documento_legajo_id" => null,
                );
                $documento_legajo = $documento_legajo_controller->store(json_decode(json_encode($documento_legajo_t)));
                $data['documento_legajo_id'] = $documento_legajo->id;
            }
            $temp_info_vacunacion->update($data);
            DB::commit();
        } catch (\Exception $e) {
            dd($e);
            DB::rollBack();
            $result = ['errorMessage' => 'No se pudo crear el Evento'];
            Log::error('HistorialController@store, Detalle: "' . $e->getMessage() . '" on file ' . $e->getFile() . ':' . $e->getLine());
        }
        return $temp_info_vacunacion;

    }
    public function delete($id){
        try {
            $elemento = TempInfoVacuna::findOrFail($id);
            $elemento->delete();
            return response()->status(204);
        } catch (\Throwable $th) {
            //throw $th;
        }

    }
}