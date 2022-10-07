<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AdmisionEscuelaUpdateRequest extends FormRequest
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
            'admision_area' => 'required',
            'estado_suficiencia' => 'required',
            'estado_especialidad' => 'required',            
        ];
    }
}
