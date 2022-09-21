<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Laravel\Socialite\Facades\Socialite;
use App\Models\Persona;
use App\Models\User;
use App\Models\ModelRoles;
use App\Models\AccesoGoogle;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ValidacioneController;
use Illuminate\Support\Facades\Log;
use App\Models\TempPersona;
use Exception;

class LoginWithGoogleController extends Controller
{
    public static $roles;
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

            //dd($finduser);
            // Log::info($finduser);
            // Si existe en la tabla de usuarios, con el correo que se authentico en google
            if ($finduser) {
<<<<<<< HEAD
                /*$qryTempPersona = TempPersona::where('correo_institucional', $google_user->email)->first();
                if(!$qryTempPersona && $google_user->email!='sisinscripcionadm@unsa.edu.pe'){
                    $finduser2 = Persona::where('correo_institucional', $google_user->email)->first();

                    //$automatizacion = new AutomatizacionController;
                    //$info_validaciones = $automatizacion->AutomaticAditionValidation($finduser);

                    //$temporalController = new TemporalesController;
                    //$temp_persona_id = $temporalController->CrearTempPersona($finduser2,$info_validaciones[0]->info_validacion_id);
                    //$temporalController->CrearTempNumeros($finduser2,$info_validaciones[0]->info_validacion_id,$temp_persona_id);
                    //$temporalController->CrearTempDocumentoIdentidad($finduser2,$info_validaciones[1]->info_validacion_id,$temp_persona_id);
                    //$temporalController->CrearTempUbicacion($finduser2,$info_validaciones[2]->info_validacion_id,$temp_persona_id);
                    //$temporalController->CreateTempDiscapacidadesIdiomas($finduser2,$info_validaciones[3]->info_validacion_id,$temp_persona_id);
                    //$temporalController->CreateTempEstudios($finduser2,$info_validaciones[4]->info_validacion_id,$temp_persona_id);
                    //$temporalController->CreateTempFamiliares($finduser2,$info_validaciones[5]->info_validacion_id,$temp_persona_id);
                    //$temporalController->CreateTempVacunaciones($finduser2,$info_validaciones[6]->info_validacion_id,$temp_persona_id);
                }
                    
                    $automatizacion = new AutomatizacionController;
                    $info_validaciones = $automatizacion->AutomaticAditionValidation($finduser);
=======
                $qryTempPersona = TempPersona::where('correo_institucional', $google_user->email)->first();
                if(!$qryTempPersona){
                    $finduser2 = Persona::where('correo_institucional', $google_user->email)->first();
                    // \Log::info("persona".$finduser2);
                    // \Log::info("entre".$finduser);
                    $automatizacion = new AutomatizacionController;
                    $info_validaciones = $automatizacion->AutomaticAditionValidation($finduser);
                    \Log::info("info_validacion _parte1 ".$info_validaciones);
>>>>>>> 382bd3d2bedeab85a7666e467c0f0b1ceaae8ffc
                    $temporalController = new TemporalesController;
                    $temp_persona_id = $temporalController->CrearTempPersona($finduser2,$info_validaciones[0]->info_validacion_id);
                    $temporalController->CrearTempNumeros($finduser2,$info_validaciones[0]->info_validacion_id,$temp_persona_id);
                    $temporalController->CrearTempDocumentoIdentidad($finduser2,$info_validaciones[1]->info_validacion_id,$temp_persona_id);
                    $temporalController->CrearTempUbicacion($finduser2,$info_validaciones[2]->info_validacion_id,$temp_persona_id);
                    $temporalController->CreateTempDiscapacidadesIdiomas($finduser2,$info_validaciones[3]->info_validacion_id,$temp_persona_id);
                    $temporalController->CreateTempEstudios($finduser2,$info_validaciones[4]->info_validacion_id,$temp_persona_id);
                    $temporalController->CreateTempFamiliares($finduser2,$info_validaciones[5]->info_validacion_id,$temp_persona_id);
                    $temporalController->CreateTempVacunaciones($finduser2,$info_validaciones[6]->info_validacion_id,$temp_persona_id);
<<<<<<< HEAD
                    
                }*/
=======
                }
>>>>>>> 382bd3d2bedeab85a7666e467c0f0b1ceaae8ffc

                if(!$finduser->google_id){
                    $finduser->google_id = $google_user->id;
                    $finduser->save();
                }
                // auth()->user()->info_validaciones = 12;
                
                Auth::login($finduser);
                return redirect()->intended('admin/dashboard');
            }else{
               
                try {
                    $finduser = Persona::where('correo_institucional', $google_user->email)->first();
                    if($finduser){
                        $list_roles=collect([]);
                        $list_roles->push(2);
                        $usuario = new User();
                        $usuario->name = $google_user->name;
                        $usuario->password = "12345678";
                        $usuario->email =$google_user->email;
                       
                        //$usuario->password = bcrypt($request->password);
                        $usuario->syncRoles($list_roles);
                        
                        if($usuario->save()){
                            $finduser2 = User::where('email', $google_user->email)->first();

                            $automatizacion = new AutomatizacionController;
                            $info_validaciones = $automatizacion->AutomaticAditionValidation($finduser2);
                            // {"nombre":"datos_personales","info_validacion_id":319},
                            // {"nombre":"documentos_identidad","info_validacion_id":320},
                            // {"nombre":"datos_ubicacion","info_validacion_id":321},
                            // {"nombre":"idiomas_discapacidades","info_validacion_id":322},
                            // {"nombre":"estudios_realizados","info_validacion_id":323},
                            // {"nombre":"datos_familiares","info_validacion_id":324},
                            // {"nombre":"datos_vacunaciones","info_validacion_id":325}] 
                            $temporalController = new TemporalesController;
                            $temp_persona_id = $temporalController->CrearTempPersona($finduser,$info_validaciones[0]->info_validacion_id);
                            \Log::info($temp_persona_id);
                            $temporalController->CrearTempNumeros($finduser,$info_validaciones[0]->info_validacion_id,$temp_persona_id);
                            $temporalController->CrearTempDocumentoIdentidad($finduser,$info_validaciones[1]->info_validacion_id,$temp_persona_id);
                            $temporalController->CrearTempUbicacion($finduser,$info_validaciones[2]->info_validacion_id,$temp_persona_id);
                            $temporalController->CreateTempDiscapacidadesIdiomas($finduser,$info_validaciones[3]->info_validacion_id,$temp_persona_id);
                            $temporalController->CreateTempEstudios($finduser,$info_validaciones[4]->info_validacion_id,$temp_persona_id);
                            $temporalController->CreateTempFamiliares($finduser,$info_validaciones[5]->info_validacion_id,$temp_persona_id);
                            $temporalController->CreateTempVacunaciones($finduser,$info_validaciones[6]->info_validacion_id,$temp_persona_id);
                            $query2 =collect();
                            // \Log::info($info_validaciones);
                            Auth::login($finduser2);
                            // auth()->user()->info_validaciones = $info_validaciones;
                            // \Log::info(auth()->user()->info_validaciones);
                            return redirect()->intended('admin/dashboard');
                        }
                    }else{
                        \Session::flash('errorLoginMessage', "Lo sentimos, esta aplicación es solo para personal registrado en el Sistema de Recursos Humanos");
                        return redirect()->to('acceso-admin');
                    }
                  
               
                    
                } catch (\Exception $e) {
             
                }
               
                // $list_roles=collect([]);
                // $list_roles->push(5);
                // $usuario = new User;
                // $usuario ->email =$google_user->email;
                // $usuario ->name =$google_user->name;
                // $usuario ->password ='123';
                // $usuario ->google_id =$google_user->id;
                // $usuario-> syncRoles($list_roles);
                // Auth::login($usuario);
                //return redirect()->intended('admin/dashboard');  
                // if($usuario->save()){
                  
                //     return redirect()->intended('admin/dashboard');  
                // }
                
            }
      
        } catch (Exception $e) {
            \Log::warning('LoginWithGoogleController@handleGoogleCallback, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());
        }
    }   

}
