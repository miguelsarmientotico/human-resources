<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Data\StoreTipoContratoData;

class StoreTipoContratoRequest extends FormRequest
{
    public StoreTipoContratoData $tipoContrato;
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
            'tipo_trabajador_id' => 'required',
        ];
    }

    public function passedValidation()
    {
        $this->tipoContrato = StoreTipoContratoData::from([
            'nombre' => $this['nombre'],
            'descripcion' => $this['descripcion'],
            '$tipoTrabajadorId' => $this['tipo_trabajador_id'],
        ]);
    }
}
