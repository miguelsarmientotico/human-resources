<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DocumentacionProcesoUpdateRequest extends FormRequest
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
            'proceso_id' => 'required',
            //'tipo_extraordinario_id' => 'required',
            'tipodoc_id' => 'required',
            'estado' => 'required|boolean',
        ];
    }

    public function messages()
    {
        return [
            'proceso_id.required' => 'Debe seleccionar un proceso.',            
            //'tipo_extraordinario_id.required' => 'Debe seleccionar un tipo de extraordinario.',
            'tipodoc_id.required' => 'Debe seleccionar un tipo de documento.',            
            'estado.required' => 'Debe seleccionar un estado.',
        ];
    }
}
