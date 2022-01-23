<?php

namespace App\Actions\Fortify;

use App\Models\User;
use App\Rules\FindEmailVerified;
use App\Rules\FindNDocVerified;
use App\Rules\EmailNotInDomains;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Laravel\Fortify\Contracts\CreatesNewUsers;
use Laravel\Jetstream\Jetstream;
use Illuminate\Validation\ValidationException;

class CreateNewUser implements CreatesNewUsers
{
    use PasswordValidationRules;

    /**
     * Validate and create a newly registered user.
     *
     * @param  array  $input
     * @return \App\Models\User
     */
    public function create(array $input)
    {
        $messages = [];
        Validator::make($input, [
            'firstname' => ['required', 'string', 'max:255'],
            'fathername' => ['required', 'string', 'max:255'],
            'mothername' => ['required', 'string', 'max:255'],
            //'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'email' => ['required', 'string', 'email', 'max:255', new FindEmailVerified, new EmailNotInDomains],
            'password' => $this->passwordRules(),
            //'terms' => Jetstream::hasTermsAndPrivacyPolicyFeature() ? ['required', 'accepted'] : '',
            'docu_tipo_id' => ['required', 'integer'],
            //'ndoc' => ['required', 'string', 'min:8', 'max:15', 'unique:users']
            'ndoc' => ['required', 'string', 'min:8', 'max:15', new FindNDocVerified]
            //'email_verified_at' => ['required', 'string', 'min:8', 'max:15', 'unique:users']
        ], $messages, ['ndoc' => 'documento de identidad'])->validate();

        // Validar que no tenga ya dos carreras
        /* $escuelas = \DB::table('acdidal as a')
            ->join('acdiden as b', 'b.cui', '=', 'a.cui')
            ->leftJoin('actescu as c', 'c.nues', '=', 'a.nues')
            ->select('a.nues', 'cond')
            ->where('b.dic', 'D'.$input['ndoc'])
            ->where('c.nive', 'Z')
            ->whereIn('cond', ['A', 'N', 'I', 'E'])
            ->get(); 

        if(count($escuelas) >= 2){
            throw ValidationException::withMessages(['cannot_register' => 'Lo sentimos, no puede registrarse porque ya ha ingresado en dos procesos anteriores.']);
        } */

        return User::create([
            'firstname' => $input['firstname'],
            'fathername' => $input['fathername'],
            'mothername' => $input['mothername'],
            'email' => $input['email'],
            'password' => Hash::make($input['password']),
            'docu_tipo_id' => $input['docu_tipo_id'],
            'ndoc' => $input['ndoc']
        ]);
    }
}
