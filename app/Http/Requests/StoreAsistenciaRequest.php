<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAsistenciaRequest extends FormRequest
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
            'from.hora_inicio' => 'required',
            'from.fecha' => 'required',
            'from.estado' => 'required',
            'from.informacion_rol_id' => 'required',
            'from.justificacion' => 'required'
        ];
    }

    public function messages()
    {
        return [
            'from.hora_inicio.required' => 'El campo hora inicio es obligatorio.', 
            'from.fecha.required' => 'El campo fecha registro es obligatorio.', 
            'from.estado.required' => 'El campo estado es obligatorio.', 
            'from.informacion_rol_id.required' => 'El campo información rol es obligatorio.', 
            'from.justificacion.required' => 'El campo justificación es obligatorio.',                        
        ];
    }
}
