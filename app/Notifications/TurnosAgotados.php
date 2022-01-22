<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class TurnosAgotados extends Notification implements ShouldQueue
{
    use Queueable;
    public $turno;
    public $area;
    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct($turno, $area)
    {
        $this->turno = $turno;
        $this->area = $area;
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
                ->greeting('Aviso Importante!')
                ->line('Los cupos del turno '.$this->turno.' correspondiente al área de '.$this->area.' se encuentran agotadas.')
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