<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;
use App\Models\User;

class FindEmailVerified implements Rule
{
    /**
     * Create a new rule instance.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Determine if the validation rule passes.
     *
     * @param  string  $attribute
     * @param  mixed  $value
     * @return bool
     */
    public function passes($attribute, $value)
    {
        $email = User::where('email', $value)->whereNotNull('email_verified_at')->first();
        // $alumno = \DB::table('acdiden as a')
        //     ->select('a.apn')
        //     ->where('a.dic', "D".$dni)
        //     ->first();
        
            
        /*if($email == null){
            return null;
        }
        return $alumno->apn;*/
        return $email == null;
    }

    /**
     * Get the validation error message.
     *
     * @return string
     */
    public function message()
    {
        return 'El correo ya se encuentra registrado y verificado en el sistema.';
    }
}
