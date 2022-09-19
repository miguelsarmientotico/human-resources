<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TipoDocUpdateRequest extends FormRequest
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
            'titulo' => 'required|string|max:100',
            'ext_permitida' => 'required|string|max:10',
        ];
    }

    public function messages()
    {
        return [
            'titulo.required' => 'El campo titulo es obligatorio.',
            'titulo.string' => 'El campo titulo debe ser texto.',            
            'titulo.max' => 'El campo titulo debe tener 100 caracteres como maximo.',            
            'ext_permitida.required' => 'El campo extension es obligatorio.',
            'ext_permitida.string' => 'El campo extension debe ser texto.',
            'ext_permitida.max' => 'El campo extension debe tener 10 caracteres como maximo.',
        ];
    }
}
