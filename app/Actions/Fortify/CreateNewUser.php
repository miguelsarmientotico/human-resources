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
            'name' => ['required', 'string', 'max:255'],
            //'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'email' => ['required', 'string', 'email', 'max:255', new FindEmailVerified, new EmailNotInDomains],
            'password' => $this->passwordRules(),
            //'terms' => Jetstream::hasTermsAndPrivacyPolicyFeature() ? ['required', 'accepted'] : '',
            'docu_tipo_id' => ['required', 'integer'],
            //'ndoc' => ['required', 'string', 'min:8', 'max:15', 'unique:users']
            'ndoc' => ['required', 'string', 'min:8', 'max:15', new FindNDocVerified]
            //'email_verified_at' => ['required', 'string', 'min:8', 'max:15', 'unique:users']
        ], $messages, ['ndoc' => 'documento de identidad'])->validate();

        return User::create([
            'name' => $input['name'],
            'email' => $input['email'],
            'password' => Hash::make($input['password']),
        ]);
    }
}
