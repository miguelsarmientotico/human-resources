<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Laravel\Socialite\Facades\Socialite;
use App\Models\User;
use App\Models\ModelRoles;
use App\Models\AccesoGoogle;
use Illuminate\Support\Facades\Auth;
use Exception;

class LoginWithGoogleController extends Controller
{
    public function redirectToGoogle()
    {        
        return Socialite::driver('google')->with(['hd' => 'unsa.edu.pe'])->redirect();
    }

    public function handleGoogleCallback()
    {
        try {

            // stateless() es importante porque sino hay problemas con el state de socialite
            // $user = Socialite::driver('google')->user(); 
            $google_user = Socialite::driver('google')->stateless()->user();
            $finduser = User::where('email', $google_user->email)->first();
            // \Log::info($finduser);
            // Si existe en la tabla de usuarios, con el correo que se authentico en google
            if ($finduser) {
                if(!$finduser->google_id){
                    $finduser->google_id = $google_user->id;
                    $finduser->save();
                }

                Auth::login($finduser);
                return redirect()->intended('admin/dashboard');
            }else{
               
                $list_roles=collect([]);
                $list_roles->push(5);
                $usuario = new User;
                $usuario ->email =$google_user->email;
                $usuario ->name =$google_user->name;
                $usuario ->password ='123';
                $usuario ->google_id =$google_user->id;
                $usuario->syncRoles($list_roles);
                $usuario->save();
        
                return redirect()->intended('admin/dashboard');
            }
      
        } catch (Exception $e) {
            \Log::warning('LoginWithGoogleController@handleGoogleCallback, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());
        }
    }   
}
