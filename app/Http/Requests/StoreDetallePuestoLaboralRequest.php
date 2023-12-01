<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Data\StoreDetallePuestoLaboralData;
use App\Data\StorePuestoLaboralData;

class StoreDetallePuestoLaboralRequest extends FormRequest
{
    public StorePuestoLaboralData $puestoLaboral;
    public array $detallePuestoLaboral;
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'persona_id' => 'required',
            'codigo' => 'required',
            'estado' => 'required',
            'tipo_puesto_laboral_id' => 'required',
            'tipo_trabajador_id' => 'required',
            'tipo_contrato_id' => 'required',
            'detalles' => 'required',
            'detalles.*.tipo_detalle_id' => 'required',
            'detalles.*.detalle_id' => 'required',
            'es_jefe' => 'required',
        ];
    }

    public function passedValidation()
    {
        $this->puestoLaboral = StorePuestoLaboralData::from([
            'personId' => $this['persona_id'],
            'codigo' => $this['codigo'],
            'estado' => $this['estado'],
            'tipoPuestoLaboralId' => $this['tipo_puesto_laboral_id'],
            'tipoTrabajadorId' => $this['tipo_trabajador_id'],
            'tipoContratoId' => $this['tipo_contrato_id'],
            'esJefe' => $this['es_jefe'],
        ]);
        foreach($this->detalles as $detalle){
            $this->detallePuestoLaboral[] = StoreDetallePuestoLaboralData::from([
                'tipoDetalleId' => $detalle['tipo_detalle_id'],
                'detalleId' => $detalle['detalle_id'],
            ]);
        }
    }
}
