<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UbigeoUpdateRequest extends FormRequest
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
            'pais' => 'required|size:3',
            'dpto' => 'required|digits:2',
            'prov' => 'required|digits:2',
            'dist' => 'required|digits:2',
            'description' => 'required|max:60',
            'flag_upda' => 'required|boolean',
        ];
    }

    public function messages()
    {
        return [
            'pais.required' => 'El campo pais es obligatorio.',
            'dpto.required' => 'El campo departamente es obligatorio.',
            'prov.required' => 'El campo provincia es obligatorio.',
            'dist.required' => 'El campo distrito es obligatorio.',
            'description.required' => 'El campo descripción es obligatorio',
            'flag_upda.required' => 'El flag de actualización es obligatorio.',
        ];
    }
}
