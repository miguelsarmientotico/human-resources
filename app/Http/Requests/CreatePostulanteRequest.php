<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreatePostulanteRequest extends FormRequest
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
            'user_id' => [
                'required',
                'unique:postulantes,user_id',
            ],
            'fnac' => [
                'required', 
                'date_format:Y-m-d'
            ],
            'ubig_naci_id' => [
                'required',
                'size:6'
            ],
            'ubig_dire_id' => [
                'required',
                'size:6'
            ],
            'sexo' => [
                'required',
                'in:M,F'
            ],
            'direccion' => [
                'required',
                'string',
                'max:60'
            ],
            'telefono' => [
                'required',
                'string',
                'max:15'
            ],
            'telefono_emergencia' => [
                'required',
                'string',
                'max:15'
            ],
            'colegio_id' => [
                'required',
                'size:4'
            ],
            'ano_egre' => [
                'sometimes',
                'nullable',
                'digits:4'
            ],
            'colegio_ext' => [
                'sometimes',
                'nullable',
                'string'
            ],
            'postulante_nuevo' => [
                'required',
            ],
            'revisado' => [
                'required', 
            ],
        ];
    }

    /**
     * Get custom attributes for validator errors.
     *
     * @return array
     */
    public function attributes()
    {
        return [
            'user_id' => 'id de usuario',
            'fnac' => 'fecha de nacimiento',
            'ubig_naci_id' => 'ubigeo de nacimiento',
            'ubig_dire_id' => 'ubigeo de direccion',
            'colegio_id' => 'colegio',
            'ano_egre' => 'año de egreso',
            'postulante_nuevo' => 'postulante nuevo'
        ];
    }
}
