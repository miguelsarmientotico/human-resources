<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class SolicitudAtendida extends Notification implements ShouldQueue
{
    use Queueable;
    public $tipo_solicitud;
    public $respuesta;

    public $tries = 2;
    public $backoff = 3;

    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct($tipo_solicitud, $respuesta)
    {
        $this->tipo_solicitud = $tipo_solicitud;
        $this->respuesta = $respuesta;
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
                ->subject('Solicitud de modificación de Datos - SisAdmision')
                ->greeting('Hola!')
                ->line('Tu solicitud de '.$this->tipo_solicitud.' ha sido atendida con la siguiente respuesta:')
                ->line($this->respuesta)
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
