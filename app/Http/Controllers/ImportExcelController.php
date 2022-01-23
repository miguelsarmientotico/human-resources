<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Ingresante;
use App\Imports\IngresantesImport;
use Maatwebsite\Excel\Facades\Excel;

class ImportExcelController extends Controller
{
    public function importIngresantes(Request $request)
    {
        $request->validate([
            'proceso_fase_id' => 'integer',
            'ingresantes' => 'file',
            'tipo' => 'required|in:1,2,3,4',
        ]);

        \DB::beginTransaction();

        try {
            Ingresante::query()->truncate();    // Limpiamos la tabla intermedia
            $import = new IngresantesImport($request->proceso_fase_id);
            Excel::import($import, request()->file('ingresantes'));
            $n_imported = $import->getRowCount();

            // Actualizamos los datos de los postulantes con la tabla intermedia
            if($n_imported > 0){
                switch($request->tipo){
                    case 1:
                        $result = \DB::statement('update inscripciones as s set puntaje = (select i.puntaje from ingresantes i where i.nro_expediente = s.nro_expediente) where proceso_fase_id = ?', [$request->proceso_fase_id]);
                        break;
                    case 2:
                        $result = \DB::statement('with t as (select i.cui, s.postulante_id from ingresantes i inner join inscripciones s on s.nro_expediente = i.nro_expediente and s.proceso_fase_id = ?) update postulantes set cui = t.cui from t where t.postulante_id = postulantes.id', [$request->proceso_fase_id]);
                        break;
                    case 3:
                        //\DB::statement('update inscripciones in set in.correo = (select i.correo from ingresantes i where i.nro_expediente = in.nro_expediente) where in.proceso_fase_id = ?', [$request->proceso_fase_id]);
                        break;
                    case 4:
                        $result = \DB::statement('update inscripciones s set s.puntaje = (select i.puntaje from ingresantes i where i.nro_expediente = s.nro_expediente) where s.proceso_fase_id = ?', [$request->proceso_fase_id]);
                        $result = \DB::statement('with t as (select i.cui, s.postulante_id from ingresantes i inner join inscripciones s on s.nro_expediente = i.nro_expediente and s.proceso_fase_id = ?) update postulantes set cui = t.cui from t where t.postulante_id = postulantes.id', [$request->proceso_fase_id]);
                        break;
                }
            }

            \DB::commit();
        } catch (\Exception $e) {
            \Log::warning('ImportExcelController@importIngresantes, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());
            \DB::rollback();
            return response()->json(['errors' => true, 'message' => 'Ocurrio un problema durante el procesamiento, revisar los logs del sistema'], 500);       
        }
        
        return response()->json(['errors' => false, 'message' => 'Se actualizaron los registros correctamente ', 'total' => $n_imported]);
    }
}
