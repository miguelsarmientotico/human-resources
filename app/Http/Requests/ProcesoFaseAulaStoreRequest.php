<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProcesoFaseAulaStoreRequest extends FormRequest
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
            'proceso_fase_id' => 'required',
            'aula_id' => 'required',
            'area_id' => 'required',
            'turno_id' => 'required',
            'capacidad_maxima' => 'required',
        ];
    }
}
