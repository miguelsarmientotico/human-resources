<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PreinscripcionObservada extends Notification implements ShouldQueue
{
    use Queueable;
    public $nombre_proceso;
    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct($nombre_proceso)
    {
        $this->nombre_proceso = $nombre_proceso;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function via($notifiable)
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return \Illuminate\Notifications\Messages\MailMessage
     */
    public function toMail($notifiable)
    {
        $url = route('login');

        return (new MailMessage)
                ->subject('Preinscripcion Observada ' . now())
                ->greeting('Hola!')
                ->line('Tu preinscripcion al proceso '.$this->nombre_proceso.' de la Universidad Nacional de San Agustin tiene una observacion! Debes ingresar al aplicativo web para ver el estado de tu inscripcion.')
                ->action('Ver el estado de mi inscripcion', $url)
                ->line('Gracias!');
    }

    /**
     * Get the array representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function toArray($notifiable)
    {
        return [
            //
        ];
    }
}
