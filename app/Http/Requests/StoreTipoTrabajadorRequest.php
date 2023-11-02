<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Data\StoreTipoTrabajadorData;

class StoreTipoTrabajadorRequest extends FormRequest
{
    public StoreTipoTrabajadorData $tipoTrabajador;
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
        ];
    }

    public function passedValidation()
    {
        $this->tipoTrabajador = StoreTipoTrabajadorData::from([
            'nombre' => $this['nombre'],
            'descripcion' => $this['descripcion'],
        ]);
    }
}
