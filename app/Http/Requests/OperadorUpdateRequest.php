<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class OperadorUpdateRequest extends FormRequest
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
            'docu_tipo_id' => 'required',
            'ndoc' => 'required|min:8',
            'email' => 'required',
            'is_admin' => 'required|boolean',
            //'is_supervisor' => 'required|boolean',
            'supervisor_id' => 'not_in:'.auth()->user()->id./*'|required_if:is_supervisor,false*/'|nullable|integer'
        ];
    }
}
