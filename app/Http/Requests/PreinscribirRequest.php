<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PreinscribirRequest extends FormRequest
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
            'postulante_id' => [
                'required',
                'exists:postulantes,id',
            ],
            'proceso_fase_id' => [
                'required', 
                'integer'
            ],
            'tipo_extraordinario_id' => [
                'nullable',
                'alpha_num',
                'size:1'
            ],
            'nues' => [
                'required',
                'digits:3',
            ],
            'numesp' => [
                'nullable',
                'digits:1',
            ],
            'instrumento_id' => [
                'nullable',     // sometimes only if present
                'integer'
            ],
            'universidad_id' => [
                'nullable',     // sometimes only if present
                'integer'
            ],
            'universidad_id' => [
                'nullable',     // sometimes only if present
                'integer'
            ],
            // TRASLADO INTERNO:
            'nues_anterior' => [
                'nullable',     // sometimes only if present
                'integer'
            ],
            'espe_anterior' => [
                'nullable',     // sometimes only if present
                'integer'
            ],
            'subtipo' => [
                'nullable',
                'alpha_num'
            ],
            'tipodocs_ids' => ['required'],
            'tipodocs_ids.*' => ['int'],
            'documentos_ids' => ['required'],
            'documentos_ids.*' => ['int'],
            'detalle'=> ['nullable','string']
        ];
    }

    public function attributes(): array
    {
        return [
            'postulante_id' => 'id del postulante',
            'proceso_fase_id' => 'proceso de admision',
            'nues' => 'escuela',
            'numesp' => 'especialidad',
            'instrumento_id' => 'instrumento',
        ];
    }
}
