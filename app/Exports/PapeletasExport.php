<?php

namespace App\Exports;

use App\Models\Papeleta;
use Maatwebsite\Excel\Concerns\FromCollection;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Concerns\FromView;

class PapeletasExport implements FromView
{
    protected $request;

    function __construct($request)
    {
        $this->request = $request;
    }

    /**
     * @return \Illuminate\Support\Collection
     */
    public function view(): View
    {
        $request = $this->request;
        $dependencia = str_replace("=", '', $request->dependencia);
        $filter = str_replace("=", '', $request->filter);
        $query = Papeleta::with('user:id,name', 'historial_hora_lugar')
            //->where('tipo_papeleta_id', 2)
            ->whereHas('user', function ($query) use ($filter) {
                $query->where('name', 'ilike', '%' . $filter . '%');
            })
            ->when($dependencia, function ($query) use ($dependencia) {
                return $query->whereHas('contrato', function ($query1) use ($dependencia) {
                    $query1->where('dependencia_id', $dependencia);
                });
            });

        if ($request->fecha_inicial) {
            $query = $query->whereDate('fecha', '>=', $request->fecha_inicial);
        }
        if ($request->fecha_final) {
            $query = $query->whereDate('fecha', '<=', $request->fecha_final);
        }
        $query = $query->orderBy('id', 'DESC');

        $sortby = $request->sortby;

        if ($sortby && !empty($sortby)) {
            $sortdirection = $request->sortdesc == "true" ? 'desc' : 'asc';
            $query = $query->orderBy($sortby, $sortdirection);
        }

        try {
            $data = $query->get();
        } catch (\Throwable $th) {
            dd($th);
        }
        \Log::warning('reporte'.$data);

        /* $data = Papeleta::with(['user' => function ($query) {
            $query->select('id', 'name');
        }])
        ->with(['tipo_papeleta' => function ($query) {
            $query->select('id', 'nombre');
        }])
        ->with(['rol_informacion_documento_legajo.dependencia' => function ($query) {
            $query->select('id', 'nombre');
        }])
        ->with(['dependencia_destino' => function ($query) {
            $query->select('id', 'nombre');
        }])
        ->where('tipo_papeleta_id', 2)
        ->whereHas('user', function($query) use($request) {
            $query->where('name','ilike', '%'.$request->filter.'%');
        })
        ->when($request->dependencia, function($query) use($request){
            return $query->whereHas('contrato', function($query) use($request) {
                $query->where('dependencia_id', $request->dependencia);
            });
        })
        ->orderBy('id', 'DESC')
        ->select('id', 'tipo_papeleta_id', 'rol_informacion_documento_legajo_id',
                'dependencia_destino_id','asunto','observaciones','fecha','hora_salida','hora_retorno_propuesto','hora_retorno','estado','user_id');
  
        $sortby = $request->sortby;
    
        if ($sortby && !empty($sortby)) {                        
            $sortdirection = $request->sortdesc == "true" ? 'desc' : 'asc';
            $data = $data->orderBy($sortby, $sortdirection);
        }
        $data = $data->get();
        foreach ($data as $key => $papeleta) {
            $papeleta->user = $papeleta->user->name;
            $papeleta->tipo_papeleta = $papeleta->tipo_papeleta->nombre;
            $papeleta->rol_informacion_documento_legajo = $papeleta->rol_informacion_documento_legajo->dependencia->nombre;
            if($papeleta->dependencia_destino != null){
                $papeleta->dependencia_destino = $papeleta->dependencia_destino->nombre;
            }
        } */
        return view('exports.papeletas', [
            'papeletas' => $data
        ]);
    }

    public function headings(): array
    {
        return [
            'id',
            'user',
            'tipo_papeleta',
            'rol_informacion_documento_legajo',
            'dependencia_destino',
            'destino',
            'asunto',
            'observaciones',
            'fecha',
            'hora_salida.',
            'hora_retorno_propuesto',
            'hora_retorno',
        ];
    }
}
