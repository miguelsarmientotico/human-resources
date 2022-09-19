<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ColegioUpdateRequest extends FormRequest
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
            //'codigo' => 'required|max:4',
            'nombre' => 'required|max:60',
            'tipo' => 'required|max:1',
            'codigo_modular' => 'required|size:7|unique:colegios,codigo_modular,'.$this->codigo . ',codigo',
            //'nivel' => 'required|max:4',
            //'pais' => 'required|max:3',
            'ubig_dire_id' => 'required',
        ];
    }
    public function messages()
    {
        return [
            //'codigo.required' => 'El campo codigo es obligatorio',
            'nombre.required' => 'El campo nombre es obligatorio',
            'tipo.required' => 'El campo tipo es obligatorio',
            'codigo_modular.required' => 'El campo código modular es obligatorio',
            'codigo_modular.size' => 'El campo código modular debe ser de 7 dígitos',
            'codigo_modular.unique' => 'El campo código modular debe ser único en la base de datos',
            //'nivel.required' => 'El campo nivel es obligatorio',
            //'pais.required' => 'El campo pais es obligatorio',
            'ubig_dire_id.required' => 'El campo ubigeo es obligatorio',
        ];
    }
}
