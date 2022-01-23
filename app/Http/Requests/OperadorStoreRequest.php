<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class OperadorStoreRequest extends FormRequest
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
            'firstname' => 'required',
            'mothername' => 'required',
            'fathername' => 'required',
            'email' => 'required',
            'docu_tipo_id' => 'required',
            'ndoc' => 'required|min:8',
            'is_admin' => 'required|boolean',
            //'is_supervisor' => 'required|boolean',
            'supervisor_id' => /*'required_if:is_supervisor,false|*/'nullable|integer'
        ];
    }
}
