<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProcesoFaseUpdateRequest extends FormRequest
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
            'fase_id' => 'required',
            'anho' => 'required',
            'activo' => 'required',
            'activo_insc' => 'required',
            'activo_reg' => 'required',
            'activo_conf' => 'required',
            'descargar_carnet' => 'required',
            'descargar_carnet_suficiencia' => 'required',
            'cambio_carrera' => 'required',
        ];
    }
}
