<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Data\StoreTipoDetalleData;

class StoreTipoDetalleRequest extends FormRequest
{
    public StoreTipoDetalleData $tipoDetalle;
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
            'nombre' => 'required',
            'descripcion' => 'required',
            'tipo_contrato_id' => 'required',
        ];
    }

    public function passedValidation()
    {
        $this->tipoDetalle = StoreTipoDetalleData::from([
            'nombre' => $this['nombre'],
            'descripcion' => $this['descripcion'],
            '$tipoContratoId' => $this['tipo_contrato_id'],
        ]);
    }
}
