<?php

namespace App\Exports;

use App\Models\Papeleta;
use Maatwebsite\Excel\Concerns\FromCollection;

class PapeletasExport implements FromCollection
{
    protected $request;

    function __construct($request) {
            $this->request = $request;
    }

    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        $request = $this->request;
        $data = Papeleta::with(['user' => function ($query) {
            $query->select('id', 'name');
        }])
        /* ->with(['tipo_papeleta' => function ($query) {
            $query->select('id', 'nombre');
        }])
        ->with(['rol_informacion_documento_legajo.dependencia' => function ($query) {
            $query->select('id', 'dependencia_id','dependencia.nombre');
        }])
        ->with(['dependencia_destino' => function ($query) {
            $query->select('id', 'nombre');
        }]) */
        ->where('tipo_papeleta_id', 2)
        ->where('id', 'like', '%' . $request->filter . '%')
        ->when($request->dependencia, function($query) use($request){
            return $query->whereHas('contrato', function($query) use($request) {
                $query->where('dependencia_id', $request->dependencia);
            });
        })
        ->orderBy('id', 'DESC')
        /* ->select('id', 'tipo_papeleta_id as tipo', 'rol_informacion_documento_legajo_id as cargo',
                'dependencia_destino_id as destino','asunto','observaciones','fecha','hora_salida','hora_retorno_propuesto','hora_retorno','estado','user_id') */;
  
        $sortby = $request->sortby;
    
        if ($sortby && !empty($sortby)) {                        
            $sortdirection = $request->sortdesc == "true" ? 'desc' : 'asc';
            $data = $data->orderBy($sortby, $sortdirection);
        }
        $data = $data->get();
        foreach ($data as $key => $papeleta) {
            $papeleta->user = $papeleta->user->name;
            /* $papeleta->tipo_papeleta = $papeleta->tipo_papeleta->nombre;
            $papeleta->rol_informacion_documento_legajo = $papeleta->rol_informacion_documento_legajo->dependencia->nombre;
            if($papeleta->dependencia_destino != null){
                $papeleta->dependencia_destino = $papeleta->dependencia_destino->nombre;
            } */
            \Log::info($papeleta);

        }
        return $data;
        //return Papeleta::all();
    }
    
    public function headings(): array
    {
        return [
            'user',
            'tipo_papeleta_id',
            'rol_informacion_documento_legajo_id',
            'dependencia_destino_id',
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
