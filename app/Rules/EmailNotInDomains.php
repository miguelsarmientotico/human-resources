<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;

class EmailNotInDomains implements Rule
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
        $domain = preg_replace('/.+@/', '', $value);
        return $domain != 'unsa.edu.pe' && $domain != 'cepr.unsa.edu.pe';
    }

    /**
     * Get the validation error message.
     *
     * @return string
     */
    public function message()
    {
        return 'Los correos @unsa no estan permitidos para registrarse en este sistema';
    }
}
