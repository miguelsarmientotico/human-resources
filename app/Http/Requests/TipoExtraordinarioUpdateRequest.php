<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TipoExtraordinarioUpdateRequest extends FormRequest
{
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
            'id' => 'required',
            'descripcion' => 'required',
            'estado' => 'required|boolean',
        ];
    }

    public function messages()
    {
        return [
            'id.required' => 'El campo id es obligatorio.',          
            'descripcion.required' => 'El campo descripcion es obligatorio.',
            'estado.required' => 'El campo estado debe ser texto.',
        ];
    }
}
