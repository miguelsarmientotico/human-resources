<?php

namespace App\Exports;

use App\Models\Vacaciones;
use App\Models\RolInformacionDocumentoLegajo;
use App\Models\Dependencia;
use Maatwebsite\Excel\Concerns\FromCollection;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class VacacionesExport implements FromView
{
    /**
    * @return \Illuminate\Support\Collection
    */

    protected $request;

    function __construct($request) {
        $this->request = $request;
    }

    public function view(): View
    {   
        $request = $this->request;
        $persona = Auth::user()->persona;
        $contrato_jefe = RolInformacionDocumentoLegajo::with('dependencia.parent')->with('dependencia.sub_dependencias')
                        ->where('persona_id', $persona->id)
                        ->where('estado', 'A')
                        ->where('es_jefe', true)
                        ->first();
        $sub_dependencias = Dependencia::where('parent_id', $contrato_jefe->dependencia_id)->pluck('id');

        $previas_dependencia = Vacaciones::with(['previas'=> function($query) use($request){
                $query->where('fecha_inicio', '<=', $request->fecha_fin)
                    ->where('fecha_fin', '>=', $request->fecha_inicio);
            }])
            ->with(['contrato.persona.documento_identidades.tipo_documento'=> function($query){
                $query->where('descripcion', 'DNI');
            }])
            ->whereHas('contrato', function($query) use($contrato_jefe) {
                $query->where('dependencia_id', $contrato_jefe->dependencia_id)
                    ->when($contrato_jefe->dependencia->parent, function ($query) use($contrato_jefe){
                        return $query->where('id', '<>', $contrato_jefe->id);
                    });
            })
            ->whereIn('estado', ['Pendiente', 'Aceptado'])
            ->has('previas')
            // ->where('num_sabados', '>=', 4)
            // ->where('num_domingos', '>=', 4)
            // ->where('dias_acumulados', 0)
            ->get();

            $previas_sub_dependencia = Vacaciones::with(['previas'=> function($query) use($request){
                    $query->where('fecha_inicio', '<=', $request->fecha_fin)
                        ->where('fecha_fin', '>=', $request->fecha_inicio);
                }])
                ->with(['contrato.persona.documento_identidades.tipo_documento'=> function($query){
                    $query->where('descripcion', 'DNI');
                }])
                ->whereHas('contrato', function($query) use($sub_dependencias) {
                    $query->whereIn('dependencia_id', $sub_dependencias)
                        ->where('es_jefe', true);
                })
                ->whereIn('estado', ['Pendiente', 'Aceptado'])
                ->has('previas')
                // ->where('num_sabados', '>=', 4)
                // ->where('num_domingos', '>=', 4)
                // ->where('dias_acumulados', 0)
                ->get();

            $merged = $previas_dependencia->merge($previas_sub_dependencia);
            $vacaciones = $merged->all();

        return view('exports.vacaciones', [
            'vacaciones' => $vacaciones
        ]);
    }
}
