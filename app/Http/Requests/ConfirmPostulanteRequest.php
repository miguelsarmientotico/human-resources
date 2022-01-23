<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ConfirmPostulanteRequest extends FormRequest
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
            
            'id' => [
                'required',
            ],
            'user_id' => [
                'required',
                'exists:users,id',
            ],
            'ubig_dire_id' => [
                'required', 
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
            'revisado' => [
                'required', 
            ],
        ];
    }

    public function attributes(): array
    {
        return [
            'ubig_dire_id' => 'ubigeo de direccion',
        ];
    }
}
