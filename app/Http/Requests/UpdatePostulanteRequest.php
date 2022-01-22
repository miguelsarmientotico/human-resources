<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePostulanteRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        //return $this->user()->can('update', $this->comment);
        return $this->postulante->user_id == $this->user()->id;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'email' => [
                'sometimes', 
                'email:rfc,dns',
                'unique:users,email,'.$this->user()->id,
            ],
            'ubig_dire_id' => [
                'sometimes', 
                'integer',
            ],
            'direccion' => [
                'sometimes', 
                'string',
                'max:60'
            ],
            'telefono' => [
                'sometimes', 
                'string',
                'max:15'
            ],
            'telefono_emergencia' => [
                'sometimes', 
                'string',
                'max:15'
            ],
            'proceso_fase_id' => [
                'required',
                'integer'
            ],
            'tipo_extraordinario_id' => [
                'nullable',
                'alpha_num',
                'size:1'
            ]
        ];
    }

    public function attributes(): array
    {
        return [
            'ubig_dire_id' => 'ubigeo de direccion',
        ];
    }
}
