<?php

namespace App\Providers;

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        $_SERVER["SERVER_NAME"] = "apps.unsa.edu.pe";
        
        if ($this->app->runningInConsole()) {
            $this->app['queue']->failing(function (\Illuminate\Queue\Events\JobFailed $event) {
                if (strpos($event->exception, 'response code 250')) {
                    report(new \Exception('Got swift 250 error, restarting queue.'));
        
                    sleep(5);
                    Log::info("Se ha recibido un error 250, cambiando al siguiente correo y reiniciando demonio");
                    Artisan::call('change:email');
                    //Artisan::call('queue:restart');
                }
            });
        }
    }
}
