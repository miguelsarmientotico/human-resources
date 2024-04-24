<?php

namespace App\Providers;

use Illuminate\Auth\Events\Registered;
use Illuminate\Auth\Listeners\SendEmailVerificationNotification;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Event;
use App\Models\Validacion;
use App\Observers\ValidacionObserver;
use App\Models\EstadoValidacione;
use App\Models\UbicacionDependenciaHistoriale;
use App\Observers\EstadoValidacionObserver;
use App\Observers\UbicacionDependenciaHistorialObserver;

class EventServiceProvider extends ServiceProvider
{
    /**
     * The event listener mappings for the application.
     *
     * @var array
     */
    protected $listen = [
        Registered::class => [
            SendEmailVerificationNotification::class,
        ],
    ];

    /**
     * Register any events for your application.
     *
     * @return void
     */
    public function boot()
    {
        Validacion::observe(ValidacionObserver::class);
        EstadoValidacione::observe(EstadoValidacionObserver::class);
        UbicacionDependenciaHistoriale::observe(UbicacionDependenciaHistorialObserver::class);
    }
}
