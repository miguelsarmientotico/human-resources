<?php

namespace App\Mail;

use Barryvdh\DomPDF\PDF as PDF;
use App\Models\Validacion;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ValidacionInforme extends Mailable
{
    use Queueable, SerializesModels;

    public $pdf;
    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($pdf)
    {
        $this->pdf = $pdf;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->view('emails.send-pdf')
            ->attachData(
                $this->pdf,
                'archivo_generado.pdf',
                ['mime' => 'application/pdf']
            )
            ->subject('Informe de Validaciones');
    }
}
